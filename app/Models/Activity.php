<?php

namespace App\Models;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Activity extends Model
{
    use HasFactory, Uuids, SoftDeletes;
    protected $table = "activity";
    protected $fillable = ['user_id','aktivitas','tanggal','waktu_mulai','waktu_selesai','keterangan','status','approved_by','evaluasi_kinerja_id'];

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
    public function evaluasi(){
        return $this->belongsTo(EvaluasiKinerja::class, 'evaluasi_kinerja_id');
    }
    public function approvedby(){
        return $this->belongsTo(User::class, 'approved_by');
    }
}
