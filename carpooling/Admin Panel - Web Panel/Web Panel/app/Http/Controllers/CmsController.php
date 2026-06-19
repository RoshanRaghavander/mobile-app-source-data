<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CmsController extends Controller
{
    //
    public function index($slug)
    {
        return view('cms.index',['slug'=>$slug]);
    }
    public function privacypolicy()
    {
        return view('static.privacypolicy');
    }
	
	public function termsofuse()
    {
        return view('terms.terms');
    }
}
