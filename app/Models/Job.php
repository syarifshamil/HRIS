<?php

namespace App\Models;

use App\Traits\Uuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Job extends Model
{
    use HasFactory, Uuids, SoftDeletes;

    protected $table = "job";
    protected $fillable = ['posisi','level','jenis','keterangan','status', 'salary_range', 'expired_date'];
}
