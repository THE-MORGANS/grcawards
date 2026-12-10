<?php

namespace App\Http\Controllers;

use App\Models\AwardProgram;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{

    public function UploadFile(){

        return view('contents.admin.imageUpload')
        ->with('awardProgram', AwardProgram::get());
}
    public function UploadFiles(Request $request){
        $request->validate([
            'images' => ['required', 'array'],
            'images.*' => ['mimes:jpg,jpeg,png,gif,webp', 'max:10240'],
            'award_program' => ['required', 'integer'],
        ]);

        foreach($request->file('images') as $images){
            $image_url = cloudinary()->upload($images->getRealPath(), [
                'folder' => 'grcfincrimeawards/gallery/'
            ])->getSecurePath();

      Gallery::create([
            'award_program_id' => $request->award_program,
            'path' => $image_url,
            'type' => 'image'

         ]);
}
return back()->with('success', count($request->file('images')) . ' image(s) uploaded.');
}

}