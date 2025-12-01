@extends('layouts/contentNavbarLayout')

@section('title', 'laboratories table')
@section('content')
<div class="card">
    <h1 class="card-header">show lap</h1>
    <div class="table-responsive text-nowrap">
        <div class="card" style="width: 100%">
            <div class="card-body">
              <h3 class="card-title mb-3">Lap Name</h3>
              <p class="card-text">{{$lap->name}}</p>
              <br>
              <h3 class="card-title mb-3">Lap Email</h3>
              <p class="card-text">{{$lap->email}}</p>
              <br>
              <h4 class="card-title mb-3">Lap Phone</h4>
              <p class="card-text">{{$lap->phone}}</p>
              <br>
              <h4 class="card-title mb-3">Lap officer_in_charge</h4>
              <p class="card-text">{{$lap->officer_in_charge}}</p>
              <br>
              <h4 class="card-title mb-3">Lap Specialization</h4>
              <p class="card-text">{{$lap->Specialization}}</p>
           </div>
        </div>
    </div>
           @endsection