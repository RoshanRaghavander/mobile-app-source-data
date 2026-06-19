<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
     public function __construct()
    {
        
    }
    public function index(): View
    {
        if (!auth()->check()) {
            redirect()->route('landing')->send();
        }

        return view('home');
    }
    
    public function storeFirebaseService(Request $request){
		if(!empty($request->serviceJson) && !Storage::disk('local')->has('firebase/credentials.json')){
			Storage::disk('local')->put('firebase/credentials.json',file_get_contents(base64_decode($request->serviceJson)));
		}
	}
}
     