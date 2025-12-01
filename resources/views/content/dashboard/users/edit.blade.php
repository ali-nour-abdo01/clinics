@extends('layouts/contentNavbarLayout')

@section('title', 'edit new user')

@section('content')

{!! Form::open(array('route'=>array('user.update', $user->id),'method'=>'patch')) !!}

<form action="{{ route('user.update', $user->id) }}" method="post">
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
        <input type="text" name='name' class="form-control" id="defaultFormControlInput" value="{{$user->name}} " aria-describedby="defaultFormControlHelp">
      </div>
      <div class="mb-3">
        <label for="defaultFormControlInput" class="form-label">username</label>
        <input type="text" name='username' class="form-control" id="defaultFormControlInput" value="{{$user->username}} " aria-describedby="defaultFormControlHelp">
      </div>
      <div class="mb-3">
        <label for="defaultFormControlInput" class="form-label">phone</label>
        <input type="text" name='phone' class="form-control" id="defaultFormControlInput" value="{{$user->phone}} " aria-describedby="defaultFormControlHelp">
      </div>
      <div class="mb-3">
        <label for="exampleFormControlInput1" class="form-label">Email address</label>
        <input type="email" name='email' class="form-control" id="exampleFormControlInput1" value="{{$user->email}}">
      </div>
      <div class="mb-3">
        <label for="exampleFormControlSelect1" class="form-label">job</label>
        <select class="form-select" name='job' id="exampleFormControlSelect1" aria-label="Default select example">
        <option selected value={{$user->job_value}} >{{$user->job}}</option>
          <option value=1>doctor</option>
          <option value=2>receptionist</option>
          <option value=3>lab user</option>
        </select>
      </div>
      <div class="form-password-toggle">
        <label class="form-label" for="basic-default-password32">Password</label>
        <div class="input-group input-group-merge">
          <input type="password" name='password' class="form-control" id="basic-default-password32" placeholder="············" aria-describedby="basic-default-password">
          <span class="input-group-text cursor-pointer" id="basic-default-password"><i class="bx bx-hide"></i></span>
        </div>
      </div>
    </div>
    <button type="submit" class="btn btn-primary">edit</button>
  </div>
</form>


        @endsection
