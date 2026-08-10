<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    private function loginAsAdmin(): User
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user);

        return $user;
    }

    public function test_transaction_is_created_with_auto_invoice_and_calculated_total(): void
    {
        $this->loginAsAdmin();

        $customer = Customer::factory()->create();
        $service = Service::factory()->create([
            'name' => 'Cuci Kering',
            'unit_type' => 'kg',
            'price' => 8000,
            'estimated_days' => 2,
        ]);

        $this->post(route('transactions.store'), [
            'customer_id' => $customer->id,
            'entry_date' => '2026-01-05',
            'items' => [
                ['service_id' => $service->id, 'quantity' => 2.5],
            ],
        ])->assertRedirect();

        $transaction = Transaction::first();

        $this->assertNotNull($transaction);
        $this->assertStringStartsWith('LND-20260105-', $transaction->invoice_no);
        $this->assertEquals(20000, (float) $transaction->total);
        $this->assertEquals('2026-01-07', $transaction->estimated_date->format('Y-m-d'));
        $this->assertEquals('diterima', $transaction->status);
        $this->assertEquals('belum_lunas', $transaction->payment_status);
        $this->assertEquals(1, $transaction->items()->count());
        $this->assertEquals(20000, (float) $transaction->items()->first()->subtotal);
        $this->assertEquals($service->id, $transaction->items()->first()->service_id);
    }

    public function test_transaction_rejects_invalid_service_quantity(): void
    {
        $this->loginAsAdmin();

        $customer = Customer::factory()->create();
        $service = Service::factory()->create(['is_active' => true]);

        $this->post(route('transactions.store'), [
            'customer_id' => $customer->id,
            'entry_date' => '2026-01-05',
            'items' => [
                ['service_id' => $service->id, 'quantity' => 0],
            ],
        ])->assertSessionHasErrors('items.0.quantity');

        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_transaction_rejects_inactive_service(): void
    {
        $this->loginAsAdmin();

        $customer = Customer::factory()->create();
        $service = Service::factory()->create(['is_active' => false]);

        $this->post(route('transactions.store'), [
            'customer_id' => $customer->id,
            'entry_date' => '2026-01-05',
            'items' => [
                ['service_id' => $service->id, 'quantity' => 1],
            ],
        ])->assertSessionHasErrors('items.0.service_id');

        $this->assertDatabaseCount('transactions', 0);
    }
}
