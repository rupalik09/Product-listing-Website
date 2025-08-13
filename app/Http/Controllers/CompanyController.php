<?php

namespace App\Http\Controllers;

use App\Models\company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function create(){
    
        return view('company.create');
        
    }
    public function store(Request $request)
    {
        $request->validate([
            'number'=>'required',
            'name'=> 'required',
            'telephone'=> ['required'],
            'email'=> 'required|email',
            'location'=> 'required',
            'owner'=> 'required',
            'establish_d'=> 'required',
        ]);
        
       company::create($request->all());

       return  redirect()->route('company.create');
    }
    public function index(){
        $companies=company::all();
        return view('company.index', compact('companies'));
        
    }
    public function edit($id)
{
    $companies = company::find($id);
    return view('company/edit',compact('companies'));
}
public function update($id,Request $request)
    {
        $request->validate([
            'number'=>'required',
            'name'=> 'required',
            'telephone'=> ['required'],
            'email'=> 'required|email',
            'location'=> 'required',
            'owner'=> 'required',
            'establish_d'=> 'required',
        ]);
        $companies = company::find($id);
        $companies->update($request->all());
        return redirect()->route('company.index');
    }    
    
}
