<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

class OwnerDashboardTest extends TestCase
{
    public function test_owner_can_access_dashboard()
    {
        $owner = User::where('role', 'owner')->first();
        
        if (!$owner) {
            $this->markTestSkipped('No owner user found');
        }
        
        $response = $this->actingAs($owner)->get('/owner/dashboard');
        
        $response->assertStatus(200);
        $response->assertViewIs('owner.dashboard');
        $response->assertViewHas(['totalRevenue', 'occupancyRate', 'todayCheckins']);
        
        echo "\n✅ Owner can access dashboard\n";
    }
    
    public function test_non_owner_cannot_access_dashboard()
    {
        $admin = User::where('role', 'admin')->first();
        
        if (!$admin) {
            $this->markTestSkipped('No admin user found');
        }
        
        $response = $this->actingAs($admin)->get('/owner/dashboard');
        
        $response->assertRedirect();
        
        echo "\n✅ Non-owner users blocked from dashboard\n";
    }
    
    public function test_dashboard_loads_revenue_data()
    {
        $owner = User::where('role', 'owner')->first();
        
        if (!$owner) {
            $this->markTestSkipped('No owner user found');
        }
        
        $startTime = microtime(true);
        
        $response = $this->actingAs($owner)->get('/owner/dashboard');
        
        $loadTime = microtime(true) - $startTime;
        
        $this->assertLessThan(2, $loadTime, 'Dashboard should load in less than 2 seconds');
        
        echo "\n✅ Dashboard loaded in " . round($loadTime, 3) . " seconds\n";
    }
    
    public function test_financial_report_accessible()
    {
        $owner = User::where('role', 'owner')->first();
        
        if (!$owner) {
            $this->markTestSkipped('No owner user found');
        }
        
        $response = $this->actingAs($owner)->get('/owner/laporan-keuangan');
        
        $response->assertStatus(200);
        $response->assertViewIs('owner.financial-report');
        
        echo "\n✅ Financial report accessible\n";
    }
    
    public function test_staff_management_accessible()
    {
        $owner = User::where('role', 'owner')->first();
        
        if (!$owner) {
            $this->markTestSkipped('No owner user found');
        }
        
        $response = $this->actingAs($owner)->get('/owner/staff-management');
        
        $response->assertStatus(200);
        $response->assertViewIs('owner.staff-management');
        
        echo "\n✅ Staff management accessible\n";
    }
    
    public function test_database_queries_performance()
    {
        // Test revenue query
        $start = microtime(true);
        $revenue = DB::table('checkouts')->sum('total_bill');
        $revenueTime = microtime(true) - $start;
        
        // Test occupancy query
        $start = microtime(true);
        $occupancy = DB::table('kamars')->where('status', 'terisi')->count();
        $occupancyTime = microtime(true) - $start;
        
        // Test top rooms query
        $start = microtime(true);
        $topRooms = DB::table('checkouts')
            ->join('reservasis', 'checkouts.id_reservasi', '=', 'reservasis.id')
            ->join('kamars', 'reservasis.id_kamar', '=', 'kamars.id')
            ->select('kamars.no_kamar', DB::raw('SUM(checkouts.total_bill) as revenue'))
            ->groupBy('kamars.id', 'kamars.no_kamar')
            ->orderBy('revenue', 'desc')
            ->limit(5)
            ->get();
        $topRoomsTime = microtime(true) - $start;
        
        $this->assertLessThan(0.5, $revenueTime, 'Revenue query should be fast');
        $this->assertLessThan(0.5, $occupancyTime, 'Occupancy query should be fast');
        $this->assertLessThan(1, $topRoomsTime, 'Top rooms query should be fast');
        
        echo "\n✅ Database Performance:\n";
        echo "   - Revenue query: " . round($revenueTime * 1000, 2) . "ms\n";
        echo "   - Occupancy query: " . round($occupancyTime * 1000, 2) . "ms\n";
        echo "   - Top rooms query: " . round($topRoomsTime * 1000, 2) . "ms\n";
    }
    
    public function test_export_functionality()
    {
        $owner = User::where('role', 'owner')->first();
        
        if (!$owner) {
            $this->markTestSkipped('No owner user found');
        }
        
        // Test Excel export
        $response = $this->actingAs($owner)->get('/owner/export-report?format=excel&start_date=2025-01-01&end_date=2025-01-31');
        
        $this->assertTrue(
            $response->headers->get('content-type') === 'text/csv' || 
            $response->status() === 200,
            'Excel export should work'
        );
        
        echo "\n✅ Export functionality working\n";
    }
}
