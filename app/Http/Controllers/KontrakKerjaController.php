<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Lamaran;
use App\Models\KontrakKerja;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Storage;

class KontrakKerjaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $kk = KontrakKerja::with('user');
        if ($request->ajax()) {
            return DataTables::of($kk->get())
                ->addColumn('action', function ($row) {
                    $btn = '<a class="btn btn-danger btn-sm" href="/kontrak-kerja/' . $row->id . '" style="margin-right:5px;"><i class="bi bi-eye"></i></a>';
                    $btn .= '<a href="/kontrak-kerja/' . $row->id . '/edit" class="btn btn-danger btn-sm" style="margin-right:5px;"><i class="bi bi-pencil"></i></a>';
                    $btn .= '<button type="button" onclick="alert_delete(\'' . $row->id . '\')" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->addIndexColumn()
                ->make(true);
        }
        
        return view('kontrak-kerja.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['lamaran'] = Lamaran::where('status','Approved')->with('job','user')->get();
        return view('kontrak-kerja.create', $data);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'user_id' => 'required|exists:users,id',
            'posisi' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'departemen' => 'required|string|max:255',
            'tanggal_mulai_kerja' => 'required|date',
            'tanggal_selesai_kerja' => 'required|date|after:tanggal_mulai_kerja',
            'gaji' => 'required|numeric|min:0',
            'tunjangan' => 'required|numeric|min:0',
            'file_kontrak_kerja' => 'nullable|file|mimes:pdf|max:2048',
            'status' => 'required',
        ]);

        $user = User::findOrFail($validatedData['user_id']);
        if ($request->hasFile('file_kontrak_kerja')) {
            $file = $request->file('file_kontrak_kerja');
            $directory = 'kontrak-kerja';
            $fileName = 'kontrak_kerja_' . $user->email . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs($directory, $fileName, 'public');

            $validatedData['file_kontrak_kerja'] = $filePath;
        } else {
            $validatedData['file_kontrak_kerja'] = null;
        }

        KontrakKerja::create($validatedData);

        return redirect()->route('kontrak-kerja.index')->with('message', 'Kontrak kerja berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['kk'] = KontrakKerja::findOrFail($id);
        return view('kontrak-kerja.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['kk'] = KontrakKerja::findOrFail($id);
        $data['lamaran'] = Lamaran::where('status','Approved')->with('job','user')->get();
        return view('kontrak-kerja.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'user_id' => 'required|exists:users,id',
            'posisi' => 'required',
            'jabatan' => 'required',
            'departemen' => 'required',
            'tanggal_mulai_kerja' => 'required|date',
            'tanggal_selesai_kerja' => 'required|date|after:tanggal_mulai_kerja',
            'gaji' => 'required|numeric|min:0',
            'tunjangan' => 'required|numeric|min:0',
            'file_kontrak_kerja' => 'nullable|file|mimes:pdf|max:2048',
            'status' => 'required',
        ]);

        $kontrakKerja = KontrakKerja::findOrFail($id);
        if ($request->hasFile('file_kontrak_kerja')) {
            if ($kontrakKerja->file_kontrak_kerja) {
                Storage::delete('public/' . $kontrakKerja->file_kontrak_kerja);
            }
            $file = $request->file('file_kontrak_kerja');
            $directory = 'kontrak-kerja';
            $fileName = 'kontrak_kerja_' . $kontrakKerja->user->email . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs($directory, $fileName, 'public');

            $validatedData['file_kontrak_kerja'] = $filePath;
        }

        $kontrakKerja->update($validatedData);

        return redirect()->route('kontrak-kerja.index')->with('message', 'Kontrak kerja berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kk = KontrakKerja::findOrFail($id);
        return $kk->delete();
    }
}
