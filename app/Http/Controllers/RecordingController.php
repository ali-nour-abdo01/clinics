<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Expense;
use App\Models\ExpenseRecording;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\ExpenseRecordingRequest;

class RecordingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $expenses=ExpenseRecording::all();
        return view('content.dashboard.expenserecording.index',compact('expenses'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $expences=Expense::all();
        return view('content.dashboard.expenserecording.create',compact('expences'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ExpenseRecordingRequest $request)
    {
        ExpenseRecording::create([
            'name' => $request->name,
            'cost' => $request->cost,
            'date'=>$request->date?$request->date:Carbon::now('Africa/Cairo')->toDateString(),
            'username'=>Auth::user()->name,
            'clinic_id' => app('clinic_id'),
          ]);
      
          return redirect(route('records.index'));
      
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        
        $expense=ExpenseRecording::Find($id);
        $expences=Expense::all();
        return view('content.dashboard.expenserecording.edit', compact('expense','expences'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ExpenseRecordingRequest $request, $id)
    {
        $expense=ExpenseRecording::Find($id);
        $expense->update([
            'name' => $request->name,
            'cost' => $request->cost,
            'expense_date'=>$request->expense_date
          ]);
      
          return redirect(route('records.index'));
      
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
