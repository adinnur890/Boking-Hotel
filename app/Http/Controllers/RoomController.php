<?php
namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\TipeKamar;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $kamars = Kamar::orderBy('no_kamar')->paginate(10);
        $tipeKamars = TipeKamar::all();
        return view('rooms.index', compact('kamars', 'tipeKamars'));
    }
}
