@extends('layouts/contentNavbarLayout')
@section('content')
<div class="card">
  <h5 class="card-header">add expenses</h5>
  <div class="card-body">
    <form method="POST" action="{{route('expenses.store')}}" >
        @csrf
          <div class="form-group">
            <label>expense name</label>
            <input type="text" name="name" value="{{old('name')}}" class="form-control">
          </div>
          <div class="alert-danger">{{ $errors->first('name') }}</div>
          <div class="form-group">
            <label>cost</label>
            <input type="text" name="cost" value="{{old('cost')}}" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1').replace(/^0[^.]/, '0');"  class="form-control">
          </div>
          <div class="alert-danger">{{ $errors->first('cost') }}</div>
          

        <button type="submit" onclick="this.disabled=true;this.value='Submitting...'; this.form.submit();" class="btn btn-primary mt-3">Submit</button>
        
      </form>
  </div>
</div>
@endsection
