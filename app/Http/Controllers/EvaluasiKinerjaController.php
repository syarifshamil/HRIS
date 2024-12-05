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
        $evaluasi = EvaluasiKinerja::with(['activity.user']);
        if ($request->ajax()) {
            return DataTables::of($evaluasi->get())
                ->addColumn('action', function ($row) {
                    $btn = '<a href="/evaluasi-kinerja/' . $row->id . '/edit" class="btn btn-danger btn-sm" style="margin-right:5px;"><i class="bi bi-pencil"></i> Review</a>';
                    $btn .= '<a class="btn btn-danger btn-sm" href="/evaluasi-kinerja/' . $row->id . '"><i class="bi bi-eye"></i></a>';
                    // $btn .= '<button type="button" onclick="alert_delete(\'' . $row->id . '\')" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->addIndexColumn()
                ->make(true);
        }
        
        return view('evaluasi-kinerja.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['evaluasi'] = EvaluasiKinerja::findOrFail($id);
        return view('evaluasi-kinerja.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['evaluasi'] = EvaluasiKinerja::with('activity.user','reviewedby')->findOrFail($id);
        $data['reviewedby'] = User::whereIn('role', ['Manager Divisi','HRD'])->get();
        return view('evaluasi-kinerja.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'review' => 'required',
            'keterangan' => 'required',
            'nilai_activity' => 'required|integer|min:1|max:100',
            'reviewed_by' => 'required|exists:users,id',
        ]);
        $evaluasi = EvaluasiKinerja::findOrFail($id);
        $evaluasi->update($request->all());

        return redirect(route('evaluasi-kinerja.index'))->with('message','Berhasil review kinerja.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
