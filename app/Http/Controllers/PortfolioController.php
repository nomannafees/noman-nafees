<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $about = Portfolio::where('id', '!=', null);
        if($request->get('title')){
            $about->where('title','LIKE',"%".$request->name."%");
        }
        $datas = $about->orderBy('id','desc')->paginate(20);
        return view('backend.viewpages.portfolio.index', compact('datas'));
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
            'image' => 'required',
            'category' => 'required',
            'title' => 'required',
            'modal_title' => 'required',
            'modal_id' => 'required',
            'description' => 'required',
        ]);
        $path = public_path('upload/portfolio/');
        $image_name = null;
        if ($request->file('image')) {
            $image_file = $request->file('image');
            $image_name = time() . '.' . $image_file->getClientOriginalExtension();
            $image_file->move($path, $image_name);

        }
        $create=Portfolio::create([
            'category'=>$request->category,
            'title'=>$request->title,
            'modal_title'=>$request->modal_title,
            'description'=>$request->description,
            'modal_id'=>$request->modal_id,
            'image'=>$image_name,
        ]);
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
     * @param  \App\Models\Portfolio  $portfolio
     * @return \Illuminate\Http\Response
     */
    public function show(Portfolio $portfolio)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Portfolio  $portfolio
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $edit_data = Portfolio::find($id);
        if ($edit_data) {
            return view('backend.viewpages.portfolio.edit', compact('edit_data'));
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Portfolio  $portfolio
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $path = public_path('upload/portfolio/');

        $data = Portfolio::where('id', $id)->first();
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
                'category'=>$request->category,
                'title'=>$request->title,
                'modal_title'=>$request->modal_title,
                'description'=>$request->description,
                'modal_id'=>$request->modal_id,
                'image'=>$image_name,
            ]);
        }
        if ($res) {
            $response['status'] = true;
            $response['data'] = '<div class="alert alert-success"><i class="fa fa-refresh"></i> Record updated successfully!</div>';
            return response()->json($response, 200);
        } else {
            $response['status'] = false;
            $response['data'] = '<div class="alert alert-success">Something went wrong, please try again!</div>';
            return response()->json($response, 200);

        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Portfolio  $portfolio
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $res = Portfolio::find($id);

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
