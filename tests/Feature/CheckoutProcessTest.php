<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Reservasi;
use App\Models\Kamar;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CheckoutProcessTest extends TestCase
{
    public function test_checkout_creates_record()
    {
        // Get a paid reservation
        $reservasi = Reservasi::where('status', 'paid')->first();
        
        if (!$reservasi) {
            $this->markTestSkipped('No paid reservation found');
        }
        
        // Get resepsionis user
        $user = User::where('role', 'resepsionis')->first();
        
        if (!$user) {
            $this->markTestSkipped('No resepsionis user found');
        }
        
        // Count checkouts before
        $checkoutsBefore = DB::table('checkouts')->count();
        
        // Act as resepsionis and submit checkout
        $response = $this->actingAs($user)
            ->post(route('resepsionis.reservasi.checkout.process', $reservasi->id));
        
        // Count checkouts after
        $checkoutsAfter = DB::table('checkouts')->count();
        
        // Assert
        $this->assertEquals($checkoutsBefore + 1, $checkoutsAfter, 'Checkout record was not created');
        $response->assertRedirect(route('resepsionis.dashboard'));
        $response->assertSessionHas('success', 'Check-out berhasil');
    }
}
