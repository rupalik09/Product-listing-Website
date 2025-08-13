<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class college extends Model
{
    use HasFactory;
    protected $fillable = ['code','name','telephone','email','email_verified_at','location','department','establish_d'];

    public function interns(){
        return $this->hasMany(intern::class);
    }
}
