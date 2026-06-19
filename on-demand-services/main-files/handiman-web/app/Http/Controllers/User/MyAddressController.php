<?php

namespace App\Http\Controllers\User;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\MyAddress;
use Illuminate\Support\Facades\Validator;

class MyAddressController extends Controller
{
    public function index()    {
        $page_title = __("My Address");
        $my_address = MyAddress::auth()->get();
        return view('user.my-address',compact("page_title","my_address"));
    }


    public function edit(Request $request)
    {
        if ($request->ajax()) {
            $address = MyAddress::findOrFail($request->data_id);

            $address_type='
                <option value="Home" '.($address->address_type == 'Home' ? 'selected' : '').'>Home</option>
                <option value="Work" '.($address->address_type == 'Work' ? 'selected' : '').'>Work</option>
            ';

            return response()->json([
                'address'=>$address,
                'address_type' =>$address_type
            ]);
        }

    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'address'      => "required|string|max:100",
            'landmark'     => "nullable|string|max:100",
            'mobile'        => "required|string|max:15",
            'address_type' => "required|string|max:10",
            'google_map'   => "nullable|string|max:255",
        ]);

        if($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('modal','.address_add_modal');
        }

        $validated               = $validator->validate();
        $validated['user_id']    = auth()->user()->id;
        $validated['created_at'] = now();

        try{
             MyAddress::create($validated);

        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
        return back()->with(['success' => [__('Address Added successfully')]]);

    }

    public function update(Request $request)
    {
        $address = MyAddress::find($request->target);
        if (!$address) {
            return back()->with(['error' => __("Opps! Target State not found")]);
        }

        $validator = Validator::make($request->all(),[
            'address'  => "required|string|max:100",
            'landmark' => "nullable|string|max:100",
            'mobile' => "required|string|max:100",
            'address_type' => "required|string|max:10",
            'google_map' => "nullable|string|max:255",
        ]);

        $validated               = $validator->validate();
        $validated['mobile']    = $validated["mobile"];
        $validated['user_id']    = auth()->user()->id;
        $validated['updated_at'] = now();

        try {
            $address->update($validated);
        } catch (Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
        return back()->with(['success' => [__("Address updated successfully")]]);
    }


    public function delete(Request $request) {
        $validator = Validator::make($request->all(),[
            'target' => 'required|string',
        ]);
        $validated = $validator->validate();
        $category = MyAddress::where("id",$validated['target'])->first();

        try{
            $category->delete();
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Address deleted successfully')]]);
    }


}
