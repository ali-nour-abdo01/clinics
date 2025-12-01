<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;


use App\Models\Option;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Addition extends Model 
{
    use HasFactory;

    protected $table = 'additions';
    public $timestamps = true;

    use SoftDeletes;

    protected $dates = ['deleted_at'];
    protected $fillable = array('name', 'addition_for', 'addition_type','clinic_id','type');
    public function getadditionForAttribute($val)
    {
      if($val==2){
         return $val = 'Patient';
      }elseif($val==1){
         return $val = 'Appointment';
      }
      elseif($val==3){
         return $val = 'Lab';
      }
    }
    public function getTypeAttribute($val)
   {
      if($val==1){
         return $val = 'mendatory';
      }elseif($val==2){
         return $val = 'optional';
      }
   
    }



    public function getadditionTypeAttribute($val)
   {
     if($val==1){
        return $val = 'Text';
     }elseif($val==2){
        return $val = 'Select';
     }elseif($val==3){
        return $val = 'CheckBox';
     }
   }

    public function additionable()
    {
        return $this->morphTo();
    }
   public function patients()
   {
      return $this->morphedByMany(Patient::class,'additionable','additional_values',null,'addition_id');
   }

   public function options()
   {
      return $this->hasMany(Option::class);
   }



}