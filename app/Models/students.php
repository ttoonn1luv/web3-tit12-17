<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class students extends Model
{
    //อนุญาติให้แก้ไขข้อมูลในฟิลด์ได้
    protected $fillable = [
        'name','email','gender'
    ];

    public $timestamps = false;
}
