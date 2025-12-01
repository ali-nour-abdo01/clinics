<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Requests\StoreUserRequest;
use App\DataTables\usersDataTable;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserController extends Controller
{

  /**
   * Display a listing of the resource.
   *
   * @return Response
   */
  public function index()
  {

    // related => local scope to get users sharing the same clinic id that auth uses
    $users= User::related()->get();
    return view('content.dashboard.users.users',compact('users'));

  }

  /**
   * Show the form for creating a new resource.
   *
   * @return Response
   */
  public function create()
  {
    return view('content.dashboard.users.add',['title'=>'add new user']);
  }

  /**
   * Store a newly created resource in storage.
   *
   * @return Response
   */
  public function store(StoreUserRequest $request)
  {
    $request['clinic_id'] = auth()->user()->clinic_id;
    $user=User::create($request->except('_token'));
    if($request->job==1){
      if(Permission::whereName('edit')==null||Permission::whereName('add')==null||Permission::whereName('delete')==null||Permission::whereName('view')==null){
        Permission::create(['name' => 'edit']);
        Permission::create(['name' => 'add']);
        Permission::create(['name' => 'delete']);
        Permission::create(['name' => 'view']);
        $user->givePermissionTo('add');
        $user->givePermissionTo('edit');
        $user->givePermissionTo('delete');
        $user->givePermissionTo('view');
      }else{
        $user->givePermissionTo('add');
        $user->givePermissionTo('edit');
        $user->givePermissionTo('delete');
        $user->givePermissionTo('view');
      }
    }elseIf($request->job==2){
        if(Permission::whereName('edit')==null||Permission::whereName('add')==null||Permission::whereName('delete')==null||Permission::whereName('view')==null){
        Permission::create(['name' => 'edit']);
        Permission::create(['name' => 'add']);
        Permission::create(['name' => 'delete']);
        Permission::create(['name' => 'view']);
        $user->givePermissionTo('add');
        $user->givePermissionTo('edit');
        $user->givePermissionTo('delete');
        $user->givePermissionTo('view');
      }else{
        $user->givePermissionTo('add');
        $user->givePermissionTo('edit');
        $user->givePermissionTo('delete');
        $user->givePermissionTo('view');
      }
    }elseIf ($request->job==3) {
            if(Permission::whereName('edit')==null||Permission::whereName('add')==null||Permission::whereName('delete')==null||Permission::whereName('view')==null){
        Permission::create(['name' => 'edit']);
        Permission::create(['name' => 'add']);
        Permission::create(['name' => 'delete']);
        Permission::create(['name' => 'view']);
        $user->givePermissionTo('add');
        $user->givePermissionTo('edit');
        $user->givePermissionTo('delete');
        $user->givePermissionTo('view');
      }else{
        $user->givePermissionTo('add');
        $user->givePermissionTo('edit');
        $user->givePermissionTo('delete');
        $user->givePermissionTo('view');
      }
      }
    return redirect()->route('user.index')->with('success',' added successfully');

  }
  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return Response
   */
  public function show($id)
  {
    dd('show');
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return Response
   */
  public function edit($id)
  {
    $user=User::find($id);

    // dd($user);
    return view('content.dashboard.users.edit',['title'=>'edit user','user'=>$user]);
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function update($id , UpdateUserRequest $request)
  {
      $user=User::find($id);
      $user->update($request->validated());
    return redirect()->route('user.index')->with('success',' Updated successfully');


  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function destroy($id)
  {
    dd('hello im destroy');
  }

}

?>
