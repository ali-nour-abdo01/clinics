<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseRecording extends Model
{
    use HasFactory;
    protected $fillable = array('name', 'cost','username', 'date','clinic_id');
}
