@extends('layouts/contentNavbarLayout')

@section('title', 'permissions table')

@section('content')
@if (session('success'))
    <div class="alert alert-success">
      {{session('success')}}
    </div>
@endif
<div class="card">
  <h5 class="card-header">permissions</h5>
  <div class="table-responsive text-nowrap">
    <div class="mb-3">
              {!! Form::open(array('route'=>'permissions.assign.create','method'=>'post')) !!}
              @csrf
        <label for="exampleFormControlSelect1" class="form-label">user</label>
        <select class="form-select" name="user" id="exampleFormControlSelect1" aria-label="Default select example">
          <option selected="">select user</option>
          @foreach ($users as $user)
          <option value={{$user->id}}>{{$user->name}}</option>
          @endforeach
        </select>
      </div>
<div class="mb-3">
        <label for="exampleFormControlSelect1" class="form-label">permissions</label>
        <select class="form-select" name="permissions[]" id="exampleFormControlSelect1" aria-label="Default select example" multiple >
          @foreach ($permissions as $permission)
          <option value={{$permission->id}}>{{$permission->name}}</option>
          @endforeach
        </select>
      </div>
    <div class="col-12">
      <div class="card-body">

        <button type="submit" class="btn btn-primary">assign  </button>
        {!! Form::close() !!}
      </div>
    </div>
</div>
</div>
<!--/ Responsive Table -->



        @endsection
