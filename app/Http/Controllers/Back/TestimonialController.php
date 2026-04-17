<?php

namespace App\Http\Controllers\Back;

use App\{
    Models\Testimonial,
    Http\Controllers\Controller,
    Http\Requests\TestimonialRequest,
    Helpers\ImageHelper
};
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('back.testimonial.index',[
            'datas' => Testimonial::latest('id')->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('back.testimonial.create');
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
            'photo' => 'required|image',
            'name' => 'required|max:255',
            'designation' => 'required|max:255',
            'review' => 'required',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $input = $request->all();
        if ($file = $request->file('photo')) {
            $input['photo'] = ImageHelper::handleUploadedImage($file,'assets/images');
        }
        Testimonial::create($input);
        return redirect()->route('back.testimonial.index')->withSuccess(__('New Testimonial Added Successfully.'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Testimonial $testimonial)
    {
        return view('back.testimonial.edit',compact('testimonial'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Testimonial $testimonial)
    {
        $request->validate([
            'photo' => 'nullable|image',
            'name' => 'required|max:255',
            'designation' => 'required|max:255',
            'review' => 'required',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $input = $request->all();
        if ($file = $request->file('photo')) {
            $input['photo'] = ImageHelper::handleUpdatedImage($file,'assets/images',$testimonial,'photo');
        }
        $testimonial->update($input);
        return redirect()->route('back.testimonial.index')->withSuccess(__('Testimonial Updated Successfully.'));
    }

    /**
     * Change the status for editing the specified resource.
     *
     * @param  int  $id
     * @param  int  $status
     * @return \Illuminate\Http\Response
     */
    public function status($id,$status)
    {
        Testimonial::find($id)->update(['status' => $status]);
        return redirect()->route('back.testimonial.index')->withSuccess(__('Status Updated Successfully.'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Testimonial $testimonial)
    {
        ImageHelper::handleDeletedImage($testimonial,'photo','assets/images');
        $testimonial->delete();
        return redirect()->route('back.testimonial.index')->withSuccess(__('Testimonial Deleted Successfully.'));
    }
}
