<?php

namespace App\Services\Sale;

use App\Models\Payment;
use App\Models\ReceiptCounter;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class SaleService
{
    use SaleItems;
    use SalePayments;
    use SaleStock;
    use SaleTotals;

    public function __construct(private SaleReceiptService $receipts) {}

    public static function hold(User $cashier, array $request): array
    {
        return DB::transaction(function () use ($cashier, $request): array {
            $shift = Shift::query()->where('user_id', $cashier->id)->where('status', Shift::STATUS_OPEN)->lockForUpdate()->first();
            if (! $shift) {
                throw ValidationException::withMessages(['shift' => 'Open a shift before holding a ticket.']);
            }

            $sale = Sale::query()->where('client_uuid', $request['client_uuid'])->lockForUpdate()->first();
            if ($sale && ($sale->user_id !== $cashier->id || $sale->status !== Sale::STATUS_DRAFT)) {
                throw ValidationException::withMessages(['ticket' => 'This ticket cannot be changed.']);
            }

            $totals = self::calculateTotals(self::resolveItems($request['items']));
            $attributes = [
                'shift_id' => $shift->id,
                'user_id' => $cashier->id,
                'status' => Sale::STATUS_DRAFT,
                'subtotal_cents' => $totals['subtotal_cents'],
                'discount_total_cents' => 0,
                'tax_total_cents' => $totals['tax_total_cents'],
                'total_cents' => $totals['total_cents'],
                'tendered_cents' => 0,
                'change_due_cents' => 0,
            ];

            if ($sale) {
                $sale->update($attributes);
                $sale->items()->delete();
            } else {
                $sale = Sale::create(['client_uuid' => $request['client_uuid'], ...$attributes]);
            }

            foreach ($totals['lines'] as $line) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $line['product_id'],
                    'name' => $line['name'],
                    'barcode' => $line['barcode'],
                    'unit_name' => $line['unit_name'],
                    'unit_price_cents' => $line['unit_price_cents'],
                    'quantity' => $line['quantity'],
                    'discount_cents' => $line['discount_cents'],
                    'tax_cents' => $line['tax_cents'],
                    'tax_name' => $line['tax_name'],
                    'tax_rate_bps' => $line['tax_rate_bps'],
                    'tax_is_inclusive' => $line['tax_is_inclusive'],
                    'line_total_cents' => $line['line_total_cents'],
                ]);
            }

            return ['success' => true, 'ticket_id' => $sale->id];
        }, attempts: 3);
    }

    public function checkout(User $cashier, array $request): array
    {
        $existing = Sale::query()->where('client_uuid', $request['client_uuid'])->first();

        if ($existing?->status === Sale::STATUS_COMPLETED) {
            if ($existing->user_id !== $cashier->id) {
                return ['success' => false, 'message' => 'This checkout attempt is unavailable.'];
            }

            return ['success' => true, 'duplicate' => true, 'receipt' => $this->receipts->data($existing)];
        }

        if ($existing && ($existing->status !== Sale::STATUS_DRAFT || $existing->user_id !== $cashier->id)) {
            return ['success' => false, 'message' => 'This checkout attempt already failed. Start a new sale and try again.'];
        }

        try {
            return DB::transaction(function () use ($cashier, $request): array {
                $existing = Sale::query()->where('client_uuid', $request['client_uuid'])->lockForUpdate()->first();
                if ($existing?->status === Sale::STATUS_COMPLETED) {
                    if ($existing->user_id !== $cashier->id) {
                        throw ValidationException::withMessages(['checkout' => 'This checkout attempt is unavailable.']);
                    }

                    return ['success' => true, 'duplicate' => true, 'receipt' => $this->receipts->data($existing)];
                }
                if ($existing && ($existing->status !== Sale::STATUS_DRAFT || $existing->user_id !== $cashier->id)) {
                    throw ValidationException::withMessages(['checkout' => 'This checkout attempt is already being processed.']);
                }

                $shift = Shift::query()->where('user_id', $cashier->id)->where('status', Shift::STATUS_OPEN)->lockForUpdate()->first();
                if (! $shift) {
                    throw ValidationException::withMessages(['shift' => 'Open a shift before completing a sale.']);
                }

                $lines = self::resolveItems($request['items']);
                $totals = self::calculateTotals($lines);
                $paymentLines = [];
                $cashReceived = 0;
                if (! empty($request['payments'])) {
                    $paymentTotal = 0;
                    foreach ($request['payments'] as $paymentData) {
                        $method = self::resolveMethod((int) $paymentData['payment_method_id']);
                        $reference = trim((string) ($paymentData['reference'] ?? ''));
                        if ($method->requires_reference && $reference === '') {
                            throw ValidationException::withMessages(['payments' => "{$method->name} requires a reference number."]);
                        }

                        $amount = (int) $paymentData['amount_cents'];
                        $paymentTotal += $amount;
                        if ($method->opens_drawer || $method->type === 'cash') {
                            $cashReceived += $amount;
                        }
                        $paymentLines[] = ['method' => $method, 'amount' => $amount, 'reference' => $reference ?: null];
                    }
                    if ($paymentTotal !== $totals['total_cents']) {
                        throw ValidationException::withMessages(['payments' => 'Payment amounts must add up to the sale total.']);
                    }
                    $tendered = $paymentTotal;
                    $changeDue = 0;
                } else {
                    $method = self::resolveCashMethod((int) $request['payment_method_id']);
                    $tendered = (int) $request['tendered_cents'];
                    if ($tendered < $totals['total_cents']) {
                        throw ValidationException::withMessages(['tendered_cents' => 'Cash tender must cover the sale total.']);
                    }
                    $changeDue = $tendered - $totals['total_cents'];
                    $cashReceived = $tendered;
                    $paymentLines[] = ['method' => $method, 'amount' => $tendered, 'reference' => null];
                }

                $saleAttributes = [
                    'shift_id' => $shift->id,
                    'user_id' => $cashier->id,
                    'status' => Sale::STATUS_DRAFT,
                    'subtotal_cents' => $totals['subtotal_cents'],
                    'discount_total_cents' => $totals['discount_total_cents'],
                    'tax_total_cents' => $totals['tax_total_cents'],
                    'total_cents' => $totals['total_cents'],
                    'tendered_cents' => $tendered,
                    'change_due_cents' => $changeDue,
                ];

                if ($existing) {
                    $sale = $existing;
                    $sale->update($saleAttributes);
                    $sale->items()->delete();
                    $sale->payments()->delete();
                } else {
                    $sale = Sale::create(['client_uuid' => $request['client_uuid'], ...$saleAttributes]);
                }

                foreach ($totals['lines'] as $line) {
                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'product_id' => $line['product_id'],
                        'name' => $line['name'],
                        'barcode' => $line['barcode'],
                        'unit_name' => $line['unit_name'],
                        'unit_price_cents' => $line['unit_price_cents'],
                        'quantity' => $line['quantity'],
                        'discount_cents' => $line['discount_cents'],
                        'tax_cents' => $line['tax_cents'],
                        'tax_name' => $line['tax_name'],
                        'tax_rate_bps' => $line['tax_rate_bps'],
                        'tax_is_inclusive' => $line['tax_is_inclusive'],
                        'line_total_cents' => $line['line_total_cents'],
                    ]);
                }

                foreach ($paymentLines as $paymentLine) {
                    Payment::create([
                        'sale_id' => $sale->id,
                        'payment_method_id' => $paymentLine['method']->id,
                        'user_id' => $cashier->id,
                        'method_name' => $paymentLine['method']->name,
                        'method_type' => $paymentLine['method']->type,
                        'opens_drawer' => $paymentLine['method']->opens_drawer,
                        'amount_cents' => $paymentLine['amount'],
                        'reference' => $paymentLine['reference'],
                    ]);
                }

                self::deductStock($totals['lines'], $sale, $cashier);

                $receiptDate = now()->toDateString();
                DB::table('receipt_counters')->insertOrIgnore([
                    'counter_date' => $receiptDate,
                    'last_number' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $counter = ReceiptCounter::query()->where('counter_date', $receiptDate)->lockForUpdate()->firstOrFail();
                $counter->increment('last_number');
                $sale->update([
                    'receipt_no' => now()->format('Ymd').'-'.str_pad((string) $counter->fresh()->last_number, 6, '0', STR_PAD_LEFT),
                    'status' => Sale::STATUS_COMPLETED,
                ]);

                $shift->increment('expected_cash', $cashReceived - $sale->change_due_cents);

                return ['success' => true, 'duplicate' => false, 'receipt' => $this->receipts->data($sale->fresh())];
            }, attempts: 3);
        } catch (Throwable $exception) {
            if (! $exception instanceof ValidationException) {
                Log::error('POS checkout failed', ['client_uuid' => $request['client_uuid'], 'exception' => $exception]);
            }

            $failedAttempt = Sale::query()->firstOrCreate(
                ['client_uuid' => $request['client_uuid']],
                ['user_id' => $cashier->id, 'status' => Sale::STATUS_FAILED],
            );

            if ($failedAttempt->status === Sale::STATUS_COMPLETED) {
                if ($failedAttempt->user_id !== $cashier->id) {
                    return ['success' => false, 'message' => 'This checkout attempt is unavailable.'];
                }

                return ['success' => true, 'duplicate' => true, 'receipt' => $this->receipts->data($failedAttempt)];
            }

            return [
                'success' => false,
                'message' => $exception instanceof ValidationException
                    ? collect($exception->errors())->flatten()->first()
                    : 'The sale could not be completed. No payment was recorded. Start a new attempt.',
            ];
        }
    }

}
