<?php

namespace App\Http\Controllers;

use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $edit_data = About::where('id', '!=', null)->first();
        if ($edit_data) {
            return view('backend.viewpages.about.edit_view', compact('edit_data'));
        } else {
            return view('backend.viewpages.about.edit_view');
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
            'name' => 'required',
            'image' => 'required',
        ]);
        $path = public_path('upload/about/');
        $image_name = null;
        if ($request->file('image')) {
//            dd($request->all());
            $image_file = $request->file('image');
            $image_name = time() . '.' . $image_file->getClientOriginalExtension();
            $image_file->move($path, $image_name);

        }
        $create=About::create([
            'name'=>$request->name,
            'image'=>$image_name,
        ]);
        if ($create) {
            Session::flash('alert-success', 'Record Added successfully!');
            return redirect( route('about.index'));
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\About  $about
     * @return \Illuminate\Http\Response
     */
    public function show(About $about)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\About  $about
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $edit_data = About::find($id);
        if ($edit_data) {
            return view('backend.viewpages.about.edit', compact('edit_data'));
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\About  $about
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $path = public_path('upload/about/');

        $data = About::where('id', $id)->first();
        $image_name = $data->image;
        if ($request->file('image')) {
            $image_file = $request->file('image');
            $image_name = time() . '.' . $image_file->getClientOriginalExtension();
            $image_file->move($path, $image_name);
            if(isset($data->image) && file_exists($path.$data->image)){
                unlink($path . $data->image);
            }

        }
        if ($data){
            $res=$data->update([
                'name'=>$request->name,
                'image'=>$image_name,
            ]);
        }
        if ($res) {
            Session::flash('alert-success', 'Record updated successfully!');
            return redirect( route('about.index'));
        } else {
            Session::flash('alert-warning', 'Something went wrong, please try again!');
            return redirect( route('about.index'));

        }
    }

    public function destroy($id)
    {
        $res = About::find($id);

        if ($res) {
            $res->delete();
            Session::flash('alert-danger', 'Record deleted successfully!');
            return redirect( route('about.index'));
        } else {
            Session::flash('alert-warning', 'something went wrong, please try again!');
            return redirect( route('about.index'));

        }
    }

}
