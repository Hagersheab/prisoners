<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prison;
class PrisonController extends Controller
{
    public function index(){
        $prisons = Prison::all(); //select all from prisoners table 
        return view('prison.index', compact('prisons'))  ;
        }
        public function create(){
         return view('prison.create');
        }

        public function store(Request $request){
            // التحقق من البيانات
                $request->validate([
                    'name' => 'required|max:10',
                    'region' => 'required|min:5',
                    'Number_region' => 'required',
                    'Number_of_prisoner' => 'required',
                   
                  
                ]);
            
                $prisons = Prison::create($request->all());
            
                return redirect('/prisons');
            }


    public function edit( $id)
{
    $prison = Prison::find($id);
    return view('prison.edit',compact('prison'));
}
public function update(Request $request ,$id)
{
$data=$request->validate([
    'name' => 'required|max:10',
    'region' => 'required|min:5',
    'Number_region' => 'required',
    'Number_of_prisoner' => 'required',
    
  
]);

 //  if ($request->fails()){
//      return redirect()->back()->withErrors($request)->withInput();
//  }
$prisons =Prison::find($id);
$prisons->update($data);
return redirect('/prisons');
}

public function destroy($id)
{
  $prisoner=  Prison::find($id);
  $prisoner->delete();
  return redirect('/prisons');
}
}