<?php

namespace App\Http\Controllers;



use App\Models\Laboratory;
use Illuminate\Http\Request;
use App\Http\Requests\LabRequest;
use PhpParser\Node\Stmt\Label;

class LaboratoryController extends Controller
{

  /**
   * Display a listing of the resource.
   *
   * @return Response
   */
  public function index()
  {
    $laps=Laboratory::all();
    return view('content.dashboard.laps.index',compact('laps'));
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return Response
   */
  public function create()
  {
    return view ('content.dashboard.laps.create');
  }

  /**
   * Store a newly created resource in storage.
   *
   * @return Response
   */
  public function store(LabRequest $request)
  {

    $request['clinic_id'] = app('clinic_id');
    $lab = Laboratory::create($request->except('_token'));
    return redirect('/laps');

  }

  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return Response
   */
  public function show($id)
  {
    $lap=Laboratory::find($id);
    return view ('content.dashboard.laps.show',compact('lap'));
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return Response
   */
  public function edit($id)
  {
    $lap=Laboratory::find($id);
    return view ('content.dashboard.laps.edit',compact('lap'));
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function update(LabRequest $request,$id)
  {
    $lap=Laboratory::find($id);
    $lap->update([
      'name'=>$request->name,
      'phone'=>$request->phone,
      'email'=>$request->email,
      'officer_in_charge'=>$request->officer_in_charge,
      'Specialization'=>$request->Specialization,


    ]);
    return redirect('/laps');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function destroy($id)
  {
     //$lap=Laboratory::find($id);
    //$lap->delete();
  }

}

?>
