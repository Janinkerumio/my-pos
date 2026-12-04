<?php

namespace Database\Seeders;

use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoBulkDataSeeder extends Seeder
{
    private string $now;

    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Demo data seeding is disabled in production.');

            return;
        }

        $this->now = now()->toDateTimeString();

        DB::transaction(function (): void {
            $this->seedStoreProfile();
            $this->seedUsers();
            $this->seedMasterFiles();
            $this->seedProducts();
            $this->seedSalesAndOperations();
        });
    }

    private function seedStoreProfile(): void
    {
        DB::table('store_profiles')->updateOrInsert(
            ['id' => 1],
            [
                'name' => 'Demo Corner Market',
                'address' => '120 Market Street, Quezon City, Metro Manila',
                'operation_started_at' => '2022-06-15',
                'owner_name' => 'Jamie Santos',
                'created_at' => $this->now,
                'updated_at' => $this->now,
            ],
        );
    }

    private function seedUsers(): void
    {
        $users = [
            ['name' => 'Demo Admin', 'email' => 'admin@example.test', 'role' => 'super-admin'],
            ['name' => 'Demo Cashier', 'email' => 'cashier@example.test', 'role' => 'cashier'],
            ['name' => 'Demo Cashier Extra', 'email' => 'cashier-extra@example.test', 'role' => 'cashier'],
            ['name' => 'Demo Inventory', 'email' => 'inventory@example.test', 'role' => 'inventory-personnel'],
            ['name' => 'Demo Staff', 'email' => 'staff@example.test', 'role' => 'staff'],
        ];

        $rows = array_map(fn (array $user): array => [
            'name' => $user['name'],
            'email' => $user['email'],
            'password' => Hash::make('password'),
            'pin' => Hash::make('1234'),
            'is_active' => true,
            'email_verified_at' => $this->now,
            'created_at' => $this->now,
            'updated_at' => $this->now,
        ], $users);

        DB::table('users')->upsert($rows, ['email'], [
            'name', 'password', 'pin', 'is_active', 'email_verified_at', 'updated_at',
        ]);

        foreach ($users as $data) {
            $user = User::query()->where('email', $data['email'])->firstOrFail();
            $user->syncRoles($data['role']);
            $user->syncPermissions($data['email'] === 'cashier-extra@example.test' ? ['inventory.view'] : []);
        }

        if (! DB::table('user_access_audits')->where('event', 'demo_user_seeded')->exists()) {
            $rows = User::query()->whereIn('email', array_column($users, 'email'))->get()
                ->map(fn (User $user): array => [
                    'actor_id' => $user->id,
                    'subject_id' => $user->id,
                    'event' => 'demo_user_seeded',
                    'before' => null,
                    'after' => json_encode(['email' => $user->email, 'role' => $user->getRoleNames()->first()]),
                    'created_at' => $this->now,
                    'updated_at' => $this->now,
                ])->all();

            DB::table('user_access_audits')->insert($rows);
        }
    }

    private function seedMasterFiles(): void
    {
        $this->upsert('categories', [
            ['name' => 'Beverages', 'is_active' => true],
            ['name' => 'Snacks', 'is_active' => true],
            ['name' => 'Grocery', 'is_active' => true],
            ['name' => 'Household', 'is_active' => true],
            ['name' => 'Personal Care', 'is_active' => true],
            ['name' => 'Fresh Food', 'is_active' => true],
            ['name' => 'Frozen Goods', 'is_active' => true],
            ['name' => 'Office Supplies', 'is_active' => true],
        ], ['name'], ['is_active']);

        $this->upsert('units', [
            ['name' => 'Piece', 'abbreviation' => 'pc', 'is_active' => true],
            ['name' => 'Bottle', 'abbreviation' => 'btl', 'is_active' => true],
            ['name' => 'Pack', 'abbreviation' => 'pk', 'is_active' => true],
            ['name' => 'Kilogram', 'abbreviation' => 'kg', 'is_active' => true],
            ['name' => 'Liter', 'abbreviation' => 'L', 'is_active' => true],
        ], ['abbreviation'], ['name', 'is_active']);

        $this->upsert('taxes', [[
            'name' => 'VAT (configure rate)', 'code' => 'vat', 'type' => 'vat', 'rate_bps' => 0,
            'is_inclusive' => config('pos.default_tax_inclusive'), 'is_default' => false,
            'is_system' => true, 'is_active' => true,
        ]], ['code'], ['name', 'type', 'rate_bps', 'is_inclusive', 'is_default', 'is_system', 'is_active']);

        $this->upsert('payment_methods', [
            ['name' => 'Cash', 'code' => 'cash', 'type' => 'cash', 'requires_reference' => false, 'opens_drawer' => true, 'is_system' => true, 'is_active' => true, 'sort_order' => 0],
            ['name' => 'Card', 'code' => 'card', 'type' => 'card', 'requires_reference' => true, 'opens_drawer' => false, 'is_system' => true, 'is_active' => true, 'sort_order' => 10],
            ['name' => 'E-wallet', 'code' => 'e-wallet', 'type' => 'e_wallet', 'requires_reference' => true, 'opens_drawer' => false, 'is_system' => true, 'is_active' => true, 'sort_order' => 20],
            ['name' => 'Bank Transfer', 'code' => 'bank-transfer', 'type' => 'bank_transfer', 'requires_reference' => true, 'opens_drawer' => false, 'is_system' => false, 'is_active' => true, 'sort_order' => 30],
        ], ['code'], ['name', 'type', 'requires_reference', 'opens_drawer', 'is_active', 'sort_order']);

        $this->upsert('reasons', [
            ['type' => 'void', 'name' => 'Incorrect item scanned', 'is_active' => true],
            ['type' => 'void', 'name' => 'Duplicate transaction', 'is_active' => true],
            ['type' => 'refund', 'name' => 'Damaged item', 'is_active' => true],
            ['type' => 'refund', 'name' => 'Customer changed mind', 'is_active' => true],
            ['type' => 'cash_in', 'name' => 'Change fund replenishment', 'is_active' => true],
            ['type' => 'cash_out', 'name' => 'Petty cash expense', 'is_active' => true],
        ], ['type', 'name'], ['is_active']);
    }

    private function seedProducts(): void
    {
        $categoryIds = DB::table('categories')->pluck('id', 'name');
        $unitIds = DB::table('units')->pluck('id', 'abbreviation');
        $taxId = DB::table('taxes')->where('code', 'vat')->value('id');

        $catalog = [
            ['Sparkling Water', 'DEMO-1001', 4500, 28, 'Beverages', 'btl'], ['Bottled Water', 'DEMO-1002', 2500, 42, 'Beverages', 'btl'],
            ['Orange Juice', 'DEMO-1003', 6800, 20, 'Beverages', 'btl'], ['Coffee Can', 'DEMO-1004', 5200, 16, 'Beverages', 'btl'],
            ['Iced Tea', 'DEMO-1005', 3900, 31, 'Beverages', 'btl'], ['Cola 1.5 L', 'DEMO-1006', 8500, 18, 'Beverages', 'btl'],
            ['Potato Chips', 'DEMO-1007', 7500, 18, 'Snacks', 'pk'], ['Chocolate Bar', 'DEMO-1008', 4900, 24, 'Snacks', 'pc'],
            ['Crackers', 'DEMO-1009', 3900, 30, 'Snacks', 'pk'], ['Trail Mix', 'DEMO-1010', 8900, 12, 'Snacks', 'pk'],
            ['Cookies', 'DEMO-1011', 6200, 20, 'Snacks', 'pk'], ['Corn Chips', 'DEMO-1012', 5500, 15, 'Snacks', 'pk'],
            ['Rice 1 kg', 'DEMO-1013', 7200, 25, 'Grocery', 'kg'], ['Pasta', 'DEMO-1014', 5600, 22, 'Grocery', 'pk'],
            ['Canned Tomatoes', 'DEMO-1015', 4300, 14, 'Grocery', 'pc'], ['Cooking Oil', 'DEMO-1016', 11500, 10, 'Grocery', 'L'],
            ['Soy Sauce', 'DEMO-1017', 4800, 14, 'Grocery', 'btl'], ['Instant Noodles', 'DEMO-1018', 1800, 60, 'Grocery', 'pk'],
            ['Dish Soap', 'DEMO-1019', 9900, 8, 'Household', 'btl'], ['Paper Towels', 'DEMO-1020', 12500, 9, 'Household', 'pk'],
            ['Laundry Detergent', 'DEMO-1021', 18900, 11, 'Household', 'pk'], ['Garbage Bags', 'DEMO-1022', 6500, 17, 'Household', 'pk'],
            ['Shampoo', 'DEMO-1023', 15900, 12, 'Personal Care', 'btl'], ['Toothpaste', 'DEMO-1024', 8900, 18, 'Personal Care', 'pc'],
            ['Bath Soap', 'DEMO-1025', 4200, 30, 'Personal Care', 'pc'], ['Hand Sanitizer', 'DEMO-1026', 7500, 13, 'Personal Care', 'btl'],
            ['Bananas', 'DEMO-1027', 8900, 35, 'Fresh Food', 'kg'], ['Eggs 6-pack', 'DEMO-1028', 7200, 15, 'Fresh Food', 'pk'],
            ['Milk 1 L', 'DEMO-1029', 9900, 12, 'Fresh Food', 'L'], ['Cheddar Cheese', 'DEMO-1030', 14500, 7, 'Fresh Food', 'pk'],
            ['Frozen Peas', 'DEMO-1031', 8200, 9, 'Frozen Goods', 'pk'], ['Ice Cream', 'DEMO-1032', 17900, 6, 'Frozen Goods', 'pc'],
            ['Ballpoint Pen', 'DEMO-1033', 1800, 40, 'Office Supplies', 'pc'], ['Notebook', 'DEMO-1034', 5500, 22, 'Office Supplies', 'pc'],
        ];

        $rows = array_map(fn (array $product): array => [
            'category_id' => $categoryIds[$product[4]],
            'unit_id' => $unitIds[$product[5]],
            'tax_id' => $taxId,
            'name' => $product[0],
            'barcode' => $product[1],
            'price_cents' => $product[2],
            'track_stock' => true,
            'stock' => $product[3],
            'is_active' => true,
            'created_at' => $this->now,
            'updated_at' => $this->now,
        ], $catalog);

        DB::table('products')->upsert($rows, ['barcode'], [
            'category_id', 'unit_id', 'tax_id', 'name', 'price_cents', 'track_stock', 'is_active', 'updated_at',
        ]);
    }

    private function seedSalesAndOperations(): void
    {
        $userIds = User::query()->whereIn('email', [
            'admin@example.test', 'cashier@example.test', 'cashier-extra@example.test', 'inventory@example.test',
        ])->pluck('id', 'email');
        $productRows = DB::table('products')->where('barcode', 'like', 'DEMO-%')->get()->keyBy('barcode');
        $paymentMethods = DB::table('payment_methods')->pluck('id', 'code');
        $reasonIds = DB::table('reasons')->pluck('id', 'name');
        $shifts = $this->seedShifts($userIds);
        $this->seedStockMovements($productRows, $userIds);

        $sales = [];
        $itemRows = [];
        $paymentRows = [];
        $receiptDate = now()->toDateString();

        for ($index = 1; $index <= 30; $index++) {
            $day = ($index - 1) % 14;
            $cashierEmail = $index % 2 === 0 ? 'cashier-extra@example.test' : 'cashier@example.test';
            $cashierId = $userIds[$cashierEmail];
            $shiftId = $shifts[$cashierEmail][$day === 0 ? 'open' : 'closed'];
            $firstProduct = $productRows['DEMO-'.str_pad((string) (1001 + (($index * 3) % 34)), 4, '0', STR_PAD_LEFT)];
            $secondProduct = $productRows['DEMO-'.str_pad((string) (1001 + (($index * 7 + 4) % 34)), 4, '0', STR_PAD_LEFT)];
            $firstQuantity = 1 + ($index % 3);
            $secondQuantity = 1;
            $subtotal = ($firstProduct->price_cents * $firstQuantity) + $secondProduct->price_cents;
            $discount = 0;
            $total = $subtotal;
            $createdAt = now()->subDays($day)->setTime(9 + ($index % 10), ($index * 7) % 60)->toDateTimeString();
            $uuid = sprintf('00000000-0000-4000-8000-%012d', $index);
            $receipt = 'DEMO-'.now()->subDays($day)->format('Ymd').'-'.str_pad((string) $index, 5, '0', STR_PAD_LEFT);

            $sales[] = [
                'client_uuid' => $uuid, 'receipt_no' => $receipt, 'shift_id' => $shiftId, 'user_id' => $cashierId,
                'status' => Sale::STATUS_COMPLETED, 'subtotal_cents' => $subtotal, 'discount_total_cents' => $discount,
                'tax_total_cents' => 0, 'total_cents' => $total, 'tendered_cents' => $total,
                'change_due_cents' => 0, 'created_at' => $createdAt, 'updated_at' => $createdAt,
            ];
            $itemRows[$uuid] = [
                [$firstProduct, $firstQuantity], [$secondProduct, $secondQuantity],
            ];
            $paymentRows[$uuid] = [
                'user_id' => $cashierId,
                'payment_method_id' => $paymentMethods[['cash', 'card', 'e-wallet'][$index % 3]],
                'method_name' => ['Cash', 'Card', 'E-wallet'][$index % 3],
                'method_type' => ['cash', 'card', 'e_wallet'][$index % 3],
                'opens_drawer' => $index % 3 === 0,
                'amount_cents' => $total,
                'reference' => $index % 3 === 0 ? 'DEMO-PAY-'.$index : null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ];
        }

        DB::table('sales')->upsert($sales, ['client_uuid'], [
            'receipt_no', 'shift_id', 'user_id', 'status', 'subtotal_cents', 'discount_total_cents', 'tax_total_cents',
            'total_cents', 'tendered_cents', 'change_due_cents', 'updated_at',
        ]);

        $saleModels = Sale::query()->whereIn('client_uuid', array_column($sales, 'client_uuid'))->get()->keyBy('client_uuid');
        foreach ($sales as $saleData) {
            $sale = $saleModels[$saleData['client_uuid']];
            if (DB::table('sale_items')->where('sale_id', $sale->id)->exists()) {
                continue;
            }

            foreach ($itemRows[$saleData['client_uuid']] as [$product, $quantity]) {
                $lineTotal = $product->price_cents * $quantity;
                DB::table('sale_items')->insert([
                    'sale_id' => $sale->id, 'product_id' => $product->id, 'name' => $product->name,
                    'barcode' => $product->barcode, 'unit_name' => $product->unit_id ? DB::table('units')->where('id', $product->unit_id)->value('name') : null,
                    'unit_price_cents' => $product->price_cents, 'quantity' => $quantity, 'discount_cents' => 0,
                    'tax_cents' => 0, 'tax_name' => null, 'tax_rate_bps' => 0, 'tax_is_inclusive' => true,
                    'line_total_cents' => $lineTotal, 'created_at' => $saleData['created_at'], 'updated_at' => $saleData['created_at'],
                ]);
            }

            DB::table('payments')->insert([
                ['sale_id' => $sale->id, ...$paymentRows[$saleData['client_uuid']]],
            ]);
        }

        $this->seedCashMovements($shifts, $userIds, $reasonIds);
        $this->seedRefund($saleModels, $shifts, $userIds, $paymentMethods, $reasonIds);
        $this->seedCounters($receiptDate);

    }

    private function seedShifts($userIds): array
    {
        $result = [];
        foreach (['cashier@example.test', 'cashier-extra@example.test'] as $email) {
            foreach (['open', 'closed'] as $status) {
                $openedAt = now()->subDays($status === 'open' ? 0 : 2)->setTime(8, 0)->toDateTimeString();
                $existing = DB::table('shifts')->where('user_id', $userIds[$email])->where('opened_at', $openedAt)->first();
                if ($existing) {
                    $result[$email][$status] = $existing->id;

                    continue;
                }

                $id = DB::table('shifts')->insertGetId([
                    'user_id' => $userIds[$email], 'status' => $status, 'opening_float' => 20000,
                    'expected_cash' => 20000, 'counted_cash' => $status === 'closed' ? 20000 : null,
                    'variance' => $status === 'closed' ? 0 : null, 'opened_at' => $openedAt,
                    'closed_at' => $status === 'closed' ? now()->subDays(2)->setTime(17, 0)->toDateTimeString() : null,
                    'created_at' => $openedAt, 'updated_at' => $this->now,
                ]);
                $result[$email][$status] = $id;
            }
        }

        return $result;
    }

    private function seedStockMovements($products, $userIds): void
    {
        foreach ($products->take(12) as $product) {
            $note = 'Demo opening stock';
            if (! DB::table('stock_movements')->where('product_id', $product->id)->where('note', $note)->exists()) {
                DB::table('stock_movements')->insert([
                    'product_id' => $product->id, 'sale_id' => null, 'user_id' => $userIds['inventory@example.test'],
                    'type' => 'received', 'quantity' => (float) $product->stock, 'note' => $note,
                    'created_at' => now()->subDays(15)->toDateTimeString(), 'updated_at' => $this->now,
                ]);
            }
        }
    }

    private function seedCashMovements(array $shifts, $userIds, $reasonIds): void
    {
        $shiftId = $shifts['cashier@example.test']['open'];
        foreach ([
            ['type' => 'in', 'amount_cents' => 50000, 'reason_id' => $reasonIds['Change fund replenishment'], 'reason' => 'Demo change fund replenishment'],
            ['type' => 'out', 'amount_cents' => 12000, 'reason_id' => $reasonIds['Petty cash expense'], 'reason' => 'Demo petty cash purchase'],
        ] as $movement) {
            if (! DB::table('cash_movements')->where('shift_id', $shiftId)->where('reason', $movement['reason'])->exists()) {
                DB::table('cash_movements')->insert([
                    ...$movement, 'shift_id' => $shiftId, 'user_id' => $userIds['cashier@example.test'],
                    'created_at' => $this->now, 'updated_at' => $this->now,
                ]);
            }
        }
    }

    private function seedRefund($sales, array $shifts, $userIds, $paymentMethods, $reasonIds): void
    {
        $sale = $sales->first();
        $refundNo = 'RDEMO-'.now()->format('Ymd').'-000001';
        if (! $sale || DB::table('refunds')->where('refund_no', $refundNo)->exists()) {
            return;
        }

        $refundId = DB::table('refunds')->insertGetId([
            'sale_id' => $sale->id, 'shift_id' => $shifts['cashier@example.test']['open'],
            'user_id' => $userIds['cashier@example.test'], 'reason_id' => $reasonIds['Damaged item'],
            'payment_method_id' => $paymentMethods['cash'], 'refund_no' => $refundNo,
            'reason' => 'Demo damaged item refund', 'method_name' => 'Cash', 'method_type' => 'cash',
            'reference' => null, 'amount_cents' => $sale->total_cents,
            'created_at' => $this->now, 'updated_at' => $this->now,
        ]);

        foreach (DB::table('sale_items')->where('sale_id', $sale->id)->get() as $item) {
            DB::table('refund_items')->insert([
                'refund_id' => $refundId, 'sale_item_id' => $item->id, 'name' => $item->name,
                'quantity' => $item->quantity, 'amount_cents' => $item->line_total_cents,
                'created_at' => $this->now, 'updated_at' => $this->now,
            ]);
        }
    }

    private function seedCounters(string $date): void
    {
        $receiptNumber = (int) DB::table('sales')->whereDate('created_at', $date)->where('receipt_no', 'like', 'DEMO-%')->count();
        DB::table('receipt_counters')->updateOrInsert(
            ['counter_date' => $date],
            ['last_number' => $receiptNumber, 'created_at' => $this->now, 'updated_at' => $this->now],
        );

        DB::table('refund_counters')->updateOrInsert(
            ['counter_date' => $date],
            ['last_number' => DB::table('refunds')->whereDate('created_at', $date)->where('refund_no', 'like', 'RDEMO-%')->count(), 'created_at' => $this->now, 'updated_at' => $this->now],
        );
    }

    private function upsert(string $table, array $rows, array $uniqueBy, array $updates): void
    {
        $rows = array_map(fn (array $row): array => [
            ...$row,
            'created_at' => $this->now,
            'updated_at' => $this->now,
        ], $rows);

        DB::table($table)->upsert($rows, $uniqueBy, [...$updates, 'updated_at']);
    }
}
