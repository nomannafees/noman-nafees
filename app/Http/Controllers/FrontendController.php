<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Education;
use App\Models\Experties;
use App\Models\Info;
use App\Models\Skill;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index(Request $request){

        $about = Info::where('id', '!=', null);
        if($request->get('name')){
            $about->where('name','LIKE',"%".$request->name."%");
        }
        $infos = $about->orderBy('id','desc')->paginate(20);
        $about = Experties::where('id', '!=', null);
        if($request->get('name')){
            $about->where('name','LIKE',"%".$request->name."%");
        }
        $exps = $about->orderBy('id','desc')->paginate(20);
        $about = Education::where('id', '!=', null);
        if($request->get('name')){
            $about->where('name','LIKE',"%".$request->name."%");
        }
        $edus = $about->orderBy('id','desc')->paginate(20);
        $about = About::where('id', '!=', null);
        if($request->get('name')){
            $about->where('name','LIKE',"%".$request->name."%");
        }
        $abouts = $about->orderBy('id','desc')->paginate(20);
        $skill =Skill::where('id', '!=', null);
        if($request->get('name')){
            $skill->where('name','LIKE',"%".$request->name."%");
        }
        $skills= $skill->orderBy('order')->get();
        return view('frontend.index', compact('abouts' , 'infos' , 'exps' , 'edus' , 'skills'));
    }
}
