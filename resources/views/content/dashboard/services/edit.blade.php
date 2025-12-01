@extends('layouts/contentNavbarLayout')
@section('content')
<div class="card">
    <h5 class="card-header">edit service</h5>
    <div class="card-body">
    <form method="POST" action="{{route('services.update',$service)}}" >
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
            <label>service name</label>
            <input type="text" class="form-control" name="name" value="{{$service->name}}">
        </div>
        <div class="form-group">
            <label>service cost</label>
            <input type="text" class="form-control" name="cost" value="{{$service->cost}}" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1').replace(/^0[^.]/, '0');">
        </div>
        <div class="form-group">
            <label>service type</label>
            <select name="service_type" class="form-control">
                <option value="appointments" >appoinments</option>
            </select>
          </div>
        <button type="submit" class="btn btn-primary mt-3">Submit</button>
      </form>
    </div>
</div>
@endsection

