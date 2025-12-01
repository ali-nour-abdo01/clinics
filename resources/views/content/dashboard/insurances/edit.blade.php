@extends('layouts/contentNavbarLayout')
@section('content')
<div class="card">
  <h5 class="card-header">edit insurances</h5>
  <div class="card-body">
    <form method="POST" action="{{route('insurances.update',$insurance)}}" >
      @if ($errors->any())
      <div class="alert alert-danger">
          <ul>
              @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
              @endforeach
          </ul>
      </div>
      @endif
      @csrf
        @method('patch')
          <div class="form-group">
            <label>insurance name</label>
            <input type="text" value="{{$insurance->name}}" name="name" class="form-control">
          </div>
          <div class="form-group">
            <label>discount</label>
            <input type="text" value="{{$insurance->insurance_discount_percentage}}" name="discount" class="form-control">
          </div>
        <button type="submit" class="btn btn-primary mt-3">Submit</button>
      </form>
    </div>
</div>
@endsection