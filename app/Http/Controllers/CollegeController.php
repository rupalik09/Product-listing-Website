<?php

namespace App\Http\Controllers;
use App\Models\college;
use Illuminate\Http\Request;

class CollegeController extends Controller
{
    public function create(){
    
        return view('college.create');
        
    }
    public function store(Request $request)
    {
        $request->validate([
            'code'=>'required',
            'name'=> 'required',
            'telephone'=> ['required'],
            'email'=> 'required|email',
            'location'=> 'required',
            'department'=> 'required',
            'establish_d'=> 'required',
        ]);
        
       college::create($request->all());
       return  redirect()->route('college.create');
    }
    public function index(){
        $colleges=college::all();
        return view('college.index', compact('colleges'));
        
    }
    public function edit($id)
{
    $colleges = college::find($id);
    return view('college/edit',compact('colleges'));
}
public function update($id,Request $request)
    {
        $request->validate([
            'code'=>'required',
            'name'=> 'required',
            'telephone'=> ['required'],
            'email'=> 'required|email',
            'location'=> 'required',
            'department'=> 'required',
            'establish_d'=> 'required',
        ]);
        $colleges = college::find($id);
        $colleges->update($request->all());
        return redirect()->route('intern.index');
    }    
    
    
}
