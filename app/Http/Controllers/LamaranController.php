<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\User;
use App\Models\Lamaran;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class LamaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::of(Lamaran::all())
                ->addColumn('action', function ($row) {
                    $btn = '<a class="btn btn-danger btn-sm" href="/lamaran/' . $row->id . '" style="margin-right:5px;"><i class="bi bi-eye"></i></a>';
                    $btn .= '<a href="/lamaran/' . $row->id . '/edit" class="btn btn-danger btn-sm" style="margin-right:5px;"><i class="bi bi-pencil"></i></a>';
                    $btn .= '<button type="button" onclick="alert_delete(\'' . $row->id . '\')" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->addIndexColumn()
                ->make(true);
        }
        
        return view('lamaran.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['user'] = User::all();
        $data['job'] = Job::all();

        return view('lamaran.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'job_id' => 'required',
        ]);

        Lamaran::create($request->all());

        return redirect(route('lamaran.index'))->with('message', 'Lamaran berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('lamaran.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'user_id' => 'required',
            'job_id' => 'required',
        ]);

        $lamaran = Lamaran::findOrFail($id);
        $lamaran->update($request->all());

        return redirect(route('lamaran.index'))->with('message', 'Lamaran berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $lamaran = Lamaran::findOrFail($id);
        return $lamaran->delete();
    }
}
