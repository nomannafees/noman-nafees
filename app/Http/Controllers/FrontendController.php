<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index(Request $request){

        $about = About::where('id', '!=', null);
        if($request->get('name')){
            $about->where('name','LIKE',"%".$request->name."%");
        }
        $abouts = $about->orderBy('id','desc')->paginate(20);
        return view('frontend.index', compact('abouts'));
    }
}
