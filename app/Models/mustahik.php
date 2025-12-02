<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mustahik extends Model
{
    protected $fillable = [
        'nama','pendapatan','tanggungan','rumah','pekerjaan',
        'pred','confidence','label'
    ];
}
