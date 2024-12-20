<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Perusahaan;
use App\Models\KontrakKerja;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Yajra\DataTables\DataTables;
use App\Exports\KontrakKerjaExport;
use Maatwebsite\Excel\Facades\Excel;

class KontrakKerjaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $kontrak = KontrakKerja::with('pihakpertama','pihakkedua');
        if (auth()->user()->role !== 'HRD') {
            $kontrak->where('pihak_kedua', auth()->user()->id);
        }
    
        if ($request->filled('start_date') || $request->filled('end_date')) {
            $startDate = $request->filled('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : null;
            $endDate = $request->filled('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : null;
        
            if ($startDate && $endDate) {
                $kontrak->whereBetween('created_at', [$startDate, $endDate]);
            } elseif ($startDate) {
                $kontrak->where('created_at', '>=', $startDate);
            } elseif ($endDate) {
                $kontrak->where('created_at', '<=', $endDate);
            }
        }

        if ($request->ajax()) {
            return DataTables::of($kontrak->orderBy('created_at', 'desc')->get())
                ->addColumn('action', function ($row) {
                    if(auth()->user()->role === "HRD"){
                        $btn = '<a class="btn btn-danger btn-sm" href="/kontrak-kerja/' . $row->id . '" style="margin-right:5px;"><i class="fe fe-eye"></i></a>';
                        $btn .= '<a href="/kontrak-kerja/' . $row->id . '/edit" class="btn btn-danger btn-sm" style="margin-right:5px;"><i class="fe fe-edit"></i></a>';
                        $btn .= '<button type="button" onclick="alert_delete(\'' . $row->id . '\')" class="btn btn-danger btn-sm"><i class="fe fe-trash-2"></i></button>';
                    } else {
                        $btn = '<a class="btn btn-danger btn-sm" href="/kontrak-kerja/' . $row->id . '"><i class="fe fe-eye"></i> Detail</a>';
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

    public function export_excel(Request $request){
        $startDate = $request->filled('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : null;
        $endDate = $request->filled('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : null;
        $k = KontrakKerja::with('pihakpertama','pihakkedua');
        if ($startDate && $endDate) {
            $k->whereBetween('created_at', [$startDate, $endDate]);
        } elseif ($startDate) {
            $k->where('created_at', '>=', $startDate);
        } elseif ($endDate) {
            $k->where('created_at', '<=', $endDate);
        }
        $kk = $k->orderBy('created_at', 'desc')->get();
    
        $filename = ($startDate || $endDate) ? 'Kontrak Kerja ' . ($startDate ? $startDate->format('d-F-Y') : 'NA') . ' - ' . ($endDate ? $endDate->format('d-F-Y') : 'NA') . '.xlsx' : 'Kontrak Kerja all.xlsx';
        return Excel::download(new KontrakKerjaExport($kk, $startDate, $endDate), $filename);
    }

    public function export_pdf(Request $request){
        $startDate = $request->filled('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : null;
        $endDate = $request->filled('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : null;
        $k = KontrakKerja::with('pihakpertama','pihakkedua');
        if ($startDate && $endDate) {
            $k->whereBetween('created_at', [$startDate, $endDate]);
        } elseif ($startDate) {
            $k->where('created_at', '>=', $startDate);
        } elseif ($endDate) {
            $k->where('created_at', '<=', $endDate);
        }

        $data['startDate'] = $startDate = $request->filled('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : null;
        $data['endDate'] = $endDate = $request->filled('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : null;
        $data['kk'] = $k->orderBy('created_at', 'desc')->get();
        $data['perusahaan'] = Perusahaan::first();

        $pdf = Pdf::loadView('kontrak-kerja.pdf', $data)
            ->setPaper('a4', 'potrait');

        $filename = ($startDate || $endDate) ? 'Kontrak Kerja ' . ($startDate ? $startDate->format('d-F-Y') : 'NA') . ' - ' . ($endDate ? $endDate->format('d-F-Y') : 'NA') . '.pdf' : 'Kontrak Kerja all.pdf';
        return $pdf->stream($filename);
    }
}
