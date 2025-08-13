<?php

namespace App\Http\Controllers;

use App\Models\college;
use App\Models\company;
use App\Models\intern;
use Illuminate\Http\Request;
use Termwind\Components\Dd;

class InternController extends Controller
{
    public function create(){
    $colleges=college::all();
    $companies=company::all();
        return view('intern.create',compact('colleges','companies'));
        
    }
    public function store(Request $request)
    {
        $request->validate([
            'company_id'=> 'required',
            'mobile'=> ['required'],
            'email'=> 'required|email',
            'college_id'=> 'required',
            'address'=> 'required',
            'age'=> 'required',
        ]);
        
       intern::create($request->all());
       return  redirect()->route('intern.create');
    }
    public function index(){
        $interns=intern::with('college','company')->get();
        
        return view('intern.index', compact('interns',));
        
    }
    public function edit($id)
{
    $interns = intern::find($id);
    return view('intern/edit',compact('interns'));
}
public function update($id,Request $request)
    {
        $request->validate([
            'id'=>'required',
            'company_id'=> 'required',
            'mobile'=> ['required'],
            'email'=> 'required|email',
            'college_id'=> 'required',
            'address'=> 'required',
            'age'=> 'required',
        ]);
        $interns = intern::find($id);
        $interns->update($request->all());
        return redirect()->route('intern.index');
    }    
    
}
 