<?php

namespace App\Http\Controllers;

use App\Models\student;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorestudentRequest;
use App\Http\Requests\UpdatestudentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        // return redirect('/student/create');
        $data = student::all();
        return view('show',['student'=>$data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        // echo"store";
        $request->validate([
            'name'=>'required',
            'email'=>'required',
            'password'=>'required',
            
        ]);

        $student = new student();

        $student->name = $request->input('name');
        $student->email = $request->input('email');
        $student->password = $request->input('password');

         if($student->save())
         {
            return redirect('/student');
         }
         else{
             return "Errror in record inserting!";
         }

       
     

    }

    /**
     * Display the specified resource.
     */
    public function show(student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
         $data = student::find($id);
        return view('edit',['student'=>$data]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $student = student::find($id);
        $student->name = $request->input('name');
        $student->email = $request->input('email');
        $student->password = $request->input('password');

         if($student->save())
         {
            return redirect('/student');
         }
         else{
             return "Errror in updating";
         }

      

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
         $student = student::find($id);
          if($student->delete())
         {
            return redirect('/student');
         }
         else{
             return "Errror in deleting";
         }


    }
}
