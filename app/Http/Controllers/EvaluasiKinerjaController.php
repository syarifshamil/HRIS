<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Activity;
use App\Models\Perusahaan;
use Illuminate\Http\Request;
use App\Exports\EvaluasiExport;
use App\Models\EvaluasiKinerja;
use Barryvdh\DomPDF\Facade\Pdf;
use Yajra\DataTables\DataTables;
use Maatwebsite\Excel\Facades\Excel;

class EvaluasiKinerjaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $ek = EvaluasiKinerja::with(['user', 'reviewedby']);
        if (auth()->user()->role == 'Karyawan') {
            $ek->where('user_id', auth()->user()->id);
        }

        if ($request->filled('filter_bulan')) {
            $filterBulan = $request->input('filter_bulan');
            $ek->where('bulan', $filterBulan);
        }

        if ($request->ajax()) {
            return DataTables::of($ek->orderBy('bulan', 'desc')->get())
            ->addIndexColumn()
            ->editColumn('bulan', function ($row) {
                return Carbon::createFromFormat('Y-m', $row->bulan)->translatedFormat('F Y');
            })
            ->addColumn('action', function ($row) {
                if(auth()->user()->role === "HRD" || auth()->user()->role === "Manager Divisi"){
                    $btn = '<a href="/evaluasi-kinerja/'.$row->id.'"class="btn btn-danger btn-sm" style="margin-right:5px;"><i class="fe fe-eye"></i></a>';
                    $btn .= '<a href="/evaluasi-kinerja/' . $row->id . '/edit" class="btn btn-warning btn-sm"><i class="fe fe-edit"> Review</i></a>';
                } else {
                    $btn = '<a href="/evaluasi-kinerja/'.$row->id.'"class="btn btn-danger btn-sm" style="margin-right:5px;"><i class="fe fe-eye"></i> Evaluasi</a>';
                }
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
        }
        
        return view('evaluasi-kinerja.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['evaluasi'] = EvaluasiKinerja::findOrFail($id);
        $data['activity'] = Activity::with('evaluasi')->where('evaluasi_kinerja_id', $id)->get();
        return view('evaluasi-kinerja.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['evaluasi'] = EvaluasiKinerja::with('user','reviewedby')->findOrFail($id);
        $data['activity'] = Activity::with('evaluasi')->where('evaluasi_kinerja_id', $id)->orderBy('tanggal','asc')->get();
        $data['reviewedby'] = User::whereIn('role', ['Manager Divisi','HRD'])->get();
        return view('evaluasi-kinerja.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'catatan' => 'required',
            'keterangan' => 'required',
            'nilai' => 'required|integer|min:1|max:100',
        ]);
        $evaluasi = EvaluasiKinerja::findOrFail($id);
        $request['reviewed_by'] = auth()->user()->id;
        $evaluasi->update($request->all());

        return redirect(route('evaluasi-kinerja.index'))->with('message','Berhasil review kinerja.');
    }

    public function export_excel(Request $request){
        $filterBulan = $request->filled('filter_bulan') ? $request->input('filter_bulan') : null;
        $ek = EvaluasiKinerja::with(['user', 'reviewedby']);
        if (auth()->user()->role == 'Karyawan') {
            $ek->where('user_id', auth()->user()->id);
        }

        if ($request->filled('filter_bulan')) {
            $filterBulan = $request->input('filter_bulan');
            $ek->where('bulan', $filterBulan);
        }

        $evaluasi = $ek->orderBy('bulan', 'desc')->get();
    
        $filename = ($filterBulan) ? 'Evaluasi Kinerja ' . Carbon::createFromFormat('Y-m', $filterBulan)->format('F-Y') . '.xlsx' : 'Evaluasi Kinerja all.xlsx';
        return Excel::download(new EvaluasiExport($evaluasi, $filterBulan), $filename);
    }

    public function export_pdf(Request $request){
        $filterBulan = $request->filled('filter_bulan') ? $request->input('filter_bulan') : null;
        $ek = EvaluasiKinerja::with(['user', 'reviewedby']);
        if (auth()->user()->role == 'Karyawan') {
            $ek->where('user_id', auth()->user()->id);
        }

        if ($request->filled('filter_bulan')) {
            $ek->where('bulan', $filterBulan);
        }

        $data['filterBulan'] = $filterBulan;
        $data['evaluasi'] = $ek->orderBy('bulan', 'desc')->get();
        $data['perusahaan'] = Perusahaan::first();

        $pdf = Pdf::loadView('evaluasi-kinerja.pdf', $data)
            ->setPaper('a4', 'potrait');

        if ($filterBulan) {
            $filterBulanFormatted = Carbon::createFromFormat('Y-m', $filterBulan)->format('F Y');
            $filename = 'Evaluasi Kinerja ' . $filterBulanFormatted . '.pdf';
        } else {
            $filename = 'Evaluasi Kinerja all.pdf';
        }
        
            return $pdf->stream($filename);
    }

}
