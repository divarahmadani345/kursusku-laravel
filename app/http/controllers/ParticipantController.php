<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Participant;
use Illuminate\Support\Facades\Storage;

class ParticipantController extends Controller
{
    // 1. Tampilkan Tabel Data Peserta
    public function index()
    {
        $participants = Participant::latest()->get();
        return view('participants.index', compact('participants'));
    }

    // 2. Tampilkan Form Tambah
    public function create()
    {
        return view('participants.create');
    }

    // 3. Simpan Data Baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:participants,email',
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            // Simpan foto ke folder storage/app/public/participants
            $data['photo'] = $request->file('photo')->store('participants', 'public');
        }

        Participant::create($data);

        return redirect()->route('participants.index')->with('success', 'Peserta berhasil ditambahkan.');
    }

    // 4. Tampilkan Detail Peserta (FITUR BARU UNTUK TOMBOL DETAIL)
    public function show(Participant $participant)
    {
        return view('participants.show', compact('participant'));
    }

    // 5. Tampilkan Form Edit
    public function edit(Participant $participant)
    {
        return view('participants.edit', compact('participant'));
    }

    // 6. Simpan Perubahan Data (Update)
    public function update(Request $request, Participant $participant)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:participants,email,' . $participant->id,
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            // Hapus foto lama dari storage jika ada
            if ($participant->photo && Storage::disk('public')->exists($participant->photo)) {
                Storage::disk('public')->delete($participant->photo);
            }
            // Simpan foto baru
            $data['photo'] = $request->file('photo')->store('participants', 'public');
        }

        $participant->update($data);

        return redirect()->route('participants.index')->with('success', 'Data peserta berhasil diperbarui.');
    }

    // 7. Hapus Data (Hanya bisa diakses Admin karena proteksi Route)
    public function destroy(Participant $participant)
    {
        // Hapus file foto dari storage sebelum menghapus data di database
        if ($participant->photo && Storage::disk('public')->exists($participant->photo)) {
            Storage::disk('public')->delete($participant->photo);
        }
        
        $participant->delete();

        return redirect()->route('participants.index')->with('success', 'Peserta berhasil dihapus.');
    }
}