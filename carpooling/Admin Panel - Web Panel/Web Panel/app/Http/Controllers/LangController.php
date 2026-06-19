<?php
namespace App\Http\Controllers;
  
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
  
class LangController extends Controller
{
  
  	public function __construct()
    {
    
    }
   
    public function change(Request $request)
    {
        App::setLocale($request->lang);
        Session::put('localeLanguage', $request->lang);
        return redirect()->back();
    }
}