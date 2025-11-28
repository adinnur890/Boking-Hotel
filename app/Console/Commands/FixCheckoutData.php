<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Checkout;
use App\Models\Reservasi;
use Carbon\Carbon;

class FixCheckoutData extends Command
{
    protected $signature = 'fix:checkout-data';
    protected $description = 'Fix checkout records with zero total_bill';

    public function handle()
    {
        $this->info('🔍 Starting checkout data investigation...');
        
        // Find zero bill checkouts
        $zeroBillCheckouts = DB::table('checkouts')->where('total_bill', 0.00)->get();
        $this->info("Found {$zeroBillCheckouts->count()} checkouts with zero bill");
        
        $fixed = 0;
        $deleted = 0;
        
        foreach ($zeroBillCheckouts as $checkout) {
            $reservation = DB::table('reservasis')->find($checkout->id_reservasi);
            
            if (!$reservation) {
                // Delete orphaned checkout
                DB::table('checkouts')->where('id', $checkout->id)->delete();
                $deleted++;
                $this->warn("Deleted orphaned checkout ID: {$checkout->id}");
                continue;
            }
            
            // Calculate correct bill
            $correctBill = $this->calculateCorrectBill($reservation);
            
            if ($correctBill > 0) {
                DB::table('checkouts')->where('id', $checkout->id)->update(['total_bill' => $correctBill]);
                $fixed++;
                $this->info("Fixed checkout ID: {$checkout->id} - Bill: Rp " . number_format($correctBill));
            } else {
                // Invalid reservation, delete checkout
                DB::table('checkouts')->where('id', $checkout->id)->delete();
                $deleted++;
                $this->warn("Deleted invalid checkout ID: {$checkout->id}");
            }
        }
        
        $this->info("✅ Cleanup completed: {$fixed} fixed, {$deleted} deleted");
        
        // Verify totals
        $this->verifyRevenue();
    }
    
    private function calculateCorrectBill($reservation)
    {
        if (!$reservation || !in_array($reservation->status, ['paid', 'confirmed', 'checked_in'])) {
            return 0;
        }
        
        $checkIn = Carbon::parse($reservation->tgl_checkin);
        $checkOut = Carbon::parse($reservation->tgl_checkout);
        $nights = $checkIn->diffInDays($checkOut);
        
        return $nights > 0 ? $reservation->total_harga : 0;
    }
    
    private function verifyRevenue()
    {
        $totalRevenue = DB::table('checkouts')->sum('total_bill');
        $todayRevenue = DB::table('checkouts')->whereDate('tgl_checkout', Carbon::today())->sum('total_bill');
        
        $this->info("📊 Revenue Summary:");
        $this->info("Total Revenue: Rp " . number_format($totalRevenue));
        $this->info("Today Revenue: Rp " . number_format($todayRevenue));
    }
}