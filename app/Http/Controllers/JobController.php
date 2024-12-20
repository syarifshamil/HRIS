<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Exports\JobExport;
use App\Models\Perusahaan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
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
        $job = Job::query();
        if (auth()->user()->role !== "HRD") {
            $job->where('status', 1);
        }
    
        if ($request->filled('start_date') || $request->filled('end_date')) {
            $startDate = $request->filled('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : null;
            $endDate = $request->filled('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : null;
        
            if ($startDate && $endDate) {
                $job->whereBetween('created_at', [$startDate, $endDate]);
            } elseif ($startDate) {
                $job->where('created_at', '>=', $startDate);
            } elseif ($endDate) {
                $job->where('created_at', '<=', $endDate);
            }
        }
    
        if ($request->ajax()) {
            return DataTables::of($job->orderBy('created_at','desc')->get())
                ->addColumn('action', function ($row) {
                    if(auth()->user()->role === "HRD"){
                        $btn = '<a class="btn btn-danger btn-sm" href="/job/' . $row->id . '" style="margin-right:5px;"><i class="fe fe-eye"></i></a>';
                        $btn .= '<a href="/job/' . $row->id . '/edit" class="btn btn-danger btn-sm" style="margin-right:5px;"><i class="fe fe-edit"></i></a>';
                        $btn .= '<button type="button" onclick="alert_delete(\'' . $row->id . '\')" class="btn btn-danger btn-sm"><i class="fe fe-trash-2"></i></button>';
                    } else {
                        $btn = '<a class="btn btn-danger btn-sm" href="/job/' . $row->id . '" style="margin-right:5px;"><i class="fe fe-eye"></i> Show Job</a>';
                    }
                    return $btn;
                })
                ->rawColumns(['action'])
                ->addIndexColumn()
                ->make(true);
        }

        if ($request->filled('jenis')) {
            $job->where('jenis', $request->jenis);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $job->where(function ($q) use ($search) {
                $q->where('level', 'like', '%' . $search . '%')
                    ->orWhere('posisi', 'like', '%' . $search . '%')
                    ->orWhere('jenis', 'like', '%' . $search . '%');
            });
        }
        $data['job'] = $job->orderBy('created_at','desc')->get();
    
        return view('job.index', $data);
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

    public function export_excel(Request $request){
        $startDate = $request->filled('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : null;
        $endDate = $request->filled('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : null;
        $jobQuery = Job::query();
        if ($startDate && $endDate) {
            $jobQuery->whereBetween('created_at', [$startDate, $endDate]);
        } elseif ($startDate) {
            $jobQuery->where('created_at', '>=', $startDate);
        } elseif ($endDate) {
            $jobQuery->where('created_at', '<=', $endDate);
        }
        $job = $jobQuery->get();
    
        $filename = ($startDate || $endDate) ? 'Job ' . ($startDate ? $startDate->format('d-F-Y') : 'NA') . ' - ' . ($endDate ? $endDate->format('d-F-Y') : 'NA') . '.xlsx' : 'Job all.xlsx';
        return Excel::download(new JobExport($job, $startDate, $endDate), $filename);
    }

    public function export_pdf(Request $request){
        $startDate = $request->filled('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : null;
        $endDate = $request->filled('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : null;
        $jobQuery = Job::query();
        if ($startDate && $endDate) {
            $jobQuery->whereBetween('created_at', [$startDate, $endDate]);
        } elseif ($startDate) {
            $jobQuery->where('created_at', '>=', $startDate);
        } elseif ($endDate) {
            $jobQuery->where('created_at', '<=', $endDate);
        }
        $data['startDate'] = $startDate = $request->filled('start_date') ? Carbon::parse($request->input('start_date'))->startOfDay() : null;
        $data['endDate'] = $endDate = $request->filled('end_date') ? Carbon::parse($request->input('end_date'))->endOfDay() : null;
        $data['job'] = $jobQuery->get();
        $data['perusahaan'] = Perusahaan::first();

        $pdf = Pdf::loadView('job.pdf', $data)
            ->setPaper('a4', 'potrait');

        $filename = ($startDate || $endDate) ? 'Job ' . ($startDate ? $startDate->format('d-F-Y') : 'NA') . ' - ' . ($endDate ? $endDate->format('d-F-Y') : 'NA') . '.pdf' : 'Job all.pdf';
        return $pdf->stream($filename);
    }
}
