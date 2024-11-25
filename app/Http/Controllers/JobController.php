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
        if ($request->ajax()) {
            return DataTables::of(job::all())
                ->addColumn('action', function ($row) {
                    $btn = '<a class="btn btn-danger btn-sm" href="/job/' . $row->id . '" style="margin-right:5px;"><i class="bi bi-eye"></i></a>';
                    $btn .= '<a href="/job/' . $row->id . '/edit" class="btn btn-danger btn-sm" style="margin-right:5px;"><i class="bi bi-pencil"></i></a>';
                    $btn .= '<button type="button" onclick="alert_delete(\'' . $row->id . '\')" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>';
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
            'posisi' => 'required',
            'jabatan' => 'required',
            'departemen' => 'required',
            'status' => 'required'
        ]);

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
            'posisi' => 'required',
            'jabatan' => 'required',
            'departemen' => 'required',
            'status' => 'required'
        ]);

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
