@extends('layouts/contentNavbarLayout')
@section('content')
<div class="card">
  <h5 class="card-header">add recording expense</h5>
  <div class="card-body">
    <form method="POST" action="{{route('records.store')}}" >
        @csrf


        <div class="col-md-4">
            <select class="form-select" name="name" aria-label="Default select example">
                <option value="">select expense name</option>
                @foreach ($expences as $expence)
                    <option value={{ $expence->name}}>{{ $expence->name }}</option>
                @endforeach
            </select>
            <div class="alert-danger">{{ $errors->first('name') }}</div>
        </div>

       
        <div class="form-group">
            <label>cost</label>
            <input type="text" name="cost" value="{{old('cost')}}" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1').replace(/^0[^.]/, '0');"  class="form-control">
          </div>
          <div class="alert-danger">{{ $errors->first('cost') }}</div>

          <div class="mb-3">
<label  class="form-label">date</label>
  <input type="date" value="{{date('Y-m-d', strtotime('now'))}}" class="form-control datePicker"  name="date" >
</div>
<div class="alert-danger">{{ $errors->first('date') }}</div>
          

        <button type="submit" onclick="this.disabled=true;this.value='Submitting...'; this.form.submit();" class="btn btn-primary mt-3">Submit</button>
        





















    </form>
</div>
</div>
@endsection
