<?php

namespace App\Models;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EvaluasiKinerja extends Model
{
    use HasFactory, Uuids, SoftDeletes;
    protected $table = "evaluasi_kinerja";
    protected $fillable = ['user_id','bulan','catatan','keterangan','reviewed_by','nilai_activity'];

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
    public function reviewedby(){
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
