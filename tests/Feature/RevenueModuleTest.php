<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Revenue;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RevenueModuleTest extends TestCase
{
    use RefreshDatabase;

    protected Branch $branch1;
    protected Branch $branch2;
    protected User $owner;
    protected User $admin1;
    protected User $admin2;
    protected Revenue $revenue1;
    protected Revenue $revenue2;

    protected function setUp(): void
    {
        parent::setUp();

        // Create branches
        $this->branch1 = Branch::create(['name' => 'Cabang 1', 'city' => 'Jakarta', 'address' => 'Alamat 1']);
        $this->branch2 = Branch::create(['name' => 'Cabang 2', 'city' => 'Surabaya', 'address' => 'Alamat 2']);

        // Create users
        $this->owner = User::create([
            'name' => 'Owner User',
            'email' => 'owner@test.com',
            'password' => bcrypt('password'),
            'role' => 'owner',
            'branch_id' => null,
        ]);

        $this->admin1 = User::create([
            'name' => 'Admin 1 User',
            'email' => 'admin1@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'branch_id' => $this->branch1->id,
        ]);

        $this->admin2 = User::create([
            'name' => 'Admin 2 User',
            'email' => 'admin2@test.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'branch_id' => $this->branch2->id,
        ]);

        // Create sample revenues
        $this->revenue1 = Revenue::create([
            'branch_id' => $this->branch1->id,
            'revenue_date' => '2026-06-20',
            'amount' => 500000.00,
            'notes' => 'Revenue Cabang 1'
        ]);

        $this->revenue2 = Revenue::create([
            'branch_id' => $this->branch2->id,
            'revenue_date' => '2026-06-25',
            'amount' => 750000.00,
            'notes' => 'Revenue Cabang 2'
        ]);
    }

    public function test_admin_can_only_view_own_branch_revenues()
    {
        // Login as Admin 1
        $response = $this->actingAs($this->admin1)
            ->get(route('admin.revenues.index'));

        $response->assertStatus(200);
        $response->assertSee('Revenue Cabang 1');
        $response->assertDontSee('Revenue Cabang 2');
    }

    public function test_admin_cannot_view_other_branch_revenue_details()
    {
        // Admin 1 tries to edit Revenue of Branch 2
        $response = $this->actingAs($this->admin1)
            ->get(route('admin.revenues.edit', $this->revenue2->id));

        $response->assertStatus(403);
    }

    public function test_admin_can_create_revenue_for_own_branch_automatically()
    {
        $response = $this->actingAs($this->admin1)
            ->post(route('admin.revenues.store'), [
                'revenue_date' => '2026-06-26',
                'amount' => 100000.00,
                'notes' => 'New Revenue Admin 1',
            ]);

        $response->assertRedirect(route('admin.revenues.index'));
        
        $this->assertDatabaseHas('revenues', [
            'branch_id' => $this->branch1->id,
            'revenue_date' => '2026-06-26 00:00:00',
            'amount' => 100000.00,
            'notes' => 'New Revenue Admin 1',
        ]);
    }

    public function test_revenue_amount_must_be_positive()
    {
        $response = $this->actingAs($this->admin1)
            ->post(route('admin.revenues.store'), [
                'revenue_date' => '2026-06-26',
                'amount' => -5000.00, // Negative amount
                'notes' => 'Negative revenue test',
            ]);

        $response->assertSessionHasErrors('amount');
        
        $this->assertDatabaseMissing('revenues', [
            'notes' => 'Negative revenue test',
        ]);
    }

    public function test_owner_can_view_all_branch_revenues_and_filter()
    {
        // Login as Owner
        $response = $this->actingAs($this->owner)
            ->get(route('owner.revenues.index'));

        $response->assertStatus(200);
        $response->assertSee('Revenue Cabang 1');
        $response->assertSee('Revenue Cabang 2');

        // Filter by branch 1
        $responseFiltered = $this->actingAs($this->owner)
            ->get(route('owner.revenues.index', ['branch_id' => $this->branch1->id]));

        $responseFiltered->assertStatus(200);
        $responseFiltered->assertSee('Revenue Cabang 1');
        $responseFiltered->assertDontSee('Revenue Cabang 2');
    }
}
