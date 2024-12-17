<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\KontrakKerja;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Barryvdh\DomPDF\Facade\Pdf;

class KontrakKerjaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $kk = KontrakKerja::with('pihakpertama','pihakkedua')->orderBy('created_at', 'desc');
        if (auth()->user()->role !== 'HRD') {
            $kk->where('pihak_kedua', auth()->user()->id);
        }
        $kontrak = $kk->get();

        if ($request->ajax()) {
            return DataTables::of($kontrak)
                ->addColumn('action', function ($row) {
                    if(auth()->user()->role === "HRD"){
                        $btn = '<a class="btn btn-danger btn-sm" href="/kontrak-kerja/' . $row->id . '" style="margin-right:5px;"><i class="bi bi-eye"></i></a>';
                        $btn .= '<a href="/kontrak-kerja/' . $row->id . '/edit" class="btn btn-danger btn-sm" style="margin-right:5px;"><i class="bi bi-pencil"></i></a>';
                        $btn .= '<button type="button" onclick="alert_delete(\'' . $row->id . '\')" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>';
                    } else {
                        $btn = '<a class="btn btn-danger btn-sm" href="/kontrak-kerja/' . $row->id . '"><i class="bi bi-eye"></i> Detail</a>';
                    }
                    return $btn;
                })
                ->addColumn('posisi', function ($row){
                    if ($row->level && $row->posisi) {
                        return $row->level . ' - ' . $row->posisi;
                    }
                    return 'N/A';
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
        $data['kandidat'] = User::where('role','Karyawan')->whereIn('keterangan',['Training','Approved'])->get();
        return view('kontrak-kerja.create', $data);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pihak_pertama' => 'required|exists:users,id',
            'pihak_kedua' => 'required|exists:users,id',
            'level' => 'required',
            'posisi' => 'required',
            'jenis' => 'required',
            'departemen' => 'required',
            'tanggal_mulai_kerja' => 'required|date',
            'tanggal_selesai_kerja' => 'required|date|after:tanggal_mulai_kerja',
            'gaji' => 'required|numeric|min:0',
            'status' => 'required',
        ]);

        $kk = KontrakKerja::create($request->all());
        $user = User::findOrFail($kk->pihak_kedua);
        $user->update([
            'keterangan' => 'Kontrak',
        ]);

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
        $data['kandidat'] = User::where('role','Karyawan')->whereIn('keterangan',['Training','Approved'])->get();
        return view('kontrak-kerja.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'pihak_pertama' => 'required|exists:users,id',
            'pihak_kedua' => 'required|exists:users,id',
            'level' => 'required',
            'posisi' => 'required',
            'jenis' => 'required',
            'departemen' => 'required',
            'tanggal_mulai_kerja' => 'required|date',
            'tanggal_selesai_kerja' => 'required|date|after:tanggal_mulai_kerja',
            'gaji' => 'required|numeric|min:0',
            'status' => 'required',
        ]);

        $kontrakKerja = KontrakKerja::findOrFail($id);
        $kontrakKerja->update($request->all());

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

    public function file_kontrak($id){
        $data['kk'] = KontrakKerja::findOrFail($id);
        $data['perusahaan'] = Perusahaan::first();
        $pdf = Pdf::loadView('kontrak-kerja.file-kontrak', $data)
            ->setPaper('a4', 'potrait');

        return $pdf->stream('Kontrak_Kerja ' . $data['kk']->pihakkedua->name . ' - ' . $data['kk']->level . '_' . $data['kk']->posisi . '_' . $data['kk']->jenis . '.pdf');
    }
}
