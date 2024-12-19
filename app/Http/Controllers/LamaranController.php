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
        $l = Lamaran::with('user','job')->orderBy('created_at', 'desc');
        if (auth()->user()->role == 'Karyawan' || auth()->user()->role == 'Pelamar') {
            $l->where('user_id', auth()->user()->id);
        }
        $lamaran = $l->get();
        if ($request->ajax()) {
            return DataTables::of($lamaran)
                ->addColumn('action', function ($row) {
                    if(auth()->user()->role === "HRD"){
                        $btn = '<a class="btn btn-danger btn-sm" href="/lamaran/' . $row->id . '" style="margin-right:5px;"><i class="fe fe-eye"></i></a>';
                        $btn .= '<a href="/lamaran/' . $row->id . '/edit" class="btn btn-danger btn-sm" style="margin-right:5px;"><i class="fe fe-edit"></i></a>';
                        $btn .= '<button type="button" onclick="alert_delete(\'' . $row->id . '\')" class="btn btn-danger btn-sm"><i class="fe fe-trash-2"></i></button>';
                    } else {
                        $btn = '<a class="btn btn-danger btn-sm" href="/lamaran/' . $row->id . '" style="margin-right:5px;"><i class="fe fe-eye"></i> Detail</a>';
                    }
                    return $btn;
                })
                ->addColumn('tanggal', function ($row) {
                    return $row->created_at->format('d M Y') ?? "N/A";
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
        $data['user'] = User::where('role','Pelamar')->get();
        $data['job'] = Job::where('status', 1)->get();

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

        $exists = Lamaran::where('user_id', $request->user_id)
                ->where('job_id', $request->job_id)
                ->whereNotIn('status', ['Rejected','Approved'])
                ->first();
        if ($exists) {
            return redirect()->back()->withErrors(['error' => 'Pelamar sudah apply job tersebut dengan status '.$exists->status.'.'])->withInput();
        }

        Lamaran::create($request->all());

        return redirect(route('lamaran.index'))->with('message', 'Lamaran berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['lamaran'] = Lamaran::findOrFail($id);

        return view('lamaran.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['lamaran'] = Lamaran::with('user','job')->findOrFail($id);
        $data['user'] = User::all();
        $data['job'] = Job::all();

        return view('lamaran.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'user_id' => 'required',
            'job_id' => 'required',
            'status' => 'required',
            'keterangan' => 'required',
        ]);

        $lamaran = Lamaran::findOrFail($id);
        $lamaran->update($request->all());

        $user = User::findOrFail($lamaran->user_id);
        if ($request->status === 'Approved') {
            Lamaran::where('user_id', $lamaran->user_id)
            ->where('id', '!=', $lamaran->id)
            ->update(['status' => 'Rejected']);
            
            $user->role = 'Karyawan';
            $user->keterangan = 'Approved';
            $user->syncRoles(['Karyawan']);
        } else {
            $user->role = 'Pelamar';
            $user->keterangan = null;
            $user->syncRoles(['Pelamar']);
        }
        $user->save();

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
