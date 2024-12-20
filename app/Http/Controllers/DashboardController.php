<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\User;
use App\Models\Lamaran;
use App\Models\Activity;
use App\Models\EvaluasiKinerja;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        $data['karyawan'] = User::where('role','!=','Pelamar')->where('status',1)->whereNotIn('keterangan',['Approved','Training'])->count();
        $data['calon_karyawan'] = User::where('role','Karyawan')->where('status',1)->whereIn('keterangan',['Approved','Training'])->count();
        $data['pelamar'] = User::where('role','Pelamar')->where('status',1)->count();
        $data['lamaran'] = Lamaran::where('status','Applied')->count();
        $data['job'] = Job::where('status', 1)->count();
        $data['done_activity'] = Activity::where('status', 'Done')->where('user_id', auth()->user()->id)->count();
        $data['kinerja'] = EvaluasiKinerja::whereNotNull('nilai') 
            ->selectRaw('SUM(nilai) / COUNT(nilai) as average') 
            ->value('average');
        if(auth()->user()->role === "Pelamar" || auth()->user()->role === "Karyawan"){
            $data['total_lamaran'] = Lamaran::where('user_id', auth()->user()->id)->count();
            $data['kinerja'] = EvaluasiKinerja::where('user_id', auth()->user()->id) 
            ->selectRaw('SUM(nilai) / COUNT(nilai) as average') 
            ->value('average');
        } else {
            $data['kinerja'] = EvaluasiKinerja::whereNotNull('nilai') 
            ->selectRaw('SUM(nilai) / COUNT(nilai) as average') 
            ->value('average');
            $data['total_lamaran'] = Lamaran::count();
        }

        $data['activity'] = Activity::orderBy('tanggal','desc')->limit(6)->get();
        $data['activityCounts'] = [
            'done' => Activity::where('status','Done')->count(),
            'processed' => Activity::where('status','Processed')->count(),
            'revisi' => Activity::where('status','Revisi')->count(),
        ];

        $lamaranCounts = Lamaran::selectRaw('DATE(created_at) as date, status, COUNT(*) as count')
                            ->whereIn('status', ['Approved', 'Applied', 'Rejected'])
                            ->when(auth()->user()->role !== 'HRD', function ($query) {
                                $query->where('user_id', auth()->id());
                            })
                            ->groupBy('date', 'status')
                            ->orderBy('date', 'asc')
                            ->get();

        $dates = $lamaranCounts->groupBy('date')->keys();
        $approved = [];
        $apply = [];
        $rejected = [];

        foreach ($dates as $date) {
            $dayData = $lamaranCounts->where('date', $date);
            $approved[] = $dayData->where('status', 'Approved')->sum('count');
            $apply[] = $dayData->sum('count');
            $rejected[] = $dayData->where('status', 'Rejected')->sum('count');
        }

        $data['dates'] = $dates;
        $data['approved'] = $approved;
        $data['apply'] = $apply;
        $data['rejected'] = $rejected;

        return view('dash', $data);
    }
}
