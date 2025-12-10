<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class studentController extends Controller
{
    public function index(){
        $url=env('URL');
        $response=Http::get($url.'/students');
        $data=$response->json();
        return view('students',compact('data'));
    }

    public function destroy($id){
        $url=env('URL');
        $response=Http::delete($url.'/students/'.$id);
        return redirect()->route('student.index');
    }
    
    public function view($id){
        $url=env('URL');
        $response=Http::get($url.'/students/'.$id);
        $data=$response->json();
        return view('studentForm',compact('data'));
    }

    public function update(Request $request){
        $url=env('URL');
        $response=Http::patch($url.'/students/'.$request->id,[
            'name'=>$request->name,
            'email'=>$request->email,
            'phone'=> $request->phone,
            'language'=> $request->language,
        ]);
        return redirect()->route('student.index');
    }

    public function store(Request $request){
        $url=env('URL');
        $response=Http::post($url.'/students',[
            'name'=>$request->name,
            'email'=>$request->email,
            'phone'=> $request->phone,
            'language'=> $request->language,
        ]);
        return redirect()->route('student.index');
    }

        public function create(Request $request){
        return view('studentCreate');
    }
}
