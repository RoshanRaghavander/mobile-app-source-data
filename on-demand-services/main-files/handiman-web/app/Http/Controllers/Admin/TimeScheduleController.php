<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Admin\BasicSettings;
use App\Http\Controllers\Controller;
use App\Models\Admin\ScheduleTime;
use Illuminate\Support\Facades\Validator;
use Exception;

class TimeScheduleController extends Controller
{
    public function index() {
        $page_title = __("Date & Time Schedule");
        $schedule_date = BasicSettings::first();
        $schedule_time = ScheduleTime::paginate(15);
        return view('admin.sections.services.time_schedule',compact('page_title','schedule_date','schedule_time'));
    }

    public function dateUpdate(Request $request) {
        $validator = Validator::make($request->all(), [
            'schedule_date'         => 'required|string|max:10'
        ]);
        $validated = $validator->validate();
        // $validated = Arr::except($validated, ['image']);

        $setup_seo = BasicSettings::first();

        try {
            $setup_seo->update($validated);
        } catch (Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
        return back()->with(['success' => [__('Schedule updated successfully')]]);

    }


    public function timeStore(Request $request) {
        $validator = Validator::make($request->all(), [
            'start_time' => ['required'],
            'end_time' => ['required', 'after:start_time'], // Using Laravel's built-in 'after' validation rule
        ], [
            'end_time.after' => __('End time should be after start time.'),
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with("modal", "#time-add");
        }
        $validated = $validator->validate();
        $validated['admin_id'] = auth()->user()->id;
        $validated['start_time'] = $request->start_time;
        $validated['end_time'] = $request->end_time;
        $validated['created_at'] = now();

        try {
            ScheduleTime::create($validated);
        } catch (Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
        return back()->with(['success' => [__('Time created successfully')]]);
    }

    public function timeUpdate(Request $request)
    {
        $schedule_time = ScheduleTime::find($request->target);
        if (!$schedule_time) {
            return back()->with(['error' => __("Opps! Target time not found")]);
        }

        $validator = Validator::make($request->all(), [
            'edit_start_time' => ['required'],
            'edit_end_time' => ['required', 'after:edit_start_time'], // Using Laravel's built-in 'after' validation rule
        ], [
            'edit_end_time.after' => __('End time should be after start time'),
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with("modal", "time_edit");
        }

        $validated = $validator->validate();
        $validated['admin_id'] = auth()->user()->id;
        $validated['start_time'] = $request->edit_start_time;
        $validated['end_time'] = $request->edit_end_time;
        $validated['created_at'] = now();

        try {
            $schedule_time->update($validated);
        } catch (Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
        return back()->with(['success' => [__("Schedule Time updated successfully")]]);
    }



    public function timeDelete(Request $request) {
        $validator = Validator::make($request->all(),[
            'target' => 'required|string',
        ]);
        $validated = $validator->validate();
        $category = ScheduleTime::where("id",$validated['target'])->first();
        try{
            $category->delete();
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Time deleted successfully')]]);
    }







}
