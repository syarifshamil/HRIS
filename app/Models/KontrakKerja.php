<?php

namespace App\Models;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KontrakKerja extends Model
{
    use HasFactory, Uuids, SoftDeletes;
    protected $table = "kontrak_kerja";
    protected $fillable = ['user_id','posisi','jabatan','departemen','tanggal_mulai_kerja','tanggal_selesai_kerja','gaji','tunjangan','status','file_kontrak_kerja'];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
