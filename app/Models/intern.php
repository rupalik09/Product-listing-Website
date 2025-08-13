<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class intern extends Model
{
    use HasFactory;
    protected $fillable = ['id','company_id','mobile','email','email_verified_at','college_id','address','age'];

    public function college(){
        return $this->belongsTo(college::class);
    }
  
    public function company(){
        return $this->belongsTo(company::class);
    }

}
