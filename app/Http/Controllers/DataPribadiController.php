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
        $data['user'] = auth()->user();
        return view('profile.data-pribadi', $data);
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
        $scanFolder = 'documents/' . $email;

        if (!Storage::disk('public')->exists($scanFolder)) {
            Storage::disk('public')->makeDirectory($scanFolder);
        }

        $scanDokumen = [
            'scan_ktp', 'scan_ijazah', 'scan_pas_foto', 'scan_cv', 'scan_kk',
            'scan_sertifikat', 'scan_portofolio', 'scan_kontrak_kerja', 'lainnya'
        ];

        foreach ($scanDokumen as $dokumen) {
            if ($request->hasFile($dokumen)) {
                if ($dataPribadi->$dokumen && Storage::exists($dataPribadi->$dokumen)) {
                    Storage::delete($dataPribadi->$dokumen);
                }
                $data[$dokumen] = $request->file($dokumen)->store($scanFolder, 'public');
            }
        }

        $dataPribadi->update($data);

        return redirect(route('data-pribadi.index'))->with('message', 'Data pribadi berhasil disimpan');
    }
}
