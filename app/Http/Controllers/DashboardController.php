<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Lamaran;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        $data['karyawan'] = User::where('role','!=','Pelamar')->whereNotIn('keterangan',['Approved','Training'])->count();
        $data['calon_karyawan'] = User::where('role','Karyawan')->whereIn('keterangan',['Approved','Training'])->count();
        $data['pelamar'] = User::where('role','Pelamar')->count();
        $data['lamaran'] = Lamaran::where('status','Applied')->count();
        $data['job'] = Job::where('status', 1)->count();
        // return view('dashboard2', $data);
        return view('dash', $data);
    }
}
