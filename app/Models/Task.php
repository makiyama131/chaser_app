<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $guarded = ['id']; // Allow mass assignment

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}