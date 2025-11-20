<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cinema extends Model
{
    //mendaftarkan soft delete
    use SoftDeletes;
    //mendaftarkan nama-nama colum yang akan diisi, nama-nama colum selain id dan timestamp
    protected $fillable = ['name', 'location'];

    //fungsi relasi, karena one to many, namanya jamak
    public function schedules()
    {
        //pendefinisian jenis relasi (one to one)
        return $this->hasMany(Schedule::class);
    }
}
