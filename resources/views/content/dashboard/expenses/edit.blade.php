@extends('layouts/contentNavbarLayout')
@section('content')
<div class="card">
  <h5 class="card-header">edit expense</h5>
  <div class="card-body">
    <form method="POST" action="{{route('expenses.update',$expense)}}" >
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
        @method('Patch')
          <div class="form-group">
            <label>expense name</label>
            <input type="text" name="name" value="{{$expense->name}}" class="form-control">
          </div>
          <div class="form-group">
            <label>cost</label>
            <input type="text" name="cost" value="{{$expense->cost}}" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1').replace(/^0[^.]/, '0');"  class="form-control">
          </div>
          
        <button type="submit" class="btn btn-primary mt-3">Submit</button>
      </form>
    </div>
</div>
@endsection