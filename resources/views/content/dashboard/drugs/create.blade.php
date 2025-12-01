@extends('layouts/contentNavbarLayout')
@section('content')
<div class="card">
  <h5 class="card-header">add Medicines</h5>
  <div class="card-body">
    <form method="POST" action="{{route('drugs.store')}}" >
        @csrf
          <div class="form-group">
            <label>medicine name</label>
            <input type="text" name="name" value="{{old('name')}}" class="form-control">
          </div>
          <div class="alert-danger">{{ $errors->first('name') }}</div>
          <div class="form-group">
            <label>concentration</label>
            <input type="text" name="concentration" value="{{old('concentration')}}" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1').replace(/^0[^.]/, '0');"  class="form-control">
          </div>
          <div class="alert-danger">{{ $errors->first('concentration') }}</div>
          <div class="mb-3">
            <label for="exampleFormControlTextarea1" class="form-label">info</label>
            <textarea name="info" class="form-control" id="exampleFormControlTextarea1" rows="3">{{ old('info') }}</textarea>
          </div>
          <div class="alert-danger">{{ $errors->first('info') }}</div>
        <button type="submit" onclick="this.disabled=true;this.value='Submitting...'; this.form.submit();" class="btn btn-primary mt-3">Submit</button>
      </form>
  </div>
</div>
@endsection
