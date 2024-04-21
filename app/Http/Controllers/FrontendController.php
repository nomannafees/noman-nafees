<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\DevSkill;
use App\Models\Education;
use App\Models\Experties;
use App\Models\Feature;
use App\Models\Hero;
use App\Models\Info;
use App\Models\Message;
use App\Models\Portfolio;
use App\Models\PremiumPricing;
use App\Models\Skill;
use App\Models\StandardPricing;
use App\Models\StaticPricing;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
//    public function contact(Request $request)
//    {
//        dd($request);
//        $request->validate([
//            'name' => 'required',
//            'email' => 'required',
//            'phone' => 'required',
//            'message' => 'required',
//        ]);
//        $create = Message::create([
//            'name' => $request->name,
//            'email' => $request->email,
//            'message' => $request->message,
//            'phone' => $request->phone,
//        ]);
//
//        if ($create) {
//            $response['status'] = true;
//            $response['data'] = '<div class="alert alert-success"><i class="fa fa-check"></i>  Message sent successfully!</div>';
//            return back();
//        }
//    }

    public function index(Request $request)
    {
        $hero = Hero::where('id', '!=', null)->first();
        $logo = About::where('id', '!=', null)->first();
        $infos = Info::where('id', '!=', null)->first();
        $static = StaticPricing::where('id', '!=', null)->first();
        $standard = StandardPricing::where('id', '!=', null)->first();
        $premium = PremiumPricing::where('id', '!=', null)->first();
        $about = Feature::where('id', '!=', null);
        if ($request->get('name')) {
            $about->where('name', 'LIKE', "%" . $request->name . "%");
        }
        $features = $about->orderBy('id', 'desc')->paginate(20);
        $about = Experties::where('id', '!=', null);
        if ($request->get('name')) {
            $about->where('name', 'LIKE', "%" . $request->name . "%");
        }
        $exps = $about->orderBy('id', 'desc')->paginate(20);
        $about = Education::where('id', '!=', null);
        if ($request->get('name')) {
            $about->where('name', 'LIKE', "%" . $request->name . "%");
        }
        $edus = $about->orderBy('id', 'desc')->paginate(20);
        $skill = Skill::where('id', '!=', null);
        if ($request->get('name')) {
            $skill->where('name', 'LIKE', "%" . $request->name . "%");
        }
        $skills = $skill->get();
        $skill = DevSkill::where('id', '!=', null);
        if ($request->get('name')) {
            $skill->where('name', 'LIKE', "%" . $request->name . "%");
        }
        $devskills = $skill->get();
        $skill = Testimonial::where('id', '!=', null);
        if ($request->get('name')) {
            $skill->where('name', 'LIKE', "%" . $request->name . "%");
        }
        $testimonial = $skill->get();
        $skill = Portfolio::where('id', '!=', null);
        if ($request->get('name')) {
            $skill->where('name', 'LIKE', "%" . $request->name . "%");
        }
        $portfolios = $skill->orderBy('id', 'desc')->get();
        return view('frontend.index', compact('logo', 'infos', 'exps', 'edus', 'skills', 'hero', 'features', 'devskills', 'testimonial', 'static', 'standard', 'premium','portfolios'));
    }
}

