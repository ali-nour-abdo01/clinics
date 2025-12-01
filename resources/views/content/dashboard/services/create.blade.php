@extends('layouts/contentNavbarLayout')
@section('content')
<div class="card">
    <h5 class="card-header">add service</h5>
    <div class="card-body">
    <form method="POST" action="{{route('services.store')}}" >
        @csrf
        <div class="form-group">
            <label>service name</label>
            <input type="text" class="form-control" name="name" value="{{ old('name')}}">
        </div>
        <div class=" alert-danger">{{ $errors->first('name') }}</div>
        <div class="form-group">
            <label>service cost</label>
            <input type="text" value="{{ old('cost')}}" class="form-control" name="cost" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1').replace(/^0[^.]/, '0');">
        </div>
        <div class=" alert-danger">{{ $errors->first('cost') }}</div>
        <div class="form-group">
            <label>service type</label>
            <select name="service_type" class="form-control">
                <option value="">please select service type</option>
                <option value="appointments" >appointments</option>
                <option value="lab" >lab</option>
            </select>
          </div>
          <div class="alert-danger">{{ $errors->first('service_type') }}</div>
        <button type="submit" onclick="this.disabled=true;this.value='Submitting...'; this.form.submit();" class="btn btn-primary mt-3">Submit</button>
      </form>
    </div>
</div>
@endsection

