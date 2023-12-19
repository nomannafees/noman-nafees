<?php

namespace App\Http\Controllers;

use App\Models\StandardPricing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class StandardPricingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $edit_data = StandardPricing::where('id', '!=', null)->first();
        if ($edit_data) {
            return view('backend.viewpages.standard.edit_view', compact('edit_data'));
        } else {
            return view('backend.viewpages.standard.edit_view');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'point' => 'required',
            'price' => 'required',
        ]);
        $create=StandardPricing::create([
            'title'=>$request->title,
            'description'=>$request->description,
            'point'=>$request->point,
            'price'=>$request->price,
        ]);
        if ($create) {
            Session::flash('alert-success', 'Record Added successfully!');
            return redirect( route('standard-pricing.index'));
        }
    }

    public function update(Request $request, $id)
    {
        $data = StandardPricing::where('id', $id)->first();

        if ($data){
            $res=$data->update([
                'title'=>$request->title,
                'description'=>$request->description,
                'point'=>$request->point,
                'price'=>$request->price,
            ]);
        }
        if ($res) {
            Session::flash('alert-success', 'Record updated successfully!');
            return redirect( route('standard-pricing.index'));
        } else {
            Session::flash('alert-warning', 'Something went wrong, please try again!');
            return redirect( route('standard-pricing.index'));

        }
    }

    public function destroy($id)
    {
        $res = StandardPricing::find($id);

        if ($res) {
            $res->delete();
            Session::flash('alert-danger', 'Record deleted successfully!');
            return redirect( route('standard-pricing.index'));
        } else {
            Session::flash('alert-warning', 'something went wrong, please try again!');
            return redirect( route('standard-pricing.index'));

        }
    }
}
