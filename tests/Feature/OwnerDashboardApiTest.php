<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Revenue;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnerDashboardApiTest extends TestCase
{
    use RefreshDatabase;

    protected Branch $branch1;
    protected User $owner;
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // Create branch
        $this->branch1 = Branch::create([
            'name' => 'Cabang Bandung',
            'city' => 'Bandung',
            'address' => 'Jl. Dago No. 10'
        ]);

        // Create users
        $this->owner = User::create([
            'name' => 'Owner User',
            'email' => 'owner@test.com',
            'password' => bcrypt('password'),
            'role' => 'owner',
            'branch_id' => null,
        ]);

        $this->admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'branch_id' => $this->branch1->id,
        ]);

        // Seed initial data
        Revenue::create([
            'branch_id' => $this->branch1->id,
            'revenue_date' => '2026-06-25',
            'amount' => 500000.00,
            'notes' => 'Initial Revenue'
        ]);

        Expense::create([
            'branch_id' => $this->branch1->id,
            'expense_date' => '2026-06-25',
            'amount' => 200000.00,
            'notes' => 'Initial Expense'
        ]);
    }

    public function test_guest_cannot_access_owner_dashboard_api()
    {
        $response = $this->get(route('owner.dashboard.api-data'));
        $response->assertRedirect(route('login'));
    }

    public function test_admin_cannot_access_owner_dashboard_api()
    {
        $response = $this->actingAs($this->admin)
            ->get(route('owner.dashboard.api-data'));

        $response->assertStatus(403);
    }

    public function test_owner_can_access_owner_dashboard_api()
    {
        $response = $this->actingAs($this->owner)
            ->get(route('owner.dashboard.api-data'));

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'totalRevenue',
            'totalExpense',
            'grossProfit',
            'profitMargin',
            'bestBranch',
            'worstBranch',
        ]);

        // Rev: 500k, Exp: 200k -> GP: 300k -> Margin: 60%
        $response->assertJsonFragment([
            'totalRevenue' => 500000.00,
            'totalExpense' => 200000.00,
            'grossProfit' => 300000.00,
            'profitMargin' => 60.00,
        ]);
    }

    public function test_dashboard_api_reflects_newly_added_data()
    {
        // Add new revenue
        Revenue::create([
            'branch_id' => $this->branch1->id,
            'revenue_date' => '2026-06-25',
            'amount' => 1500000.00,
            'notes' => 'New Revenue'
        ]);

        // Add new expense
        Expense::create([
            'branch_id' => $this->branch1->id,
            'expense_date' => '2026-06-25',
            'amount' => 300000.00,
            'notes' => 'New Expense'
        ]);

        // Consolidated stats should now be:
        // Rev: 500k + 1.5M = 2M
        // Exp: 200k + 300k = 500k
        // GP: 2M - 500k = 1.5M
        // Margin: (1.5M / 2M) * 100 = 75%
        $response = $this->actingAs($this->owner)
            ->get(route('owner.dashboard.api-data'));

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'totalRevenue' => 2000000.00,
            'totalExpense' => 500000.00,
            'grossProfit' => 1500000.00,
            'profitMargin' => 75.00,
        ]);
    }
}
