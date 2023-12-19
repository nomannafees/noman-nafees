<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class HeroController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $edit_data = Hero::where('id', '!=', null)->first();
        if ($edit_data) {
            return view('backend.viewpages.hero.edit_view', compact('edit_data'));
        } else {
            return view('backend.viewpages.hero.edit_view');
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
            'hi' => 'required',
            'sub_title' => 'required',
        ]);
        $path = public_path('upload/hero/');
        $image_name = null;
        if ($request->file('image')) {
//            dd($request->all());
            $image_file = $request->file('image');
            $image_name = time() . '.' . $image_file->getClientOriginalExtension();
            $image_file->move($path, $image_name);

        }
        $create=Hero::create([
            'title'=>$request->title,
            'hi'=>$request->hi,
            'sub_title'=>$request->sub_title,
            'image'=>$image_name,
        ]);
        if ($create) {
            Session::flash('alert-success', 'Record Added successfully!');
            return redirect( route('hero.index'));
        }
    }

    public function update(Request $request, $id)
    {
        $path = public_path('upload/hero/');

        $data = Hero::where('id', $id)->first();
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
                'title'=>$request->title,
                'hi'=>$request->hi,
                'sub_title'=>$request->sub_title,
                'image'=>$image_name,
            ]);
        }
        if ($res) {
            Session::flash('alert-success', 'Record updated successfully!');
            return redirect( route('hero.index'));
        } else {
            Session::flash('alert-warning', 'Something went wrong, please try again!');
            return redirect( route('hero.index'));

        }
    }

    public function destroy($id)
    {
        $res = Hero::find($id);

        if ($res) {
            $res->delete();
            Session::flash('alert-danger', 'Record deleted successfully!');
            return redirect( route('hero.index'));
        } else {
            Session::flash('alert-warning', 'something went wrong, please try again!');
            return redirect( route('hero.index'));

        }
    }
}
