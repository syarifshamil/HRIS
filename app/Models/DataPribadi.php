<?php

namespace App\Models;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DataPribadi extends Model
{
    use HasFactory, Uuids, SoftDeletes;

    protected $table = "data_pribadi";
    protected $fillable = ['user_id','telepon','nik','no_kk','tempat_lahir','tanggal_lahir','gender','alamat','scan_ktp','scan_ijazah','scan_pas_foto','scan_cv','scan_kk','scan_sertifikat','scan_portofolio','scan_kontrak_kerja','lainnya'];

    public function users(){
        return $this->belongsTo(User::class);
    }
}
