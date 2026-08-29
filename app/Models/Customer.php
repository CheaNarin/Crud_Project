<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
    protected $fillable =[
        'name',
        'customer_type_id',
        'phone',
        'email',
        'address'
    ];
    public function Customer_type(){
       return $this->belongto('Customer_type');
    }
}
