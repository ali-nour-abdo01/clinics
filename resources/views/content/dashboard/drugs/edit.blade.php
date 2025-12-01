@extends('layouts/contentNavbarLayout')
@section('content')
<div class="card">
  <h5 class="card-header">edit medicine {{$drug->name}}</h5>
  <div class="card-body">
    <form method="POST" action="{{route('drugs.update',$drug)}}" >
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
        @method('PUT')
          <div class="form-group">
            <label>medicine name</label>
            <input type="text" name="name" value="{{$drug->name}}" class="form-control">
          </div>
          <div class="form-group">
            <label>concentration</label>
            <input type="text" name="concentration" value="{{$drug->concentration}}" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1').replace(/^0[^.]/, '0');"  class="form-control">
          </div>
          <div class="mb-3">
            <label for="exampleFormControlTextarea1" class="form-label">info</label>
            <textarea name="info" class="form-control" id="exampleFormControlTextarea1" rows="3">{{$drug->info}}</textarea>
          </div>
        <button type="submit" class="btn btn-primary mt-3">Submit</button>
      </form>
    </div>
</div>
@endsection