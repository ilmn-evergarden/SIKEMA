<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Revenue;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinancialReportTest extends TestCase
{
    use RefreshDatabase;

    protected Branch $branch1;
    protected Branch $branch2;
    protected Branch $branch3;
    protected Branch $branch4;
    protected User $owner;
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        // Create branches
        $this->branch1 = Branch::create(['name' => 'Cabang Sehat', 'city' => 'Jakarta', 'address' => 'Sudirman']);
        $this->branch2 = Branch::create(['name' => 'Cabang Stabil', 'city' => 'Surabaya', 'address' => 'Basuki']);
        $this->branch3 = Branch::create(['name' => 'Cabang Waspada', 'city' => 'Bandung', 'address' => 'Dago']);
        $this->branch4 = Branch::create(['name' => 'Cabang Rugi', 'city' => 'Medan', 'address' => 'Gatot Subroto']);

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

        // Seed data for health status categorization:
        // Cabang 1: Revenue = 10.000.000, Expense = 7.000.000 -> GP = 3.000.000 -> Margin = 30% (>20% = Sangat Sehat)
        Revenue::create(['branch_id' => $this->branch1->id, 'revenue_date' => '2026-06-01', 'amount' => 10000000.00]);
        Expense::create(['branch_id' => $this->branch1->id, 'expense_date' => '2026-06-02', 'amount' => 7000000.00]);

        // Cabang 2: Revenue = 10.000.000, Expense = 8.500.000 -> GP = 1.500.000 -> Margin = 15% (10-20% = Stabil)
        Revenue::create(['branch_id' => $this->branch2->id, 'revenue_date' => '2026-06-05', 'amount' => 10000000.00]);
        Expense::create(['branch_id' => $this->branch2->id, 'expense_date' => '2026-06-06', 'amount' => 8500000.00]);

        // Cabang 3: Revenue = 10.000.000, Expense = 9.500.000 -> GP = 500.000 -> Margin = 5% (0-10% = Waspada)
        Revenue::create(['branch_id' => $this->branch3->id, 'revenue_date' => '2026-06-10', 'amount' => 10000000.00]);
        Expense::create(['branch_id' => $this->branch3->id, 'expense_date' => '2026-06-11', 'amount' => 9500000.00]);

        // Cabang 4: Revenue = 5.000.000, Expense = 6.000.000 -> GP = -1.000.000 -> Margin = -20% (<0% = Rugi)
        Revenue::create(['branch_id' => $this->branch4->id, 'revenue_date' => '2026-06-15', 'amount' => 5000000.00]);
        Expense::create(['branch_id' => $this->branch4->id, 'expense_date' => '2026-06-16', 'amount' => 6000000.00]);
    }

    public function test_only_owner_can_access_owner_dashboard_with_summaries()
    {
        // Guest redirect
        $this->get(route('owner.dashboard'))->assertRedirect(route('login'));

        // Admin forbidden
        $this->actingAs($this->admin)->get(route('owner.dashboard'))->assertStatus(403);

        // Owner success
        $response = $this->actingAs($this->owner)->get(route('owner.dashboard'));
        $response->assertStatus(200);

        // Assert summaries:
        // Total Rev = 35M, Total Exp = 31M -> GP = 4M -> Margin = 11.43%
        $response->assertSee('Rp 35.000.000,00');
        $response->assertSee('Rp 31.000.000,00');
        $response->assertSee('Rp 4.000.000,00');
        $response->assertSee('11,43%');

        // Best branch: Cabang Sehat (GP = 3.000.000)
        // Worst branch: Cabang Rugi (GP = -1.000.000)
        $response->assertSee('Cabang Sehat');
        $response->assertSee('Cabang Rugi');
    }

    public function test_only_owner_can_access_financial_report_page()
    {
        $this->get(route('owner.reports.index'))->assertRedirect(route('login'));
        $this->actingAs($this->admin)->get(route('owner.reports.index'))->assertStatus(403);

        $response = $this->actingAs($this->owner)->get(route('owner.reports.index'));
        $response->assertStatus(200);

        // Check health badges are displayed correctly
        $response->assertSee('Sangat Sehat');
        $response->assertSee('Stabil');
        $response->assertSee('Waspada');
        $response->assertSee('Rugi');
    }

    public function test_financial_report_branch_filter()
    {
        // Filter by Cabang Sehat only
        $response = $this->actingAs($this->owner)
            ->get(route('owner.reports.index', ['branch_id' => $this->branch1->id]));

        $response->assertStatus(200);
        
        // Assert that reportData view variable only contains Cabang Sehat
        $response->assertViewHas('reportData', function($data) {
            return $data->count() === 1 && $data->first()['branch_name'] === 'Cabang Sehat';
        });

        // Total filtered calculations for Cabang Sehat only (Rev: 10M, Exp: 7M, GP: 3M, Margin: 30%)
        $response->assertSee('Rp 10.000.000,00');
        $response->assertSee('Rp 7.000.000,00');
        $response->assertSee('Rp 3.000.000,00');
        $response->assertSee('30,00%');
    }

    public function test_financial_report_date_range_filter()
    {
        // Date range 2026-06-01 to 2026-06-08 (Only Branch 1 and Branch 2 activities fall inside this range)
        $response = $this->actingAs($this->owner)
            ->get(route('owner.reports.index', [
                'start_date' => '2026-06-01',
                'end_date' => '2026-06-08'
            ]));

        $response->assertStatus(200);

        // Check that GP of Branch 3 and 4 are computed as 0 within this date range (since they have no transactions in range)
        $response->assertViewHas('reportData', function($data) {
            $waspadaRow = $data->where('branch_name', 'Cabang Waspada')->first();
            $rugiRow = $data->where('branch_name', 'Cabang Rugi')->first();
            return $waspadaRow['gross_profit'] == 0.00 && $rugiRow['gross_profit'] == 0.00;
        });
    }

    public function test_owner_can_export_csv_report()
    {
        $response = $this->actingAs($this->owner)
            ->get(route('owner.reports.export'));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        
        $content = $response->streamedContent();
        
        // Assert CSV headers and contents are present
        $this->assertStringContainsString('Nama Cabang', $content);
        $this->assertStringContainsString('Total Pendapatan (Rp)', $content);
        $this->assertStringContainsString('Gross Profit (Rp)', $content);
        $this->assertStringContainsString('Cabang Sehat', $content);
        $this->assertStringContainsString('Sangat Sehat', $content);
        $this->assertStringContainsString('Stabil', $content);
        $this->assertStringContainsString('Waspada', $content);
        $this->assertStringContainsString('Rugi', $content);
    }
}
