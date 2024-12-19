<?php

namespace App\Http\Controllers;

use App\Exports\LamaranExport;
use App\Models\Job;
use App\Models\Perusahaan;
use App\Models\User;
use App\Models\Lamaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Maatwebsite\Excel\Facades\Excel;

class LamaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $lamaran = Lamaran::with('user','job');
        if (auth()->user()->role == 'Karyawan' || auth()->user()->role == 'Pelamar') {
            $lamaran->where('user_id', auth()->user()->id);
        }
    
        if ($request->filled('start_date') || $request->filled('end_date')) {
            $startDate = $request->filled('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : null;
            $endDate = $request->filled('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : null;
        
            if ($startDate && $endDate) {
                $lamaran->whereBetween('created_at', [$startDate, $endDate]);
            } elseif ($startDate) {
                $lamaran->where('created_at', '>=', $startDate);
            } elseif ($endDate) {
                $lamaran->where('created_at', '<=', $endDate);
            }
        }

        if ($request->ajax()) {
            return DataTables::of($lamaran->orderBy('created_at', 'desc'))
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

    public function export_excel(Request $request){
        $startDate = $request->filled('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : null;
        $endDate = $request->filled('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : null;
        $l = Lamaran::with('user','job');
        if ($startDate && $endDate) {
            $l->whereBetween('created_at', [$startDate, $endDate]);
        } elseif ($startDate) {
            $l->where('created_at', '>=', $startDate);
        } elseif ($endDate) {
            $l->where('created_at', '<=', $endDate);
        }
        $lamaran = $l->orderBy('created_at', 'desc')->get();
    
        $filename = ($startDate || $endDate) ? 'Lamaran ' . ($startDate ? $startDate->format('d-F-Y') : 'NA') . ' - ' . ($endDate ? $endDate->format('d-F-Y') : 'NA') . '.xlsx' : 'Lamaran all.xlsx';
        return Excel::download(new LamaranExport($lamaran, $startDate, $endDate), $filename);
    }

    public function export_pdf(Request $request){
        $startDate = $request->filled('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : null;
        $endDate = $request->filled('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : null;
        $l = lamaran::with('user','job');
        if ($startDate && $endDate) {
            $l->whereBetween('created_at', [$startDate, $endDate]);
        } elseif ($startDate) {
            $l->where('created_at', '>=', $startDate);
        } elseif ($endDate) {
            $l->where('created_at', '<=', $endDate);
        }

        $data['startDate'] = $startDate = $request->filled('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : null;
        $data['endDate'] = $endDate = $request->filled('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : null;
        $data['lamaran'] = $l->orderBy('created_at', 'desc')->get();
        $data['perusahaan'] = Perusahaan::first();

        $pdf = Pdf::loadView('lamaran.pdf', $data)
            ->setPaper('a4', 'potrait');

        $filename = ($startDate || $endDate) ? 'Lamaran ' . ($startDate ? $startDate->format('d-F-Y') : 'NA') . ' - ' . ($endDate ? $endDate->format('d-F-Y') : 'NA') . '.pdf' : 'Lamaran all.pdf';
        return $pdf->stream($filename);
    }
}
