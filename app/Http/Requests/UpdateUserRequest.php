<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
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
        return [
            //
            
            'name' => 'required|max:255',
            'username' => 'required|unique:users,username,'. $this->user.'|max:255',
            'email' => 'required|unique:users,email,'. $this->user.'|max:255',
            'phone' => 'required|unique:users,phone,'. $this->user.'|max:11|min:11',
            'job' => 'required',
            'password' => 'sometimes',
        ];
    }
    protected function prepareForValidation(){
        if($this->password == null){
            $this->request->remove('password');
        }
    }
}
