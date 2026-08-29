<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer_type extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description'
    ];
    public function Customer(){
        return $this->hasMany(Customer::class);
    }
}
