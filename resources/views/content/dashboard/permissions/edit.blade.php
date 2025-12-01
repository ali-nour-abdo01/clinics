@extends('layouts/contentNavbarLayout')

@section('title', 'edit new permissions')

@section('content')

{!! Form::open(array('route'=>array('permissions.update', $permission->id),'method'=>'patch')) !!}

<form action="{{ route('permissions.update', $permission->id) }}" method="post">
  @csrf
  @method('PATCH')

  @if ($errors->any())
  <div class="alert alert-danger">
      <ul>
          @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
          @endforeach
      </ul>
  </div>
  @endif
  <div class="card mb-4">
    <h5 class="card-header">Form Controls</h5>
    <div class="card-body">
      <div class="mb-3">
        <label for="defaultFormControlInput" class="form-label">Name</label>
        <input type="text" name='name' class="form-control" id="defaultFormControlInput" value="{{$permission->name}} " aria-describedby="defaultFormControlHelp">
      </div>
    <button type="submit" class="btn btn-primary">edit</button>
  </div>
</form>


        @endsection
