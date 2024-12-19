<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Activity;
use Illuminate\Http\Request;
use App\Models\EvaluasiKinerja;
use Yajra\DataTables\DataTables;

class ActivityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $a = Activity::with('user','approvedby')->orderBy('tanggal', 'desc');
        if (auth()->user()->role == 'Karyawan') {
            $a->where('user_id', auth()->user()->id);
        }
        $activity = $a->get();

        if ($request->ajax()) {
            return DataTables::of($activity)
                ->addColumn('action', function ($row) {
                    $btn = '<a class="btn btn-danger btn-sm" href="/activity/' . $row->id . '" style="margin-right:5px;"><i class="fe fe-eye"></i></a>';
                    $btn .= '<a href="/activity/' . $row->id . '/edit" class="btn btn-danger btn-sm" style="margin-right:5px;"><i class="fe fe-edit"></i></a>';
                    $btn .= '<button type="button" onclick="alert_delete(\'' . $row->id . '\')" class="btn btn-danger btn-sm"><i class="fe fe-trash-2"></i></button>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->addIndexColumn()
                ->make(true);
        }
        
        return view('activity.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['user'] = User::whereNot('role','Pelamar')->get();
        $data['approvedby'] = User::whereIn('role',['Manager Divisi','HRD'])->get();
        return view('activity.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'aktivitas' => 'required',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
        ]);

        $bulan = date('Y-m', strtotime($request->tanggal));
        if(auth()->user()->role === "HRD" || auth()->user()->role === "Manager Divisi"){
            $userId = $request->user_id ?? auth()->user()->id;
        } else {
            $userId = auth()->user()->id;
        }
        $evaluasiKinerja = EvaluasiKinerja::where('user_id', $userId)->where('bulan', $bulan)->first();

        if (!$evaluasiKinerja) {
            $evaluasiKinerja = EvaluasiKinerja::create([
                'user_id' => $userId,
                'bulan' => $bulan,
                'catatan' => null,
                'keterangan' => null,
            ]);
        }

        $request['evaluasi_kinerja_id'] = $evaluasiKinerja->id;
        $request['status'] = $request->status ?? 'Processed';
        Activity::create($request->all());
        
        return redirect()->route('activity.index')->with('message','Activity berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['activity'] = Activity::findOrFail($id);
        return view('activity.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['activity'] = Activity::findOrFail($id);
        $data['user'] = User::whereNot('role','Pelamar')->get();
        $data['approvedby'] = User::whereIn('role',['Manager Divisi','HRD'])->get();
        return view('activity.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'aktivitas' => 'required',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required',
            'waktu_selesai' => 'required',
        ]);

        $userId = auth()->user()->id;
        $bulan = date('Y-m', strtotime($request->tanggal));
        $activity = Activity::findOrFail($id);
        $evaluasiKinerja = EvaluasiKinerja::find($activity->evaluasi_kinerja_id);

        if (!$evaluasiKinerja || $evaluasiKinerja->bulan != $bulan) {
            $evaluasiKinerja = EvaluasiKinerja::firstOrCreate(
                ['user_id' => $userId, 'bulan' => $bulan],
                ['catatan' => null, 'keterangan' => null]
            );
        }

        $request['evaluasi_kinerja_id'] = $evaluasiKinerja->id;
        $activity->update($request->all());

        return redirect()->route('activity.index')->with('message', 'Activity berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $activity = Activity::findOrFail($id);
        return $activity->delete();
    }
}
