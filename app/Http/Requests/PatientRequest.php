<?php

namespace App\Http\Requests;

use App\Models\Addition;
use Illuminate\Foundation\Http\FormRequest;

class PatientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {


        $rules= [
            // 'id'=>'required|max:7',
            'name'=>'required',
            'phone'=>'required',
            'email'=>'required|email:rfc|email:strict',
            'date_of_birth'=>'required',
            'notes'=>'required',
            'gender'=>'required',
            'area_id'=>'required|exists:areas,id',
            'insurance_id'=>'required|exists:insurances,id',
        ];
$addition =Addition::where('type' ,'patiemt'
)->where('mandatory')->active()->get();
$addition->each(function($add) {
$rules[$add->name]='required';

});

     

        return $rules;
    }
    public function messages(){

        return [
            
            'name.required'=>__('field name required'),
            'phone.required'=>__('field phone required'),
            'email.required'=>__('field email required'),



        ];

    }
}
