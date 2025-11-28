<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Kamar;
use App\Models\User;

class SettingController extends Controller
{
    public function hotelProfile()
    {
        $profile = [
            'name' => setting('hotel_name', 'Hotel Demo'),
            'logo' => setting('hotel_logo', null),
            'contact' => setting('hotel_contact', ''),
            'address' => setting('hotel_address', ''),
        ];
        return view('settings.hotel', compact('profile'));
    }
    public function updateHotelProfile(Request $request)
    {
        setting(['hotel_name' => $request->name, 'hotel_contact' => $request->contact, 'hotel_address' => $request->address]);
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('public/hotel');
            setting(['hotel_logo' => $path]);
        }
        return back()->with('success', 'Profile updated!');
    }
    public function users()
    {
        $users = User::all();
        return view('settings.users', compact('users'));
    }
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role ?? 'staff',
        ]);
        return back()->with('success', 'User added!');
    }
    public function kamarRates()
    {
        $kamars = Kamar::all();
        return view('settings.rates', compact('kamars'));
    }
    public function updateKamarRates(Request $request)
    {
        foreach ($request->rates as $id => $rate) {
            Kamar::where('id', $id)->update(['harga' => $rate]);
        }
        return back()->with('success', 'Room rates updated!');
    }
}
