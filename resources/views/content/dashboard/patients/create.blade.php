@extends('layouts/contentNavbarLayout')

@section('title', 'add new patient')

@section('content')
<form action="{{ route('patients.store') }} " method="post">
    @csrf
    <div class="card mb-4">
        <h5 class="card-header">add new patient</h5>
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
<label  class="form-label">date_of_birth</label>
  <input type="date" value="{{date('Y-m-d', strtotime('now'))}}" class="form-control datePicker"  name="date_of_birth" >
</div>
<div class="alert-danger">{{ $errors->first('date_of_birth') }}</div>
<div class="mb-3">
<label  class="form-label">notes</label>
  <input type="text"  value="{{ old('notes')}}" class="form-control"  name="notes">
</div>
<div class="alert-danger">{{ $errors->first('notes') }}</div>
<div class="mb-3">
<label  class="form-label">gender</label>
 <select name="gender" class="form-control">
  <option value="">please select gender</option>
  <option value="1">male</option>
  <option value="2">female</option>

 </select>
</div>
<div class="alert-danger">{{ $errors->first('gender') }}</div>

<div>
<label  class="form-label">area</label>
<select class="form-select" name="area_id" aria-label="Default select example">
    <option selected value="">please select area</option>
    @foreach($areas as $area)
  <option value={{$area->id}}>{{$area->name}}</option>
  @endforeach
  </select>
</div>
<div class="alert-danger">{{ $errors->first('area_id') }}</div>
<div>
<label  class="form-label">insurance</label>
<select class="form-select" name="insurance_id" aria-label="Default select example">
    <option selected value="">please select insurance</option>
    @foreach($insurances as $insurance)
  <option value={{$insurance->id}}>{{$insurance->name}}</option>
  @endforeach
  </select>
</div>
<div class="alert-danger">{{ $errors->first('insurance_id') }}</div>
@if($additions && $additions->count() > 0)
@foreach($additions as $addition)
@if($addition->addition_type=='Select')
<div class="mb-3">
  <label  class="form-label">{{$addition->name}}</label>
<select class="form-select" name={{ $addition->name }} aria-label="Default select example">
    <option  selected>Open this select menu</option>
    @foreach($addition->options as $option)
  <option value={{$option->id}}>{{$option->value}}</option>
  @endforeach
  </select>
</div>
@elseif($addition->addition_type=='CheckBox')
<div class="mb-3">
  <label  class="form-label">{{$addition->name}}</label>
  @foreach($addition->options as $option)
  <div class="form-check">
    <input class="form-check-input" type="checkbox" name="{{$addition->name}}[]" value="{{$option->id}}" id="flexCheckDefault">
    <label class="form-check-label" for="flexCheckDefault">
      {{$option->value}}
    </label>
  </div>
  @endforeach
</div>
@else
<div class="mb-3">
  <label  class="form-label">{{$addition->name}}</label>
    <input type="{{$addition->addition_type}}" class="form-control"  name="{{$addition->name}}">
  </div>
  @endif
  @endforeach
  @endif
<button type="submit"onclick="this.disabled=true;this.value='Submitting...'; this.form.submit();" class="btn btn-primary">add</button>
        </div>
    </div>
</form>
@endsection

