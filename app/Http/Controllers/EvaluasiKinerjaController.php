<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Activity;
use Illuminate\Http\Request;
use App\Models\EvaluasiKinerja;
use Yajra\DataTables\DataTables;

class EvaluasiKinerjaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $ek = EvaluasiKinerja::with(['user', 'reviewedby'])->orderBy('bulan', 'desc');
        if (auth()->user()->role == 'Karyawan') {
            $ek->where('user_id', auth()->user()->id);
        }
        $evaluasi = $ek->get();

        if ($request->ajax()) {
            return DataTables::of($evaluasi)
            ->addIndexColumn()
            ->editColumn('bulan', function ($row) {
                return \Carbon\Carbon::createFromFormat('Y-m', $row['bulan'])->format('F Y');
            })
            ->addColumn('action', function ($row) {
                if(auth()->user()->role === "HRD" || auth()->user()->role === "Manager Divisi"){
                    $btn = '<a href="/evaluasi-kinerja/'.$row->id.'"class="btn btn-danger btn-sm" style="margin-right:5px;"><i class="bi bi-eye"></i></a>';
                    $btn .= '<a href="/evaluasi-kinerja/' . $row->id . '/edit" class="btn btn-warning btn-sm"><i class="bi bi-pencil"> Review</i></a>';
                } else {
                    $btn = '<a href="/evaluasi-kinerja/'.$row->id.'"class="btn btn-danger btn-sm" style="margin-right:5px;"><i class="bi bi-eye"></i> Evaluasi</a>';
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

}
