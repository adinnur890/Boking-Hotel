<?php
namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\TipeKamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    public function index()
    {
        $kamars = Kamar::with('tipeKamar')->orderBy('no_kamar')->paginate(10);
        $tipeKamars = TipeKamar::all();
        return view('rooms.index', compact('kamars', 'tipeKamars'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_kamar' => 'required|unique:kamars,no_kamar',
            'tipe_kamar_id' => 'required|exists:tipe_kamars,id',
            'status' => 'required|in:tersedia,dipesan,terisi,cleaning,maintenance',
            'harga' => 'required|numeric|min:0',
            'fasilitas' => 'nullable|string',
            'deskripsi' => 'nullable|string',
        ]);
        $kamar = Kamar::create($validated);
        return response()->json(['success' => true, 'kamar' => $kamar]);
    }

    public function update(Request $request, Kamar $kamar)
    {
        $validated = $request->validate([
            'no_kamar' => 'required|unique:kamars,no_kamar,' . $kamar->id,
            'tipe_kamar_id' => 'required|exists:tipe_kamars,id',
            'status' => 'required|in:tersedia,dipesan,terisi,cleaning,maintenance',
            'harga' => 'required|numeric|min:0',
            'fasilitas' => 'nullable|string',
            'deskripsi' => 'nullable|string',
        ]);
        $kamar->update($validated);
        return response()->json(['success' => true, 'kamar' => $kamar]);
    }
xxxxxx`
    public function updateStatus(Request $request, Kamar $kamar)
    {
        $request->validate([
            'status' => 'required|in:tersedia,terisi,cleaning,maintenance',
        ]);
        $oldStatus = $kamar->status;
        $kamar->status = $request->status;
        $kamar->save();
        // Optional: log status history
        // \DB::table('kamar_status_histories')->insert([
        //     'kamar_id' => $kamar->id,
        //     'old_status' => $oldStatus,
        //     'new_status' => $request->status,
        //     'changed_at' => now(),
        //     'user_id' => auth()->id(),
        // ]);
        return response()->json(['success' => true, 'status' => $kamar->status]);
    }

    public function destroy(Kamar $kamar)
    {
        $kamar->delete();
        return response()->json(['success' => true]);
    }
}
