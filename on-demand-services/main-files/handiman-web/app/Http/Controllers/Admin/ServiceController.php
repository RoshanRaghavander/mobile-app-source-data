<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Illuminate\Http\Request;
use App\Http\Helpers\Response;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Vendor\VendorService;
use App\Models\Vendor\VendorNotification;
use Illuminate\Support\Facades\Validator;

class ServiceController extends Controller
{
    public function index(){
        $page_title = __("All Services");
        $services = VendorService::orderBy('id','desc')->paginate(15);
        return view('admin.sections.services.index',compact('page_title','services'));
    }
    public function pending(){
        $page_title = __("Pending Service");
        $services = VendorService::where('status',2)->orderBy('id','desc')->paginate(15);
        return view('admin.sections.services.index',compact('page_title','services'));
    }
    public function canceled(){
        $page_title = __("Rejected Service");
        $services = VendorService::where('status',3)->orderBy('id','desc')->paginate(15);
        return view('admin.sections.services.index',compact('page_title','services'));
    }
    public function active(){
        $page_title = __("Active Service");
        $services = VendorService::where('status',1)->orderBy('id','desc')->paginate(15);
        return view('admin.sections.services.index',compact('page_title','services'));
    }


    public function serviceDetails($id){
        $data = VendorService::where('id',$id)->first();
        $page_title = __("Service details for").'  '.$data->trx_id;
        return view('admin.sections.services.service-details', compact(
            'page_title',
            'data',
        ));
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

        $setup_page = VendorService::findOrFail($id);

        if(!$setup_page) {
            $error = ['error' => ['Page record not found in our system']];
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


    public function update(Request $request)
    {
        $service = VendorService::find($request->target);
        if (!$service) {
            return back()->with(['error' => "Opps! Target Category not found"]);
        }

        $validator = Validator::make($request->all(), [
            'target'      => "required|integer",
            'recommended' => "required|integer",
            'trending'    => "required|integer",
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with("modal", "service-edit");
        }

        $validated = $validator->validate();

        try {
            $service->update($validated);
        } catch (Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__("service updated successfully!")]]);
    }


    public function delete(Request $request) {
        $validator = Validator::make($request->all(),[
            'target'        => 'required|string',
        ]);
        $validated = $validator->validate();
        $service = VendorService::where("id",$validated['target'])->first();

        try{
            $service->delete();
            $thumbnailPath = public_path('frontend/images/service/') . $service->thumbnail;
            if (file_exists($thumbnailPath)) {
                unlink($thumbnailPath);
            }
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Service deleted successfully')]]);
    }

    public function approved(Request $request){
        $validator = Validator::make($request->all(),[
            'id' => 'required|integer',
        ]);
        if($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        $data = VendorService::where('id', $request->id)->first();
        $up['status'] = 1;
        try{
            $approved = $data->fill($up)->save();

            if($approved){
                $vendor_notification_content = [
                    'title'         => __("Service"),
                    'message'       => __("A Service request approved by admin successful"),
                    'image'         => files_asset_path('profile-default'),
                ];
                VendorNotification::create([
                    'type'      => __("Service"),
                    'vendor_id'  =>  $data->vendor_id,
                    'message'   => $vendor_notification_content,
                ]);

                DB::commit();

               }
            return redirect()->back()->with(['success' => [__('Service Request Approved Successfully')]]);
        }catch(Exception $e){
            return back()->with(['error' => [__('Somethings went wrong')]]);
        }
    }

    public function rejected(Request $request){
        $validator = Validator::make($request->all(),[
            'id' => 'required|integer',
            'reject_reason' => 'required',
        ]);

        if($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = VendorService::where('id', $request->id)->first();
        $up['status'] = 3;
        $up['rejected_reason'] = $request->reject_reason;
        $approved = $data->fill($up)->save();

        try{
            if($approved){
                $vendor_notification_content = [
                    'title'         => __("Service"),
                    'message'       => "A Service request Rejected by admin, Your Service:'.$data->service_name.'",
                    'image'         => files_asset_path('profile-default'),
                ];
                VendorNotification::create([
                    'type'      => __("Service"),
                    'vendor_id'  =>  $data->vendor_id,
                    'message'   => $vendor_notification_content,
                ]);

             DB::commit();

            }
             return redirect()->back()->with(['success' => [__('Service Request Reject Successfully')]]);
         }catch(Exception $e){
             return back()->with(['error' => [$e->getMessage()]]);
         }
    }



}
