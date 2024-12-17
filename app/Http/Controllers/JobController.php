<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Exports\JobExport;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Maatwebsite\Excel\Facades\Excel;

class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if(auth()->user()->role === "Pelamar" || auth()->user()->role === "Karyawan"){
            $job = Job::where('status', 1)->get();
        } else {
            $job = Job::all();
        }

        if ($request->ajax()) {
            return DataTables::of($job)
                ->addColumn('action', function ($row) {
                    if(auth()->user()->role === "HRD" || auth()->user()->role === "Manager Divisi"){
                        $btn = '<a class="btn btn-danger btn-sm" href="/job/' . $row->id . '" style="margin-right:5px;"><i class="bi bi-eye"></i></a>';
                        $btn .= '<a href="/job/' . $row->id . '/edit" class="btn btn-danger btn-sm" style="margin-right:5px;"><i class="bi bi-pencil"></i></a>';
                        $btn .= '<button type="button" onclick="alert_delete(\'' . $row->id . '\')" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>';
                    } else {
                        $btn = '<a class="btn btn-danger btn-sm" href="/job/' . $row->id . '" style="margin-right:5px;"><i class="bi bi-eye"></i> Show Job</a>';
                    }
                    return $btn;
                })
                ->rawColumns(['action'])
                ->addIndexColumn()
                ->make(true);
        }
        
        return view('job.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('job.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'level' => 'required',
            'posisi' => 'required',
            'jenis' => 'required',
            'keterangan' => 'required',
        ]);

        $exists = Job::where('level', $request->level)
                ->where('posisi', $request->posisi)
                ->where('jenis', $request->jenis)
                ->exists();
        if ($exists) {
            return redirect()->back()->withErrors(['error' => 'Kombinasi level, posisi, dan jenis sudah ada.'])->withInput();
        }

        $request['status'] = $request->status ?? 0;
        Job::create($request->all());

        return redirect(route('job.index'))->with('message', 'Data job berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['job'] = Job::findOrFail($id);
        return view('job.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['job'] = Job::findOrFail($id);
        return view('job.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'level' => 'required',
            'posisi' => 'required',
            'jenis' => 'required',
            'keterangan' => 'required',
        ]);

        $exists = Job::where('level', $request->level)
                ->where('posisi', $request->posisi)
                ->where('jenis', $request->jenis)
                ->where('id', '!=', $id)
                ->exists();
        if ($exists) {
            return redirect()->back()->withErrors(['error' => 'Kombinasi level, posisi, dan jenis sudah ada di database.'])->withInput();
        }

        $job = Job::findOrFail($id);
        $job->update($request->all());

        return redirect(route('job.index'))->with('message', 'Data job berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $job = Job::findOrFail($id);
        return $job->delete();
    }

    public function export_excel(){
        return Excel::download(new JobExport(), 'Job '. date("Y-m-d H:i:s") .'.xlsx');
    }
}
