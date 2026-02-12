<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterLayanan extends Model
{
    protected $table = 'master_layanan';
    protected $fillable = ['kode','singkat','lengkap','aktif'];
}
