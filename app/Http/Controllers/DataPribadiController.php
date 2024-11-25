<?php

namespace App\Http\Controllers;

use App\Models\DataPribadi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DataPribadiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();
        $dataPribadi = $user->dataPribadi;
        
        return view('profile.data-pribadi', compact('user', 'dataPribadi'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'telepon' => 'required',
            'nik' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'gender' => 'required',
            'alamat' => 'required',
        ]);

        $dataPribadi = DataPribadi::where('user_id', $id)->firstOrFail();

        $data = $request->only([
            'telepon', 'nik', 'tempat_lahir', 'tanggal_lahir', 'gender', 'alamat'
        ]);

        $email = auth()->user()->email;
        $scanFolder = 'dataPribadi/' . $email;

        if (!Storage::disk('public')->exists($scanFolder)) {
            Storage::disk('public')->makeDirectory($scanFolder);
        }

        $scanDokumen = [
            'scan_ktp', 'scan_ijazah', 'scan_pas_foto', 'scan_cv', 'scan_kk',
            'scan_sertifikat', 'scan_portofolio', 'lainnya'
        ];

        foreach ($scanDokumen as $dokumen) {
            if ($request->hasFile($dokumen)) {
                if ($dataPribadi->$dokumen && Storage::disk('public')->exists($dataPribadi->$dokumen)) {
                    Storage::disk('public')->delete($dataPribadi->$dokumen);
                }
                $data[$dokumen] = $request->file($dokumen)->store($scanFolder, 'public');
            }
        }

        $dataPribadi->update($data);

        return redirect(route('data-pribadi.index'))->with('message', 'Data pribadi berhasil disimpan');
    }
}
