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
    protected $fillable = ['pihak_pertama','pihak_kedua','posisi','level','jenis','departemen','tanggal_mulai_kerja','tanggal_selesai_kerja','gaji','status'];

    public function pihakpertama(){
        return $this->belongsTo(User::class, 'pihak_pertama');
    }
    public function pihakkedua(){
        return $this->belongsTo(User::class, 'pihak_kedua');
    }
}
