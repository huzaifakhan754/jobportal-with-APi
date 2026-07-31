<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class jobController extends Controller
{
    function jobtype(){
        $respones=Http::get('http://127.0.0.1:8000/api/jobs');
        $data=$respones->json("Data");
        return view("jobs", compact("data"));
    }

    function create(Request $req){
       $respones=Http::post('http://127.0.0.1:8000/api/jobsCreate',[
            "title"=> $req->title,
            "desc"=> $req->desc,
            "desig"=> $req->desig,
            "location"=> $req->location,
            "job_time"=> $req->job_time,
            "Company"=> $req->Company,
            "Salary"=> $req->Salary,
            "user_id"=> $req->user_id,
            "type_id"=> $req->type_id        
       ]);
           if($respones->successful()){
            return redirect()->route('jobs');
           }
    }

    function updateForm($id){
        $respones = Http::get("http://127.0.0.1:8000/api/facthby/$id");
        $data = $respones->json("Data");
          return view('update', compact('data'));
    }

    function update($id,Request $req){
         $respones = Http::put("http://127.0.0.1:8000/api/jobsupdate/$id",[
            "title"=> $req->title,
            "desc"=> $req->desc,
            "desig"=> $req->desig,
            "location"=> $req->location,
            "job_time"=> $req->job_time,
            "Company"=> $req->Company,
            "Salary"=> $req->Salary,
            "user_id"=> $req->user_id,
            "type_id"=> $req->type_id        
       ]);
           if($respones->successful()){
            return redirect()->route('jobs');
           }
    }

    function delete($id){
         $respones = Http::delete("http://127.0.0.1:8000/api/jobsdel/$id");
       if($respones->successful()){
            return redirect()->route('jobs')->with("success","Delete success fully");
       }else{
         return redirect()->back();
       }
    }
}