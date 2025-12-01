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
    <table class="table">
      <thead class="table-light">
        <tr>
          <th>name</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        @if ($permissions->first!=null)
        @foreach ($permissions as $permission)
        <tr>
          <td><i class="fab fa-angular fa-lg text-danger me-3"></i> <strong>{{$permission->name}}</strong></td>
          <td>
            <div class="dropdown">
              <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="bx bx-dots-vertical-rounded"></i></button>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="{{route("permissions.edit" , $permission->id)}}"><i class="bx bx-edit-alt me-1"></i> Edit</a>
                <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-trash me-1"></i> Delete</a>
              </div>
            </div>
          </td>
          @endforeach
        </tr>
        @else
        <h1>hi</h1>
        @endif

      </tbody>
    </table>
    <div class="col-12">
      <div class="card-body">
        {!! Form::open(array('route'=>'permissions.create','method'=>'get')) !!}
        <button type="submit" class="btn btn-primary">add new permission</button>
        {!! Form::close() !!}
      </div>
    </div>
    <div class="col-12">
      <div class="card-body">
        {!! Form::open(array('route'=>'permissions.assign','method'=>'get')) !!}
        <button type="submit" class="btn btn-primary">assign permissions to users</button>
        {!! Form::close() !!}
      </div>
    </div>
</div>
</div>
<!--/ Responsive Table -->



        @endsection
