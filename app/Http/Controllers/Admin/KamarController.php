<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\TipeKamar;
use Illuminate\Http\Request;

class KamarController extends Controller
{
    public function index(Request $request)
    {
        $query = Kamar::with('tipeKamar');

        if ($request->search) {
            $query->where('no_kamar', 'like', '%'.$request->search.'%');
        }

        if ($request->tipe_kamar_id) {
            $query->where('tipe_kamar_id', $request->tipe_kamar_id);
        }

        $kamars = $query->orderBy('no_kamar')->paginate(10);
        $tipeKamars = TipeKamar::all();

        return view('admin.rooms.index', compact('kamars', 'tipeKamars'));
    }

    public function create()
    {
        $tipeKamars = TipeKamar::all();
        return view('admin.rooms.create', compact('tipeKamars'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_kamar' => 'required|unique:kamars',
            'tipe_kamar_id' => 'required',
            'harga' => 'required|numeric'
        ]);

        $data = $request->all();
        $data['id_hotel'] = 1;
        $data['status'] = 'tersedia';

        // Auto generate nama_kamar
        $tipe = TipeKamar::find($request->tipe_kamar_id);
        $data['nama_kamar'] = $tipe ? ($tipe->nama_tipe . ' ' . $request->no_kamar) : $request->no_kamar;

        // Auto generate lantai dari no_kamar (angka pertama)
        $data['lantai'] = substr($request->no_kamar, 0, 1);

        // Set default values
        $data['kapasitas'] = 2;
        $data['ukuran'] = 30;
        $data['view'] = 'City View';
        $data['smoking'] = 0;

        Kamar::create($data);
        return redirect('/admin/rooms')->with('success', 'Kamar berhasil ditambahkan');
    }

    public function edit($id)
    {
        $kamar = Kamar::findOrFail($id);
        $tipeKamars = TipeKamar::all();
        return view('admin.rooms.edit', compact('kamar', 'tipeKamars'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'no_kamar' => 'required|unique:kamars,no_kamar,'.$id,
            'tipe_kamar_id' => 'required',
            'status' => 'required',
            'harga' => 'required|numeric'
        ]);

        $kamar = Kamar::findOrFail($id);
        $data = $request->all();
        $data['id_hotel'] = 1; // Set hotel ID default
        $kamar->update($data);

        return redirect('/admin/rooms')->with('success', 'Kamar berhasil diupdate');
    }

    public function destroy($id)
    {
        $kamar = Kamar::findOrFail($id);
        $kamar->delete();

        return redirect('/admin/rooms')->with('success', 'Kamar berhasil dihapus');
    }

    public function updateStatus(Request $request, $id)
    {
        $kamar = Kamar::findOrFail($id);
        $kamar->update(['status' => $request->status]);

        return response()->json(['success' => true]);
    }
}
