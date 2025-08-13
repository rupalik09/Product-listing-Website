<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class company extends Model
{
    use HasFactory;
    protected $fillable = ['number','name','telephone','email','email_verified_at','location','owner','establish_d'];

    public function interns(){
        return $this->hasMany(intern::class);
    }
}
