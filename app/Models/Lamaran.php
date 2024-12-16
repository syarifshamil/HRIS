<?php

namespace App\Models;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lamaran extends Model
{
    use HasFactory, Uuids, SoftDeletes;

    protected $table = "lamaran";
    protected $fillable = ['user_id','job_id','status','keterangan'];

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
    public function job(){
        return $this->belongsTo(Job::class);
    }
}
