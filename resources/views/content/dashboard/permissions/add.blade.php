@extends('layouts/contentNavbarLayout')

@section('title', 'add new permissions')

@section('content')

<form action="{{route('permissions.store')}}" method="post">
  @csrf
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
    <h5 class="card-header">add new permissions</h5>
    <div class="card-body">
      <div class="mb-3">
        <label for="defaultFormControlInput" class="form-label">Name</label>
        <input type="text" name='name' class="form-control" id="defaultFormControlInput" placeholder="enter permission name" aria-describedby="defaultFormControlHelp">
      </div>
    </div>
    <button type="submit" onclick="this.disabled=true;this.value='Submitting...'; this.form.submit();"  class="btn btn-primary">add</button>
  </div>
</form>


        @endsection
