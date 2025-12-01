@extends('layouts/contentNavbarLayout')
@section('content')
<div class="card">
  <h5 class="card-header">edit expense</h5>
  <div class="card-body">
    <form method="POST" action="{{route('records.update',$expense)}}" >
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

        <div class="col-md-4">
            <select class="form-select"  name="name" aria-label="Default select example">
                @foreach ( $expences as $expence)
                @if ($expense->name == $expence->name)
                <option selected value="{{$expense->name}}" >{{$expense->name}}</option>
                @endif
                <option value="{{$expence->name}}" >{{$expence->name}}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>cost</label>
            <input type="text" name="cost" value="{{$expense->cost}}" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1').replace(/^0[^.]/, '0');"  class="form-control">
          </div>

          <div class="mb-3">
            <label  class="form-label">date</label>
              <input type="date" value="{{$expense->date}}" class="form-control datePicker"  name="date" >
            </div>





          <button type="submit" class="btn btn-primary mt-3">Submit</button>














    </form>
</div>
</div>
@endsection