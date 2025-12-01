@extends('layouts/contentNavbarLayout')
@section('content')

    <form method="POST" action="{{route('appointments.store')}}" >
        @csrf
        <div class="card">
          <div class="card-body">
            <div class="form-group">
              <label>Select patient</label>
            <select name="patient" class="form-control">
              <option selected value="">please select patient</option>
              @foreach ($patients as $patient)
              <option value="{{$patient->id}}" >{{$patient->name}}</option>
              @endforeach
            </select>
          </div>
              <div class=" alert-danger">{{ $errors->first('patient') }}</div>
          <div class="form-group">
            <label>Date:</label>
              <input class="form-control" type="date" name="date" value="{{date('Y-m-d', strtotime('now'))}}">
            </div>
            <div class="alert-danger">{{ $errors->first('date') }}</div>
          <div class="form-group">
            <label>time:</label>
              <input class="form-control" type="time" name="time" value="{{ old('time') }}">
            </div>
            <div class="alert-danger">{{ $errors->first('time') }}</div>
            <label class="form-group" > Select services: </label>
            @foreach ($services as $service)
        <div class="form-check">
          <input name="services[]" value="{{$service->id}}" class="form-check-input" type="checkbox">
          <label class="form-check-label" >
            {{$service->name}} -  {{$service->cost}}
          </label>
        </div>
        <div class="alert-danger">{{ $errors->first('services') }}</div>
        @endforeach
        <div class="form-group">
          <label>advance payment</label>
          <input type="text" name="advance" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1').replace(/^0[^.]/, '0');"  class="form-control">
        </div>
        <div class="mb-3">
            <label for="exampleFormControlTextarea1" class="form-label">notes</label>
            <textarea name="notes" class="form-control" id="exampleFormControlTextarea1" rows="3">{{ old('notes') }}</textarea>
          </div>
          <div class="alert-danger">{{ $errors->first('notes') }}</div>
        <button type="submit" onclick="this.disabled=true;this.value='Submitting...'; this.form.submit();" class="btn btn-primary">Add</button>
      </form>
    </div>
    </div>
    @endsection