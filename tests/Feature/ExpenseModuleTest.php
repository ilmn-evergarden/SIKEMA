<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseModuleTest extends TestCase
{
    use RefreshDatabase;

    protected Branch $branch1;
    protected Branch $branch2;
    protected User $owner;
    protected User $admin1;
    protected User $admin2;
    protected Expense $expense1;
    protected Expense $expense2;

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

        // Create sample expenses
        $this->expense1 = Expense::create([
            'branch_id' => $this->branch1->id,
            'expense_date' => '2026-06-20',
            'amount' => 300000.00,
            'notes' => 'Expense Cabang 1'
        ]);

        $this->expense2 = Expense::create([
            'branch_id' => $this->branch2->id,
            'expense_date' => '2026-06-25',
            'amount' => 450000.00,
            'notes' => 'Expense Cabang 2'
        ]);
    }

    public function test_admin_can_only_view_own_branch_expenses()
    {
        // Login as Admin 1
        $response = $this->actingAs($this->admin1)
            ->get(route('admin.expenses.index'));

        $response->assertStatus(200);
        $response->assertSee('Expense Cabang 1');
        $response->assertDontSee('Expense Cabang 2');
    }

    public function test_admin_cannot_view_other_branch_expense_details()
    {
        // Admin 1 tries to edit Expense of Branch 2
        $response = $this->actingAs($this->admin1)
            ->get(route('admin.expenses.edit', $this->expense2->id));

        $response->assertStatus(403);
    }

    public function test_admin_can_create_expense_for_own_branch_automatically()
    {
        $response = $this->actingAs($this->admin1)
            ->post(route('admin.expenses.store'), [
                'expense_date' => '2026-06-26',
                'amount' => 100000.00,
                'notes' => 'New Expense Admin 1',
            ]);

        $response->assertRedirect(route('admin.expenses.index'));
        
        $this->assertDatabaseHas('expenses', [
            'branch_id' => $this->branch1->id,
            'expense_date' => '2026-06-26 00:00:00',
            'amount' => 100000.00,
            'notes' => 'New Expense Admin 1',
        ]);
    }

    public function test_expense_amount_must_be_positive()
    {
        $response = $this->actingAs($this->admin1)
            ->post(route('admin.expenses.store'), [
                'expense_date' => '2026-06-26',
                'amount' => -5000.00, // Negative amount
                'notes' => 'Negative expense test',
            ]);

        $response->assertSessionHasErrors('amount');
        
        $this->assertDatabaseMissing('expenses', [
            'notes' => 'Negative expense test',
        ]);
    }

    public function test_owner_can_view_all_branch_expenses_and_filter()
    {
        // Login as Owner
        $response = $this->actingAs($this->owner)
            ->get(route('owner.expenses.index'));

        $response->assertStatus(200);
        $response->assertSee('Expense Cabang 1');
        $response->assertSee('Expense Cabang 2');

        // Filter by branch 1
        $responseFiltered = $this->actingAs($this->owner)
            ->get(route('owner.expenses.index', ['branch_id' => $this->branch1->id]));

        $responseFiltered->assertStatus(200);
        $responseFiltered->assertSee('Expense Cabang 1');
        $responseFiltered->assertDontSee('Expense Cabang 2');
    }
}
