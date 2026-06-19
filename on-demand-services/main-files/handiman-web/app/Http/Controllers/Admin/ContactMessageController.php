<?php

namespace App\Http\Controllers\Admin;

use App\Models\Contact;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Notifications\User\SendMail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;

class ContactMessageController extends Controller
{
    public function index() {
        $page_title = "Contact Message";
        $data = Contact::orderBy('id')->paginate();

        return view('admin.sections.contact-message.index',compact(
            'page_title',
            'data',
        ));
    }

    public function emailSend(Request $request){

        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'data_id'    => 'required',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:2000'
        ]);

       if($validator->fails()){
            return back()->withErrors($validator)->withInput()->with('modal', 'email-contact-user-modal');
       }
       $validated = $validator->validated();
       $contact = Contact::findOrFail($validated['data_id']);
       try {
            Notification::send($contact, new SendMail((object) $validated));
       } catch (\Throwable $th) {
            return back()->with(['error' => [__('Something Went Wrong! Please Try Again')]]);
       }

       return back()->with(['success' => [__('Email successfully sended')]]);

    }



    public function delete(Request $request){
        $request->validate([
            'target'    => 'required|string',
        ]);

        $subscriber = Contact::findOrFail($request->target);
        try {
            $subscriber->delete();
        } catch (\Throwable $th) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Contact Message delete successfully!')]]);
    }


}
