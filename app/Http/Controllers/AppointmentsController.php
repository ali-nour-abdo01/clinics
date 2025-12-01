<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Drug;
use App\Models\Patient;
use App\Models\Service;
use App\Models\Insurance;
use App\Models\Laboratory;
use App\Models\Appointment;
use Illuminate\Http\Request;
use App\Http\Requests\VisitRequest;
use App\DataTables\AppointmentsDataTable;
use App\Http\Requests\StoreAppointmentsRequest;
use App\Http\Requests\UpdateAppointmentsRequest;

class AppointmentsController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return Response
   */
  public function index()
  {
    $appointments = Appointment::where('status', '0')->latest('id')->paginate(5);
    return view('content.dashboard.appointments.index', compact('appointments'));
  }

  // public function index(AppointmentsDataTable $data)
  // {
  //   return $data->render('appointments.index');
  // }

  /**
   * Show the form for creating a new resource.
   *
   * @return Response
   */
  public function create()
  {
    $patients = Patient::latest('id')->active()->get();
    $services = Service::latest('id')->active()->where('service_type', 'appointments')->get();
    return view('content.dashboard.appointments.create', compact('patients', 'services'));
  }

  /**
   * Store a newly created resource in storage.
   *
   * @return Response
   */
  public function store(StoreAppointmentsRequest $request)
  {
    $validated = $request->validated();
    $appointment = Appointment::create([
      'appointment_date' => $validated['date'],
      'appointment_time' => $validated['time'],
      'clinic_id' => app('clinic_id'),
      'patient_id' => $validated['patient'],
      'advance_payment' => $validated['advance'],
      'notes' => $validated['notes'],
    ]);

    $discount = Patient::find($validated['patient'])->insurance->insurance_discount_percentage;

    foreach ($validated['services'] as $serviceCostid) {
      $appointment->services()->attach(
        [
          $serviceCostid => [
            'cost' => Service::find($serviceCostid)->cost,
            'cost_after_insurance' => Service::find($serviceCostid)->cost - ((Service::find($serviceCostid)->cost * $discount) / 100)
          ]
        ]
      );
    }
    return redirect('appointments');
  }

  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return Response
   */
  public function show(Appointment $appointment)
  {
    return view('content.dashboard.appointments.show', compact('appointment'));
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return Response
   */
  public function edit(Appointment $appointment)
  {
    $patients = Patient::all();
    $services = Service::where('service_type', 'appointments')->get();


    return view('content.dashboard.appointments.edit', compact('patients', 'services', 'appointment'));
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function update(UpdateAppointmentsRequest $request, Appointment $appointment)
  {
    $validated = $request->validated();

    $appointment->update([
      'appointment_date' => $validated['date'],
      'appointment_time' => $validated['time'],
      'clinic_id' => app('clinic_id'),
      'patient_id' => $validated['patient'],
      'advance_payment' => $validated['advance'],
      'notes' => $validated['notes'],
    ]);

    $discount = Patient::find($validated['patient'])->insurance->insurance_discount_percentage;

    $old_services = $appointment->services->pluck('id')->toArray();

    $incoming_services = $request->services;
    $new_services = array_diff($incoming_services, $old_services);
    $toBeDeleted = array_diff($old_services, $incoming_services);
    $appointment->services()->detach($toBeDeleted);
    foreach ($new_services as $serviceCostid) {
      $appointment->services()->attach(
        [
          $serviceCostid => [
            'cost' => Service::find($serviceCostid)->cost,
            'cost_after_insurance' => Service::find($serviceCostid)->cost - ((Service::find($serviceCostid)->cost * $discount) / 100)
          ]
        ]
      );
    }

    return redirect('appointments');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function destroy($id)
  {
  }
}
