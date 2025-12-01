@extends('layouts/contentNavbarLayout')

@section('title', 'add new lap')

@section('content')
<form action="{{ route('laps.store') }} " method="post">
    @csrf
    <div class="card mb-4">
        <h5 class="card-header">add new lap</h5>
        <div class="card-body">

    <div class="mb-3">
  <label  class="form-label">name</label>
  <input type="text" value="{{ old('name')}}" class="form-control"  name="name">
</div>
<div class="alert-danger">{{ $errors->first('name') }}</div>
<div class="mb-3">
<label  class="form-label">email</label>
  <input type="text" value="{{ old('email')}}" class="form-control"  name="email">
</div>
<div class="alert-danger">{{ $errors->first('email') }}</div>

<div class="mb-3">
<label  class="form-label">phone</label>
  <input type="text" value="{{ old('phone')}}" class="form-control"  name="phone">
</div>
<div class="alert-danger">{{ $errors->first('phone') }}</div>

<div class="mb-3">
<label  class="form-label">officer_in_charge</label>
  <input type="text" value="{{ old('officer_in_charge')}}" class="form-control"  name="officer_in_charge">
</div>
<div class="alert-danger">{{ $errors->first('officer_in_charge') }}</div>

<div class="mb-3">
<label  class="form-label">Specialization</label>
  <input type="text" value="{{ old('Specialization')}}" class="form-control"  name="Specialization">
</div>
<div class="alert-danger">{{ $errors->first('Specialization') }}</div>
<button type="submit" onclick="this.disabled=true;this.value='Submitting...'; this.form.submit();" class="btn btn-primary">add</button>

        </div>
    </div>
</form>
@endsection


