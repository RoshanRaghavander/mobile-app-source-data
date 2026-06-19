<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\ServiceCategory;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use App\Http\Helpers\Response;
use App\Models\Admin\ServiceFeesCharge;
use App\Models\Admin\ServiceState;
use App\Models\Admin\StateByCategory;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $page_title = __("All Category");
        $state = ServiceState::where('status',1)->orderBy('id','DESC')->get();
        $categories = ServiceCategory::orderBy('id','DESC')->paginate(15);
        return view('admin.sections.category.index',compact('page_title','state','categories'));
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

        $setup_page = ServiceCategory::findOrFail($id);

        if(!$setup_page) {
            $error = ['error' => [__('Page record not found in our system.')]];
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

        $success = ['success' => [__('Page status updated successfully!')]];

        return Response::success($success,null,200);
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
        $validator = Validator::make($request->all(),[
            'name'              => "required|string|max:1000",
            'image'         => 'required|image|mimes:png,jpg,jpeg,svg,webp',
            'state_id'      =>'required'
            ],[
                'state_id.required' => 'The State field must be checked'
            ]
        );

        if($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('modal','role-add');
        }

        $validated = $validator->validate();
        $validated['slug']          = Str::slug($validated['name']);
        $validated['admin_id']      = auth()->user()->id;
        $validated['created_at']    = now();
 
        $validated = Arr::except($validated,['state_id']);

        if($request->hasFile('image')) {
            $image = get_files_from_fileholder($request,'image');
            $upload = upload_files_from_path_dynamic($image,'category');
            $validated['image'] = $upload;
        }

        $category_id = ServiceCategory::create($validated)->id;

        try{
            $state = array();
            foreach($request->state_id as $stateId){
                $state['category_id']=$category_id;
                $state['state_id']=$stateId;
                StateByCategory::create($state);
            }

            ServiceFeesCharge::create([
                'category_id' => $category_id,
                'vendor_fixed_charge'=>10,
                'vendor_percent_charge'=>10,
                'user_fixed_charge'=>10,
                'user_percent_charge'=>10,
            ]);

        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Category created successfully!')]]);

    }



    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $category = ServiceCategory::find($request->target);
        if (!$category) {
            return back()->with(['error' => __("Opps! Target Category not found!")]);
        }

        $validator = Validator::make($request->all(), [
            'home'      => "required|integer",
            'target'    => "required|integer",
            'image'         => 'nullable|image|mimes:png,jpg,jpeg,svg,webp',
            'edit_name' => ["required", "string", "max:60"],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with("modal", "category-edit");
        }

        $validated = $validator->validate();
        $validated['name']          = $validated['edit_name'];
        $validated['slug']          = Str::slug($validated['edit_name']);
        $validated['admin_id']      = auth()->user()->id;
        $validated['updated_at']    = now();
        $validated = Arr::except($validated,['state_id']);

        if($request->hasFile('image')) {
            $image = get_files_from_fileholder($request,'image');
            $upload = upload_files_from_path_dynamic($image,'category',$category->image);
            $validated['image'] = $upload;

        }

        $category->update($validated);
        $category_id= $category->id;

        $cat_delete = StateByCategory::where('category_id',$category_id);
        $cat_delete->delete();
        try{
            $state = array();
            foreach($request->state_id ?? [] as $stateId){
                $state['category_id']=$category_id;
                $state['state_id']=$stateId;
                StateByCategory::create($state);
            }
        } catch (Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
        return back()->with(['success' => [__("Category updated successfully!")]]);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request) {
        $validator = Validator::make($request->all(),[
            'target'        => 'required|string',
        ]);
        $validated = $validator->validate();
        $category = ServiceCategory::where("id",$validated['target'])->first();

        try{
            $image_link = get_files_path('category') . '/' . $category->image;
            delete_file($image_link);
            $category->delete();
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
        return back()->with(['success' => [__('Category deleted successfully!')]]);
    }


}
