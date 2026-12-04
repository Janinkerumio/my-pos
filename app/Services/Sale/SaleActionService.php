<?php

namespace App\Services\Sale;

use App\Models\PaymentMethod;
use App\Models\Product;
use App\Models\Reason;
use App\Models\Refund;
use App\Models\RefundCounter;
use App\Models\RefundItem;
use App\Models\Sale;
use App\Models\Shift;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class SaleActionService
{
    public function void(User $actor, Sale $sale, array $data): Sale
    {
        return DB::transaction(function () use ($actor, $sale, $data): Sale {
            $sale = Sale::query()->with(['items', 'payments'])->lockForUpdate()->findOrFail($sale->id);
            if ($sale->status !== Sale::STATUS_COMPLETED) {
                throw ValidationException::withMessages(['sale' => 'Only completed sales can be voided.']);
            }
            if (Refund::query()->where('sale_id', $sale->id)->exists()) {
                throw ValidationException::withMessages(['sale' => 'A refunded sale cannot be voided.']);
            }

            $reasonId = $this->reasonId($data['reason_id'] ?? null, 'void');
            $approver = $this->authorizeByPin($data['manager_pin'], 'sales.void');
            $shift = Shift::query()->whereKey($sale->shift_id)->lockForUpdate()->first();
            if (! $shift || $shift->status !== Shift::STATUS_OPEN) {
                throw ValidationException::withMessages(['sale' => 'Only sales from an open shift can be voided.']);
            }

            $cashAmount = $sale->payments
                ->filter(fn ($payment): bool => $payment->opens_drawer || $payment->method_type === 'cash')
                ->sum('amount_cents') - $sale->change_due_cents;
            if ($cashAmount > $shift->expected_cash) {
                throw ValidationException::withMessages(['sale' => 'The open drawer does not have enough expected cash to void this sale.']);
            }
            if ($cashAmount > 0) {
                $shift->adjustExpectedCash(-$cashAmount);
            }

            $sale->update([
                'status' => Sale::STATUS_VOID,
                'voided_by' => $actor->id,
                'void_approved_by' => $approver->id,
                'voided_at' => now(),
                'void_reason' => $data['reason'],
            ]);

            foreach ($sale->items as $item) {
                if (! $item->product_id) {
                    continue;
                }

                $product = Product::query()->whereKey($item->product_id)->lockForUpdate()->first();
                if (! $product || ! $product->track_stock) {
                    continue;
                }

                $product->restoreStock($item->quantity);
                StockMovement::create([
                    'product_id' => $product->id,
                    'sale_id' => $sale->id,
                    'user_id' => $actor->id,
                    'type' => 'void',
                    'quantity' => $item->quantity,
                    'note' => 'Sale void approved by '.$approver->name,
                ]);
            }

            return $sale->fresh();
        }, attempts: 3);
    }

    public function refund(User $actor, Sale $sale, array $data): Refund
    {
        return DB::transaction(function () use ($actor, $sale, $data): Refund {
            $sale = Sale::query()->with('items')->lockForUpdate()->findOrFail($sale->id);
            if ($sale->status !== Sale::STATUS_COMPLETED || Refund::query()->where('sale_id', $sale->id)->exists()) {
                throw ValidationException::withMessages(['sale' => 'This sale is not eligible for another refund.']);
            }

            $reasonId = $this->reasonId($data['reason_id'] ?? null, 'refund');
            $method = PaymentMethod::query()->whereKey($data['payment_method_id'])->where('is_active', true)->first();
            if (! $method) {
                throw ValidationException::withMessages(['payment_method_id' => 'Choose an active payment method.']);
            }
            if ($method->requires_reference && empty($data['reference'])) {
                throw ValidationException::withMessages(['reference' => 'This refund method requires a reference number.']);
            }

            $shift = Shift::query()->where('user_id', $actor->id)->where('status', Shift::STATUS_OPEN)->lockForUpdate()->first();
            if ($method->opens_drawer || $method->type === 'cash') {
                if (! $shift) {
                    throw ValidationException::withMessages(['payment_method_id' => 'Open a shift before issuing a cash refund.']);
                }
                if ($sale->total_cents > $shift->expected_cash) {
                    throw ValidationException::withMessages(['payment_method_id' => 'The open drawer does not have enough expected cash for this refund.']);
                }
                $shift->adjustExpectedCash(-$sale->total_cents);
            }

            $date = now()->toDateString();
            DB::table('refund_counters')->insertOrIgnore([
                'counter_date' => $date,
                'last_number' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $counter = RefundCounter::query()->where('counter_date', $date)->lockForUpdate()->firstOrFail();
            $counter->increment('last_number');
            $number = $counter->fresh()->last_number;

            $refund = Refund::create([
                'sale_id' => $sale->id,
                'shift_id' => $shift?->id,
                'user_id' => $actor->id,
                'reason_id' => $reasonId,
                'payment_method_id' => $method->id,
                'refund_no' => 'R'.now()->format('Ymd').'-'.str_pad((string) $number, 6, '0', STR_PAD_LEFT),
                'reason' => $data['reason'],
                'method_name' => $method->name,
                'method_type' => $method->type,
                'reference' => $data['reference'] ?? null,
                'amount_cents' => $sale->total_cents,
            ]);
            foreach ($sale->items as $item) {
                RefundItem::create([
                    'refund_id' => $refund->id,
                    'sale_item_id' => $item->id,
                    'name' => $item->name,
                    'quantity' => $item->quantity,
                    'amount_cents' => $item->line_total_cents,
                ]);
            }

            return $refund;
        }, attempts: 3);
    }

    private function reasonId(?int $id, string $type): ?int
    {
        if (! $id) {
            return null;
        }

        if (! Reason::query()->whereKey($id)->where('type', $type)->where('is_active', true)->exists()) {
            throw ValidationException::withMessages(['reason_id' => 'Choose an active reason for this action.']);
        }

        return $id;
    }

    private function authorizeByPin(string $pin, string $permission): User
    {
        $approver = User::query()->where('is_active', true)->whereNotNull('pin')->get()->first(
            fn (User $user): bool => $user->can($permission) && Hash::check($pin, $user->pin),
        );

        if (! $approver) {
            throw ValidationException::withMessages(['manager_pin' => 'This PIN does not belong to an active user with permission to approve this action.']);
        }

        return $approver;
    }
}
