<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Revenue;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected Branch $branch1;
    protected Branch $branch2;
    protected User $admin1;
    protected User $admin2;
    protected User $owner;

    protected function setUp(): void
    {
        parent::setUp();

        // Create branches
        $this->branch1 = Branch::create(['name' => 'Cabang Jakarta', 'city' => 'Jakarta', 'address' => 'Jl. Sudirman']);
        $this->branch2 = Branch::create(['name' => 'Cabang Surabaya', 'city' => 'Surabaya', 'address' => 'Jl. Basuki']);

        // Create Users
        $this->owner = User::create([
            'name' => 'Owner User',
            'email' => 'owner@test.com',
            'password' => bcrypt('password'),
            'role' => 'owner',
            'branch_id' => null,
        ]);

        $this->admin1 = User::create([
            'name' => 'Admin Jakarta',
            'email' => 'admin.jkt@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'branch_id' => $this->branch1->id,
        ]);

        $this->admin2 = User::create([
            'name' => 'Admin Surabaya',
            'email' => 'admin.sby@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'branch_id' => $this->branch2->id,
        ]);

        $now = now();
        
        // Seed revenues for Jakarta (current month)
        Revenue::create([
            'branch_id' => $this->branch1->id,
            'revenue_date' => $now->copy()->format('Y-m-d'),
            'amount' => 5000.00,
            'notes' => 'Revenue Jkt Hari Ini'
        ]);
        // Seed revenues for Jakarta (past month - shouldn't count in this month's stats)
        Revenue::create([
            'branch_id' => $this->branch1->id,
            'revenue_date' => $now->copy()->subMonth()->format('Y-m-d'),
            'amount' => 3000.00,
            'notes' => 'Revenue Jkt Bulan Lalu'
        ]);

        // Seed expenses for Jakarta (current month)
        Expense::create([
            'branch_id' => $this->branch1->id,
            'expense_date' => $now->copy()->format('Y-m-d'),
            'amount' => 2000.00,
            'notes' => 'Expense Jkt Hari Ini'
        ]);

        // Seed revenues for Surabaya (should not be visible to Jakarta admin)
        Revenue::create([
            'branch_id' => $this->branch2->id,
            'revenue_date' => $now->copy()->format('Y-m-d'),
            'amount' => 8000.00,
            'notes' => 'Revenue Sby Hari Ini'
        ]);
    }

    public function test_guest_cannot_access_admin_dashboard()
    {
        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_owner_cannot_access_admin_dashboard()
    {
        $response = $this->actingAs($this->owner)
            ->get(route('admin.dashboard'));

        $response->assertStatus(403);
    }

    public function test_admin_can_access_own_dashboard_and_see_own_data_only()
    {
        $response = $this->actingAs($this->admin1)
            ->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Cabang Jakarta');
        $response->assertDontSee('Cabang Surabaya');

        // Check if KPI calculations are correct (current month only)
        // Jakarta revenues: 5000 (current month), 3000 (past month) -> Total: 5000
        // Jakarta expenses: 2000 (current month) -> Total: 2000
        // Profit: 5000 - 2000 = 3000
        $response->assertSee('Rp 5.000,00'); // Pendapatan
        $response->assertSee('Rp 2.000,00'); // Pengeluaran
        $response->assertSee('Rp 3.000,00'); // Profit

        // Check if recent activities list works
        $response->assertSee('Revenue Jkt Hari Ini');
        $response->assertDontSee('Revenue Sby Hari Ini'); // Security check: cannot see branch 2 data
    }
}
