<?php

namespace App\Http\Controllers;

use App\Models\Experties;
use App\Models\Info;
use Illuminate\Http\Request;

class ExpertiesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $about = Experties::where('id', '!=', null);
        if($request->get('name')){
            $about->where('name','LIKE',"%".$request->name."%");
        }
        $datas = $about->orderBy('id','desc')->paginate(20);
        return view('backend.viewpages.experties.index', compact('datas'));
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
            'duration' => 'required',
            'company' => 'required',
            'description' => 'required',
            'seat' => 'required',
        ]);
//        try {
        $create = Experties::create($request->all());

        if ($create) {
            $response['status'] = true;
            $response['data'] = '<div class="alert alert-success"><i class="fa fa-check"></i> Data added successfully!</div>';
//            Session::flash('alert-success', 'Record added successfully!');
            return response()->json($response, 200);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Experties  $experties
     * @return \Illuminate\Http\Response
     */
    public function show(Experties $experties)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Experties  $experties
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $edit_data = Experties::find($id);
        if ($edit_data) {
            return view('backend.viewpages.experties.edit', compact('edit_data'));
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Experties  $experties
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'duration' => 'required',
            'company' => 'required',
            'description' => 'required',
            'seat' => 'required',
        ]);
        $res = Experties::find($id);

        if ($res) {
            $res->update($request->all());
//            Session::flash('alert-success', 'Record updated successfully!');
            $response['status'] = true;
            $response['data'] = '<div class="alert alert-success"><i class="fa fa-refresh"></i> Record updated successfully!</div>';
            return response()->json($response, 200);
        } else {
//            Session::flash('alert-warning', 'Something went wrong, please try again!');
            $response['status'] = false;
            $response['data'] = '<div class="alert alert-success">Something went wrong, please try again!</div>';
            return response()->json($response, 200);

        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Experties  $experties
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $res = Experties::find($id);

        if ($res) {
            $res->forceDelete();
//            Session::flash('alert-danger', 'Record deleted successfully!');
            $response['status'] = true;
            $response['data'] = '<div class="alert alert-danger"><i class="fa fa-times"></i> Record deleted successfully!</div>';
            return response()->json($response, 200);
        } else {
//            Session::flash('alert-warning', 'something went wrong, please try again!');
            $response['status'] = false;
            $response['data'] = '<div class="alert alert-danger">Something went wrong, please try again!</div>';
            return response()->json($response, 200);

        }
    }
}
