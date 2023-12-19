<?php

namespace App\Http\Controllers;

use App\Models\About;
use App\Models\Info;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class InfoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $edit_data = Info::where('id', '!=', null)->first();
        if ($edit_data) {
            return view('backend.viewpages.info.edit_view', compact('edit_data'));
        } else {
            return view('backend.viewpages.info.edit_view');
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
            'email' => 'required',
            'name' => 'required',
            'description' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'skype' => 'required',
            'linked_in' => 'required',
            'facebook' => 'required',
            'github' => 'required',
            'status' => 'required',
        ]);
//        try {
        $create = Info::create($request->all());
        if ($create) {
            Session::flash('alert-success', 'Record Added successfully!');
            return redirect( route('info.index'));
        }
    }


    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Info  $info
     * @return \Illuminate\Http\Response
     */
    public function show(Info $info)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Info  $info
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $edit_data = Info::find($id);
        if ($edit_data) {
            return view('backend.viewpages.info.edit', compact('edit_data'));
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Info  $info
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'email' => 'required',
            'name' => 'required',
            'description' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'skype' => 'required',
            'linked_in' => 'required',
            'facebook' => 'required',
            'github' => 'required',
            'status' => 'required',
        ]);
        $res = Info::find($id);

        if ($res) {
            Session::flash('alert-success', 'Record updated successfully!');
            return redirect( route('info.index'));
        } else {
            Session::flash('alert-warning', 'Something went wrong, please try again!');
            return redirect( route('info.index'));

        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Info  $info
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $res = Info::find($id);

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
