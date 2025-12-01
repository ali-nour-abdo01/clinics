<?php

namespace App\Http\Controllers;

use App\Models\Drug;
use App\Models\Expense;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\PaymentTransaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // appointments reports
   public function create()
  {
    $patients=Patient::all();
    $appointments=Appointment::all();
    return view ('content.dashboard.reports.appointment',compact('patients','appointments'));
  }
  // public function store(Request $request)
  // {
  //   $appointment= new Appointment;
  //   $appointment->patient_id=$request->patient_id;
  //   $appointment->save();
    
  // }
  public function reportsearch(Request $request){
    $appointments=Appointment::query();
        $patients=Patient::all();
      // return all status

    $appointments=$appointments->when($request->filled('status'), function ($q) {
         if(request('status')==4){
          return $q->whereIn('status', [0, 1, 2,3]);
           }
       else {
        return $q->where('status', request('status'));
           }
   })->when($request->filled('patient_id'), function ($q) {
  return $q->where('patient_id', request('patient_id'));
  })->when($request->filled('from'), function ($q) {
  return $q->where('appointment_date','>=', request('from'));
  })->when($request->filled('to'), function ($q) {
  return $q->where('appointment_date','<=', request('to'));
  })->get();

    

  return view('content.dashboard.reports.appointment',compact('appointments','patients'));

  }

  // medicines reports
  public function createMedicinesReport()
  {
    $drugs=Drug::all();
    $appointments=Appointment::whereHas('drugs')->get();
    return view ('content.dashboard.reports.medicines',compact('appointments','drugs'));
  }
  public function searchMedicines(Request $request){
    $appointments=Appointment::whereHas('drugs');
        $drugs=Drug::all();
    $appointments=$appointments->when($request->filled('medicine_id'), function ($appointments,$q) {
      $id=request('medicine_id');
       $appointments->whereHas('drugs', function($q) use ($id) {
       return $q->where('drug_id',$id );
      });
      })->when($request->filled('from'), function ($q){
      return $q->where('appointment_date','>=', request('from'));
      })->when($request->filled('to'), function ($q) {
      return $q->where('appointment_date','<=', request('to'));
     })->get();

  return view('content.dashboard.reports.medicines',compact('appointments','drugs'));

  }


  // expenses reports
  public function createExpensesReport(){
    $expenses=Expense::all();
    $total_cost = $expenses->sum('cost');
    return view ('content.dashboard.reports.expenses',compact('expenses','total_cost'));
}

public function searchexpenses(Request $request){
$expenses=Expense::query();
$expenses=$expenses->when($request->filled('from'), function ($q){
  return $q->where('expense_date','>=', request('from'));
  })->when($request->filled('to'), function ($q) {
  return $q->where('expense_date','<=', request('to'));
 })->get();

// when($request->filled('month'), function ($q) {
//    $date=explode('-',request('month'));
//     $year=$date[0];
//     $month=$date[1];  
//   return $q->whereYear('expense_date',$year)
//            ->whereMonth('expense_date',$month);
//     })->get();
    $total_cost = $expenses->sum('cost');
  return view('content.dashboard.reports.expenses',compact('expenses','total_cost'));
}

// payments reports

public function createPaymentsReport(){
  $paymenttransactions=PaymentTransaction::all();
  $total_cost = $paymenttransactions->sum('amount');
  return view ('content.dashboard.reports.payments',compact('paymenttransactions','total_cost'));
}

public function searchpayments(Request $request){
$paymenttransactions=PaymentTransaction::query();
$paymenttransactions=$paymenttransactions->when($request->filled('effect'), function ($q){
  return $q->where('effect', request('effect'));
})->when($request->filled('from'), function ($q){
  return $q->where('pay_date','>=', request('from'));
  })->when($request->filled('to'), function ($q) {
  return $q->where('pay_date','<=', request('to'));
 })->get();

$total_cost = $paymenttransactions->sum('amount');
return view('content.dashboard.reports.payments',compact('paymenttransactions','total_cost'));
}


public function createNonPaidAppointmentReport(){
  $patients=Patient::all();
  $appointments=Appointment::where(function ($query) {
    $query->where('status', '=', 0)
          ->orWhere('status', '=', 3);
})->get();
foreach ($appointments as $appointment){
$total_cost = $appointment->services->sum('cost');
    $final_cost = $appointment->services->sum('pivot.cost_after_insurance');
    $remaining = 0;
    if ($appointment->advance_payment) {
      $remaining = $final_cost - $appointment->advance_payment;
    } else {
      $remaining = $final_cost;
    }
  }
return view('content.dashboard.reports.unpaidappointment',compact('patients','appointments', 'remaining'));
}

public function searchNonPaidAppointmentReport(Request $request){
  /*
  $appointments=Appointment::where(function ($query) {
    $query->where('status', '=', 0)
          ->orWhere('status', '=', 3);
})->get();
foreach ($appointments as $appointment){
$total_cost = $appointment->services->sum('cost');
    $final_cost = $appointment->services->sum('pivot.cost_after_insurance');
    $remaining = 0;
    if ($appointment->advance_payment) {
      $remaining = $final_cost - $appointment->advance_payment;
    } else {
      $remaining = $final_cost;
    }
    */
    $remaining = 0;
    
    $appointments=Appointment::query();
    $patients=Patient::all();
    $appointments=$appointments->when($request->filled('status'), function ($q) {
      if(request('status')){
       return $q->whereIn('status', [0,3]);
        }
})->when($request->filled('patient_id'), function ($q) {
return $q->where('patient_id', request('patient_id'));
})->when($request->filled('from'), function ($q) {
return $q->where('appointment_date','>=', request('from'));
})->when($request->filled('to'), function ($q) {
return $q->where('appointment_date','<=', request('to'));
})->get();

foreach ($appointments as $appointment){
  $total_cost = $appointment->services->sum('cost');
      $final_cost = $appointment->services->sum('pivot.cost_after_insurance');
      if ($appointment->advance_payment) {
        $remaining = $final_cost - $appointment->advance_payment;
      } else {
        $remaining = $final_cost;
      }
  }
  return view('content.dashboard.reports.unpaidappointment',compact('patients','appointments', 'remaining'));
}

















}
