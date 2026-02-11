<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Prisoner;

class PrisonerController extends Controller
{
   public function index(){
   $prisoners = Prisoner::all(); //select all from prisoners table 
   return view('index', compact('prisoners'))  ;
   }
   public function create(){
    return view('create');
   }
   public function store(Request $request){
// التحقق من البيانات
    $request->validate([
        'frist_name' => 'required|max:10',
        'last_name' => 'required|min:5',
        'national_id' => 'required|numeric',
        'prisoner_number' => 'required|numeric',
        'prisoner_card_id' => 'nullable|numeric',
        'phone_number' => 'required|numeric',
        'date_of_birth' => 'required|date',
        'entry_date' => 'required|date',
        'is_active' => '',
      
    ]);

    $prisoner = Prisoner::create($request->all());

    return redirect('/prisoners');
}
public function edit( $id)
{
    $prisoner = Prisoner::find($id);
    return view('edit',compact('prisoner'));
}
public function update(Request $request ,$id)
{
$data=$request->validate([
    'frist_name' => 'required|max:10',
    'last_name' => 'required|min:5',
    'national_id' => 'required|numeric',
    'prisoner_number' => 'required|numeric',
    'prisoner_card_id' => 'nullable|numeric',
    'phone_number' => 'required|numeric',
    'date_of_birth' => 'required|date',
    'entry_date' => 'required|date',
    
  
]);

 //  if ($request->fails()){
//      return redirect()->back()->withErrors($request)->withInput();
//  }
$prisoner =prisoner::find($id);
$prisoner->update($data);
return redirect('/prisoners');

}
public function destroy($id)
{
  $prisoner=  Prisoner::find($id);
  $prisoner->delete();
  return redirect('/prisoners');
}
}