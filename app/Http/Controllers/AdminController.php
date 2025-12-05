<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        
        $rooms = Kamar::all();
        return view('admin.kamar.index', compact('rooms'));
    }

    public function create()
    {
        return view('admin.kamar.create');
    }

    public function store(Request $request)
    {
        
        $request->validate([
            'tipe_kamar' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        
    
    $fileName = null;
    if ($request->hasFile('foto')) {
        $fileName = time() . '_' . $request->file('foto')->getClientOriginalName();
        $filePath = $request->file('foto')->move(public_path('uploads'), $fileName);


        if (!$filePath) {
            return back()->with('error', 'File tidak berhasil diupload.');
        }
    }


    DB::table('kamars')->insert([
        'tipe_kamar' => $request->tipe_kamar,
        'deskripsi' => $request->deskripsi,
        'harga' => $request->harga,
        'foto' => $fileName, 
        // 'created_at' => now(),
        // 'updated_at' => now(),
    ]);

    return redirect()->route('admin.kamar.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit($id)
    {

        $room = Kamar::findOrFail($id);
        return view('admin.kamar.edit', compact('room'));
    }

    public function update(Request $request, $id)
    {

        $room = Kamar::findOrFail($id);


        $request->validate([
            'tipe_kamar' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $room->tipe_kamar = $request->tipe_kamar;
        $room->deskripsi = $request->deskripsi;
        $room->harga = $request->harga;


        if ($request->hasFile('foto')) {
            if ($room->foto && Storage::exists('public/uploads/' . $room->foto)) {
                Storage::delete('public/uploads/' . $room->foto);
            }

            $filePath = $request->foto->store('public/uploads');
            $room->foto = basename($filePath); 
        }

        $room->save();
        return redirect()->route('admin.kamar.index')->with('success', 'Kamar berhasil diperbarui');
    }

    public function destroy($id)
    {
        $room = Kamar::findOrFail($id);
        if($room->foto && Storage::exists('public/uploads/' . $room->foto)) {
            Storage::delete('public/uploads/' . $room->foto);
        }
        $room->delete();
        return redirect()->route('admin.kamar.index')->with('success', 'Kamar berhasil dihapus');
    }
}
