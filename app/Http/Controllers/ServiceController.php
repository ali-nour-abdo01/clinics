<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceRequest;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{

  /**
   * Display a listing of the resource.
   *
   * @return Response
   */
  public function index()
  {
    $services = Service::latest('id')->active()->get();;
    return view('content.dashboard.services.index', compact('services'));
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return Response
   */
  public function create()
  {
    return view('content.dashboard.services.create');
  }

  /**
   * Store a newly created resource in storage.
   *
   * @return Response
   */
  public function store(StoreServiceRequest $request)
  {
    $validated = $request->validated();

    Service::create([
      'name' => $validated['name'],
      'cost' => $validated['cost'],
      'clinic_id' => app('clinic_id'),
      'service_type' => $validated['service_type'],
    ]);
    return redirect('services');
  }

  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return Response
   */
  public function show($id)
  {
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return Response
   */
  public function edit(Service $service)
  {
    return view('content.dashboard.services.edit', compact('service'));
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  int  $id
   * @return Response
   */
  public function update(StoreServiceRequest $request, Service $service)
  {
    $validated = $request->validated();

    $service->update([
      'name' => $validated['name'],
      'cost' => $validated['cost'],
      'clinic_id' => app('clinic_id'),
      'service_type' => $validated['service_type'],
    ]);
    return redirect('services');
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
