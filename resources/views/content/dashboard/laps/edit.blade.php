@extends('layouts/contentNavbarLayout')

@section('title', 'edit this lap')

@section('content')
<form action="{{url('laps/'.$lap->id)}} " method="post">
    @csrf
    @method('Patch')
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="mb-3">
  <label  class="form-label">name</label>
  <input type="text" class="form-control" value="{{$lap->name}}" name="name">
</div>
<div class="mb-3">
<label  class="form-label">email</label>
  <input type="text" class="form-control" value="{{$lap->email}}" name="email">
</div>

<div class="mb-3">
<label  class="form-label">phone</label>
  <input type="text" class="form-control" value="{{$lap->phone}}" name="phone">
</div>

<div class="mb-3">
<label  class="form-label">officer_in_charge</label>
  <input type="text" class="form-control" value="{{$lap->officer_in_charge}}" name="officer_in_charge">
</div>
<div class="mb-3">
<label  class="form-label">Specialization</label>
  <input type="text" class="form-control" value="{{$lap->Specialization}}" name="Specialization">
</div>
<button type="submit" class="btn btn-primary">add</button>
</form>
@endsection


