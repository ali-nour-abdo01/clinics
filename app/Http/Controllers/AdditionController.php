<?php 

namespace App\Http\Controllers;

use App\Models\Option;
use App\Models\Addition;
 use App\DataTables\AdditionDataTable;
use Illuminate\Http\Request;
use App\Http\Requests\AdditionRequest;
use Yajra\DataTables\Facades\DataTables;
use Yajra\DataTables\DataTables as DataTablesDataTables;

class AdditionController extends Controller 
{

  public function index()
  {
  $additions=Addition::all();
  return view('content.dashboard.addition.index',compact('additions'));
  }
  
 
 
  /**
   * Show the form for creating a new resource.
   *
   * @return Response
   */
  public function create()
  {
    return view('content.dashboard.addition.create');
    
  }

  /**
   * Store a newly created resource in storage.
   *
   * @return Response
   */
  public function store(AdditionRequest $request)
  {
    
  
     $addition=Addition::create([
      'name' => $request->name,
      'addition_type' => $request->addition_type,
      'addition_for' => $request->addition_for,
      'clinic_id' => app('clinic_id'),
      'type' => $request->type,
    

        
     
]);

    if($request->options &&count( $request->options) > 0){
   foreach ($request->options as $option) {
    $newoption= new Option();
    $newoption->addition_id=$addition->id;
    $newoption->value=$option;
    $newoption->clinic_id=app('clinic_id');
    $newoption->save();
       }
      }
    return redirect('addition')->with('success','Addition Created successfully');
  }

  
 public function show()
  {
  # code...
}
  

  public function edit(Addition $addition)
  {
    return view ('content.dashboard.addition.edit' ,compact('addition'));
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function update(AdditionRequest $request ,Addition $addition)
  {
    $addition->update($request->validated());
    return redirect('addition')->with('success','Addition Updated successfully');
  }
  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function destroy($id)
  {
    
  }
  
}

?>