<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Patient;
use App\Models\Addition;
use App\Models\Insurance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\PatientRequest;

class PatientController extends Controller
{

  /**
   * Display a listing of the resource.
   *
   * @return Response
   */
  public function index()
  {
    $patients = Patient::latest('id')->active()->get();
    return view('content.dashboard.patients.index', compact('patients'));
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return Response
   */
  public function create()
  {

    $additions = Addition::where('addition_for', 2)->get();
    $areas = Area::all();
    $insurances = Insurance::all();
    return view('content.dashboard.patients.create', compact('additions', 'areas', 'insurances'));
  }

  /**
   * Store a newly created resource in storage.
   *
   * @return Response
   */
  public function store(PatientRequest $request)
  {
    DB::beginTransaction();
    $patient=new patient();
    
    $patient->name=$request->name;
    $patient->phone=$request->phone;
    $patient->date_of_birth=$request->date_of_birth;
    $patient->clinic_id = app('clinic_id');
    $patient->email=$request->email;
    $patient->notes=$request->notes;
    $patient->gender=$request->gender;
    $patient->area_id=$request->area_id;
    $patient->insurance_id=$request->insurance_id;
    $patient->save();
    $additions = Addition::where('addition_for',2)->get();
    foreach($additions as $addition){
      
     //$add=$request->$addition->type;
      //if($add==1){
        //$validator = $request->validate([
          //'addition' => 'required',]);
         // if ($validator->fails()) {
            //DB::rollBack();
       // }
        
      //}
    
    





    $addinput=$request[$addition->name];
     if(is_array($addinput)){
       foreach($addinput as $input){
       $patient->additions()->attach($addition,['type'=>1,    
       'clinic_id'=>Auth::user()->clinic_id,
       'addvalue'=>$input]);
     }
     }
     else{
    $patient->additions()->attach($addition,['type'=>1,    
                                          'clinic_id'=>Auth::user()->clinic_id,
                                          'addvalue'=>$addinput]);
     }

    
    } 
                                   
   DB::commit();
    // return $addition;

    return redirect('/patients');
  }


  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return Response
   */
  public function show($id)
  {
    $Patient = Patient::find($id);
    return view('content.dashboard.patients.show', compact('Patient'));
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return Response
   */
  public function edit($id)
  {
    $Patient = Patient::find($id);
    $areas = Area::all();
    $insurances = Insurance::all();

    return view('content.dashboard.patients.edit', compact('Patient', 'areas', 'insurances'));
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function update(PatientRequest $request, $id)
  {
    $Patient = Patient::find($id);
    //$Patient->name=$request->name;
    //$Patient->phone=$request->phone;
    //$Patient->email=$request->email;
    //$Patient->clinic_id=$request->clinic_id;

    $Patient->update([
      'name' => $request->name,
      'phone' => $request->phone,
      'email' => $request->email,
      'notes' => $request->notes,
      'date_of_birth' => $request->date_of_birth,
      'area_id' => $request->area_id,
      'insurance_id' => $request->insurance_id,

    ]);
    $Patient->additions()->detach();
    $additions = Addition::where('addition_for',2)->get();
    foreach($additions as $addition){
    $addinput=$request[$addition->name];
    if(is_array($addinput)){
      foreach($addinput as $input){
      $Patient->additions()->attach($addition,['type'=>1,    
      'clinic_id'=>Auth::user()->clinic_id,
      'addvalue'=>$input]);
    }
    }
    else{
    $Patient->additions()->attach($addition,['type'=>1,    
                                          'clinic_id'=>Auth::user()->clinic_id,
                                          'addvalue'=>$addinput]);
    
  }                                   
    }
    return redirect('/patients');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function destroy($id)
  {
    //$Patient=Patient::find($id);
    //$Patient->delete();
  }
}
