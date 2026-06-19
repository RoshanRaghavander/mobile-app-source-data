<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Helpers\Response;
use App\Models\Admin\ServiceState;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class StateController extends Controller
{
    public function index(){
        $page_title = __("States");
        $services = ServiceState::orderBy('id','desc')->paginate(15);
        return view('admin.sections.state.index',compact('page_title','services'));
    }

   public function store(Request $request)
   {
       $validator = Validator::make($request->all(),[
           'name'              => "required|string|max:60",
       ]);

       if($validator->fails()) {
           return back()->withErrors($validator)->withInput()->with('modal','state-add');
       }

       $validated = $validator->validate();
       $validated['admin_id']      = auth()->user()->id;
       $validated['name']          = $validated['name'];
       $validated['slug']          = Str::slug($validated['name']);
       $validated['created_at']    = now();

       try{
           ServiceState::create($validated);
       }catch(Exception $e) {
           return back()->with(['error' => [__('Something went wrong! Please try again')]]);
       }
       return back()->with(['success' => [__('State created successfully!')]]);

   }

   public function statusUpdate(Request $request) {
    $validator = Validator::make($request->all(),[
        'status'                    => 'required|boolean',
        'data_target'               => 'required|string',
    ]);

    if ($validator->stopOnFirstFailure()->fails()) {
        $error = ['error' => $validator->errors()];
        return Response::error($error,null,400);
    }
    $validated = $validator->safe()->all();
    $id = $validated['data_target'];
    $setup_page = ServiceState::findOrFail($id);
    if(!$setup_page) {
        $error = ['error' => [__('Page record not found in our system')]];
        return Response::error($error,null,404);
    }
    try{
        $setup_page->update([
            'status' => ($validated['status'] == true) ? false : true,
        ]);
    }catch(Exception $e) {
        $error = ['error' => [__('Something went wrong! Please try again')]];
        return Response::error($error,null,500);
    }
    $success = ['success' => [__('State status updated successfully')]];
    return Response::success($success,null,200);
}




public function update(Request $request)
{
    $state = ServiceState::find($request->target);
    if (!$state) {
        return back()->with(['error' => __("Opps! Target State not found!")]);
    }
    $validator = Validator::make($request->all(), [
        'target'        => "required|integer",
        'edit_name'     => ["required", "string", "max:60"],
    ]);
    if ($validator->fails()) {
        return back()->withErrors($validator)->withInput()->with("modal", "state-edit");
    }
    $validated = $validator->validate();
    $validated['name'] = $validated['edit_name'];

    try {
        $state->update($validated);
    } catch (Exception $e) {
        return back()->with(['error' => [__('Something went wrong! Please try again')]]);
    }
    return back()->with(['success' => [__("State updated successfully!")]]);
}


public function delete(Request $request) {
    $validator = Validator::make($request->all(),[
        'target' => 'required|string',
    ]);
    $validated = $validator->validate();
    $category = ServiceState::where("id",$validated['target'])->first();

    try{
        $category->delete();
    }catch(Exception $e) {
        return back()->with(['error' => [__('Something went wrong! Please try again')]]);
    }
    return back()->with(['success' => [__('State deleted successfully!')]]);
}





}
