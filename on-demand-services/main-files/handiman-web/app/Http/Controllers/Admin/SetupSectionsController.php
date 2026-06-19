<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Admin\Blog;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Helpers\Response;
use App\Models\Admin\Language;
use App\Constants\LanguageConst;
use App\Models\Admin\CategoryBlog;
use App\Models\Admin\SiteSections;
use App\Constants\SiteSectionConst;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Validator;

class SetupSectionsController extends Controller
{
    protected $languages;

    public function __construct()
    {
        $this->languages = Language::whereNot('code',LanguageConst::NOT_REMOVABLE)->get();
    }

    /**
     * Register Sections with their slug
     * @param string $slug
     * @param string $type
     * @return string
     */
    public function section($slug,$type) {
        $sections = [
            'login-section'    => [
                'view'   => "loginView",
                'update' => "loginUpdate",
            ],
            'register-section'    => [
                'view'   => "registerView",
                'update' => "registerUpdate",
            ],

            'banner'    => [
                'view'      => "bannerView",
                'update'    => "bannerUpdate",
            ],
            'solutions'  => [
                'view'      => "solutionView",
                'update'    => "solutionUpdate",
                'itemStore'     => "solutionItemStore",
                'itemUpdate'    => "solutionItemUpdate",
                'itemDelete'    => "solutionItemDelete",
            ],
            'monitoring'  => [
                'view'      => "monitoringView",
                'update'    => "monitoringUpdate",
            ],
            'best-item'  => [
                'view'      => "bestItemView",
                'update'    => "bestItemUpdate",
            ],
            'latest-item'  => [
                'view'      => "latestItemView",
                'update'    => "latestItemUpdate",
            ],
            'faq'  => [
                'view'       => "faqView",
                'update'     => "faqUpdate",
                'itemStore'  => "faqItemStore",
                'itemUpdate' => "faqItemUpdate",
                'itemDelete' => "faqItemDelete",
            ],
            'how-to-work' => [
                'view'       => "howToWorkView",
                'update'     => "howToWorkUpdate",
                'itemStore'  => "howToWorkItemStore",
                'itemUpdate' => "howToWorkItemUpdate",
                'itemDelete' => "howToWorkItemDelete",
            ],
            'about' => [
                'view'       => "aboutView",
                'update'     => "aboutUpdate",
                'itemStore'  => "aboutItemStore",
                'itemUpdate' => "aboutItemUpdate",
                'itemDelete' => "aboutItemDelete",
            ],
            'contact'    => [
                'view'   => "contactView",
                'update' => "contactUpdate",
            ],
            'testimonials' => [
                'view'       => "testimonialsView",
                'update'     => "testimonialsUpdate",
                'itemStore'  => "testimonialsItemStore",
                'itemUpdate' => "testimonialsItemUpdate",
                'itemDelete' => "testimonialsItemDelete",
            ],
            'team' => [
                'view'       => "teamView",
                'update'     => "teamUpdate",
                'itemStore'  => "teamItemStore",
                'itemUpdate' => "teamItemUpdate",
                'itemDelete' => "teamItemDelete",
            ],
            'category-type' => [
                'view'       => "categoryView",
            ],
            'blog' => [
                'view'       => "blogView",
                'update'     => "blogUpdate",
            ],
            'vendor'  => [
                'view'       => "vendorView",
                'update'     => "vendorUpdate",
                'itemStore'  => "vendorItemStore",
                'itemUpdate' => "vendorItemUpdate",
                'itemDelete' => "vendorItemDelete",
            ],
            'vendor-app'    => [
                'view'      => "vendorAppView",
                'update'    => "vendorAppUpdate",
            ],
            'footer'  => [
                'view'       => "footerView",
                'update'     => "footerUpdate",
                'itemStore'  => "footerItemStore",
                'itemUpdate' => "footerItemUpdate",
                'itemDelete' => "footerItemDelete",
            ],

            'glance'  => [
                'view'          => "glanceView",
                'update'        => "glanceUpdate",
                'itemUpdate'    => "glanceItemUpdate",
            ],
            'intro'  => [
                'view'          => "introView",
                'update'        => "introUpdate",
            ],
            'authSection'  => [
                'view'          => "authView",
                'update'        => "authUpdate",
            ],
        ];

        if(!array_key_exists($slug,$sections)) abort(404);
        if(!isset($sections[$slug][$type])) abort(404);
        $next_step = $sections[$slug][$type];
        return $next_step;
    }

    /**
     * Method for getting specific step based on incomming request
     * @param string $slug
     * @return method
     */
    public function sectionView($slug) {
        $section = $this->section($slug,'view');
        return $this->$section($slug);
    }

    /**
     * Method for distribute store method for any section by using slug
     * @param string $slug
     * @param \Illuminate\Http\Request  $request
     * @return method
     */
    public function sectionItemStore(Request $request, $slug) {
        $section = $this->section($slug,'itemStore');
        return $this->$section($request,$slug);
    }

    /**
     * Method for distribute update method for any section by using slug
     * @param string $slug
     * @param \Illuminate\Http\Request  $request
     * @return method
     */
    public function sectionItemUpdate(Request $request, $slug) {
        $section = $this->section($slug,'itemUpdate');
        return $this->$section($request,$slug);
    }

    /**
     * Method for distribute delete method for any section by using slug
     * @param string $slug
     * @param \Illuminate\Http\Request  $request
     * @return method
     */
    public function sectionItemDelete(Request $request,$slug) {
        $section = $this->section($slug,'itemDelete');
        return $this->$section($request,$slug);
    }

    /**
     * Method for distribute update method for any section by using slug
     * @param string $slug
     * @param \Illuminate\Http\Request  $request
     * @return method
     */
    public function sectionUpdate(Request $request,$slug) {
        $section = $this->section($slug,'update');
        return $this->$section($request,$slug);
    }

    /**
     * Mehtod for show banner section page
     * @param string $slug
     * @return view
     */
    public function bannerView($slug) {
        $page_title = "Banner Section";
        $section_slug = Str::slug(SiteSectionConst::BANNER_SECTION);
        $data = SiteSections::getData($section_slug)->first();
        $languages = $this->languages;

        return view('admin.sections.setup-sections.banner-section',compact(
            'page_title',
            'data',
            'languages',
            'slug',
        ));
    }

    /**
     * Mehtod for update banner section information
     * @param string $slug
     * @param \Illuminate\Http\Request  $request
     */
    public function bannerUpdate(Request $request,$slug) {
        $basic_field_name = ['heading' => "required|string|max:100",'sub_heading' => "required|string|max:255",'button_name' => "required|string|max:50",'button_link' => "required|string|max:255"];

        $slug = Str::slug(SiteSectionConst::BANNER_SECTION);
        $section = SiteSections::where("key",$slug)->first();

        $data['image'] = $section->value->image ?? "";
        if($request->hasFile("image")) {
            $data['image']      = $this->imageValidate($request,"image",$section->value->image ?? null);
        }

        $data['language']  = $this->contentValidate($request,$basic_field_name);
        $update_data['value']  = $data;
        $update_data['key']    = $slug;

        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section updated successfully!')]]);
    }

    /**
     * Mehtod for show solutions section page
     * @param string $slug
     * @return view
     */
    public function solutionView($slug) {
        $page_title = "Solutions Section";
        $section_slug = Str::slug(SiteSectionConst::SOLUTIONS_SECTION);
        $data = SiteSections::getData($section_slug)->first();
        $languages = $this->languages;

        return view('admin.sections.setup-sections.solutions-section',compact(
            'page_title',
            'data',
            'languages',
            'slug',
        ));
    }

    /**
     * Mehtod for update solutions section information
     * @param string $slug
     * @param \Illuminate\Http\Request  $request
     */
    public function solutionUpdate(Request $request,$slug) {
        $basic_field_name = ['heading' => "required|string|max:100",'sub_heading' => "required|string|max:255"];

        $slug = Str::slug(SiteSectionConst::SOLUTIONS_SECTION);
        $section = SiteSections::where("key",$slug)->first();

        if($section != null) {
            $section_data = json_decode(json_encode($section->value),true);
        }else {
            $section_data = [];
        }

        $section_data['language']  = $this->contentValidate($request,$basic_field_name);

        $update_data['key']    = $slug;
        $update_data['value']  = $section_data;

        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section updated successfully!')]]);
    }

    /**
     * Mehtod for store solution item
     * @param string $slug
     * @param \Illuminate\Http\Request  $request
     */
    public function solutionItemStore(Request $request,$slug) {
        $basic_field_name = [
            'title'     => "required|string|max:255",
            'social_icon'   => "required|string|max:100",
            'link'          => "required|string|url|max:255",
        ];

        $language_wise_data = $this->contentValidate($request,$basic_field_name,"solution-add");
        if($language_wise_data instanceof RedirectResponse) return $language_wise_data;
        $slug = Str::slug(SiteSectionConst::SOLUTIONS_SECTION);
        $section = SiteSections::where("key",$slug)->first();

        if($section != null) {
            $section_data = json_decode(json_encode($section->value),true);
        }else {
            $section_data = [];
        }
        $unique_id = uniqid();

        $section_data['items'][$unique_id]['language'] = $language_wise_data;
        $section_data['items'][$unique_id]['id'] = $unique_id;
        $section_data['items'][$unique_id]['image'] = "";

        if($request->hasFile("image")) {
            $section_data['items'][$unique_id]['image'] = $this->imageValidate($request,"image",$section->value->items->image ?? null);
        }

        $update_data['key'] = $slug;
        $update_data['value']   = $section_data;

        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section item added successfully!')]]);
    }

    /**
     * Mehtod for update solution item
     * @param string $slug
     * @param \Illuminate\Http\Request  $request
     */
    public function solutionItemUpdate(Request $request,$slug) {
        $request->validate([
            'target'    => "required|string",
        ]);

        $basic_field_name = [
            'title_edit'     => "required|string|max:255",
            'social_icon_edit'   => "required|string|max:100",
            'link_edit'          => "required|string|url|max:255",
        ];

        $slug = Str::slug(SiteSectionConst::SOLUTIONS_SECTION);
        $section = SiteSections::getData($slug)->first();
        if(!$section) return back()->with(['error' => ['Section not found!']]);
        $section_values = json_decode(json_encode($section->value),true);
        if(!isset($section_values['items'])) return back()->with(['error' => [__('Section item not found!')]]);
        if(!array_key_exists($request->target,$section_values['items'])) return back()->with(['error' => ['Section item is invalid!']]);

        $request->merge(['old_image' => $section_values['items'][$request->target]['image'] ?? null]);

        $language_wise_data = $this->contentValidate($request,$basic_field_name,"solution-edit");
        if($language_wise_data instanceof RedirectResponse) return $language_wise_data;

        $language_wise_data = array_map(function($language) {
            return replace_array_key($language,"_edit");
        },$language_wise_data);

        $section_values['items'][$request->target]['language'] = $language_wise_data;

        if($request->hasFile("image")) {
            $section_values['items'][$request->target]['image']    = $this->imageValidate($request,"image",$section_values['items'][$request->target]['image'] ?? null);
        }

        try{
            $section->update([
                'value' => $section_values,
            ]);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Information updated successfully!')]]);
    }

    /**
     * Mehtod for delete solution item
     * @param string $slug
     * @param \Illuminate\Http\Request  $request
     */
    public function solutionItemDelete(Request $request,$slug) {
        $request->validate([
            'target'    => 'required|string',
        ]);
        $slug = Str::slug(SiteSectionConst::SOLUTIONS_SECTION);
        $section = SiteSections::getData($slug)->first();
        if(!$section) return back()->with(['error' => ['Section not found!']]);
        $section_values = json_decode(json_encode($section->value),true);
        if(!isset($section_values['items'])) return back()->with(['error' => [__('Section item not found!')]]);
        if(!array_key_exists($request->target,$section_values['items'])) return back()->with(['error' => ['Section item is invalid!']]);

        try{
            $image_link = get_files_path('site-section') . '/' . $section_values['items'][$request->target]['image'];
            unset($section_values['items'][$request->target]);
            delete_file($image_link);
            $section->update([
                'value'     => $section_values,
            ]);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section item delete successfully!')]]);
    }

    /**
     * Method for getting specific step based on incomming request
     * @param string $slug
     * @return method
     */
    public function monitoringView($slug) {
        $page_title = "Monitoring Section";
        $section_slug = Str::slug(SiteSectionConst::MONITORING_SECTION);
        $data = SiteSections::getData($section_slug)->first();
        $languages = $this->languages;

        return view('admin.sections.setup-sections.monitoring-section',compact(
            'page_title',
            'data',
            'languages',
            'slug',
        ));
    }

    /**
     * Mehtod for update monitoring section information
     * @param string $slug
     * @param \Illuminate\Http\Request  $request
     */
    public function monitoringUpdate(Request $request,$slug) {
        $basic_field_name = ['heading' => "required|string|max:100",'sub_heading' => "required|string|max:255",'button_name' => "required|string|max:50",'button_link' => "required|string|url|max:255", 'desc' => "required|string|max:2000"];

        $slug = Str::slug(SiteSectionConst::MONITORING_SECTION);
        $section = SiteSections::where("key",$slug)->first();
        if($request->hasFile("image")) {
            $data['image']      = $this->imageValidate($request,"image",$section->value->image ?? null);
        }

        $data['language']  = $this->contentValidate($request,$basic_field_name);
        $update_data['value']  = $data;
        $update_data['key']    = $slug;

        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section updated successfully!')]]);
    }

    /**
     * Method for getting specific step based on incomming request
     * @param string $slug
     * @return method
     */
    public function bestItemView($slug) {
        $page_title = "Best Item Section";
        $section_slug = Str::slug(SiteSectionConst::BEST_ITEM_SECTION);
        $data = SiteSections::getData($section_slug)->first();
        $languages = $this->languages;

        return view('admin.sections.setup-sections.best-item-section',compact(
            'page_title',
            'data',
            'languages',
            'slug',
        ));
    }

    /**
     * Mehtod for update best item section information
     * @param string $slug
     * @param \Illuminate\Http\Request  $request
     */
    public function bestItemUpdate(Request $request,$slug) {
        $basic_field_name = ['heading' => "required|string|max:100",'sub_heading' => "required|string|max:255"];

        $slug = Str::slug(SiteSectionConst::BEST_ITEM_SECTION);
        $section = SiteSections::where("key",$slug)->first();

        $data['language']  = $this->contentValidate($request,$basic_field_name);
        $update_data['value']  = $data;
        $update_data['key']    = $slug;

        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section updated successfully!')]]);
    }

    /**
     * Method for getting specific step based on incomming request
     * @param string $slug
     * @return method
     */
    public function latestItemView($slug) {
        $page_title = "Latest Item Section";
        $section_slug = Str::slug(SiteSectionConst::LATEST_ITEM_SECTION);
        $data = SiteSections::getData($section_slug)->first();
        $languages = $this->languages;

        return view('admin.sections.setup-sections.latest-item-section',compact(
            'page_title',
            'data',
            'languages',
            'slug',
        ));
    }

    /**
     * Mehtod for update best section information
     * @param string $slug
     * @param \Illuminate\Http\Request  $request
     */
    public function latestItemUpdate(Request $request,$slug) {
        $basic_field_name = ['heading' => "required|string|max:100",'sub_heading' => "required|string|max:255"];

        $slug = Str::slug(SiteSectionConst::LATEST_ITEM_SECTION);
        $section = SiteSections::where("key",$slug)->first();

        $data['language']  = $this->contentValidate($request,$basic_field_name);
        $update_data['value']  = $data;
        $update_data['key']    = $slug;

        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section updated successfully!')]]);
    }







       //========================LOGIN SECTION  Section Start============================

    public function loginView($slug) {
        $page_title = "Login Section";
        $section_slug = Str::slug(SiteSectionConst::LOGIN_SECTION);
        $data = SiteSections::getData($section_slug)->first();
        $languages = $this->languages;

        return view('admin.sections.setup-sections.login-section',compact(
            'page_title',
            'data',
            'languages',
            'slug',
        ));
    }
    public function loginUpdate(Request $request,$slug) {

        $basic_field_name = [
            'user_heading' => "required|string|max:100",
            'vendor_heading' => "required|string|max:100",
            'user_sub_heading' => "required|string",
            'vendor_sub_heading' => "required|string",
        ];

        $slug = Str::slug(SiteSectionConst::LOGIN_SECTION);
        $section = SiteSections::where("key",$slug)->first();

        $data['user_image'] = $section->value->user_image ?? "";
        if($request->hasFile("user_image")) {
            $data['user_image']      = $this->imageValidate($request,"user_image",$section->value->user_image ?? null);
        }
        $data['vendor_image'] = $section->value->vendor_image ?? "";
        if($request->hasFile("vendor_image")) {
            $data['vendor_image']     = $this->imageValidate($request,"vendor_image",$section->value->vendor_image ?? null);
        }


        $data['language']  = $this->contentValidate($request,$basic_field_name);

        $update_data['key']    = $slug;
        $update_data['value']  = $data;

        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section Updated Successfully!')]]);
    }
    //========================LOGIN SECTION  Section End============================

    //========================REGISTER SECTION  Section Start============================
    public function registerView($slug) {
        $page_title = "Register Section";
        $section_slug = Str::slug(SiteSectionConst::REGISTER_SECTION);
        $data = SiteSections::getData($section_slug)->first();
        $languages = $this->languages;

        return view('admin.sections.setup-sections.register-section',compact(
            'page_title',
            'data',
            'languages',
            'slug',
        ));
    }
    public function registerUpdate(Request $request,$slug) {

        $basic_field_name = [
            'user_heading' => "required|string|max:100",
            'vendor_heading' => "required|string|max:100",
            'user_sub_heading' => "required|string",
            'vendor_sub_heading' => "required|string",
        ];

        $slug = Str::slug(SiteSectionConst::REGISTER_SECTION);
        $section = SiteSections::where("key",$slug)->first();

        $data['user_image'] = $section->value->user_image ?? "";
        if($request->hasFile("user_image")) {
            $data['user_image']      = $this->imageValidate($request,"user_image",$section->value->user_image ?? null);
        }
        $data['vendor_image'] = $section->value->vendor_image ?? "";
        if($request->hasFile("vendor_image")) {
            $data['vendor_image']     = $this->imageValidate($request,"vendor_image",$section->value->vendor_image ?? null);
        }


        $data['language']  = $this->contentValidate($request,$basic_field_name);

        $update_data['key']    = $slug;
        $update_data['value']  = $data;

        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section Updated Successfully!')]]);
    }
    //========================REGISTER SECTION  Section End============================



    /**
     * this method for FAQ view
     */
     //======================= Faq  Section Start=======================

    public function faqView($slug) {
        $page_title = __("FAQ Section");
        $section_slug = Str::slug(SiteSectionConst::FAQ_SECTION);
        $data = SiteSections::getData($section_slug)->first();
        $languages = $this->languages;

        return view('admin.sections.setup-sections.faq-section',compact(
            'page_title',
            'data',
            'languages',
            'slug',
        ));
    }


    public function  faqUpdate(Request $request,$slug) {
        $basic_field_name = [
            'title' => "required|string|max:100",
            'heading'      => "required|string|max:100",
            'sub_heading'  => "required|string|max:1000",
        ];
        $slug = Str::slug(SiteSectionConst::FAQ_SECTION);
        $section = SiteSections::where("key",$slug)->first();
        if($section != null) {
            $data = json_decode(json_encode($section->value),true);
        }else {
            $data = [];
        }
        $data['language']  = $this->contentValidate($request,$basic_field_name);

        $update_data['key']    = $slug;
        $update_data['value']  = $data;

        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section Updated Successfully!')]]);
    }


    public function faqItemStore(Request $request,$slug) {

        $basic_field_name = [
            'question' => "required|string|max:100",
            'answer'   => "required|string|max:400",
        ];

        $language_wise_data = $this->contentValidate($request,$basic_field_name,"faq-add");
        if($language_wise_data instanceof RedirectResponse) return $language_wise_data;
        $slug = Str::slug(SiteSectionConst::FAQ_SECTION);
        $section = SiteSections::where("key",$slug)->first();

        if($section != null) {
            $section_data = json_decode(json_encode($section->value),true);
        }else {
            $section_data = [];
        }
        $unique_id = uniqid();
        $section_data['items'][$unique_id]['language'] = $language_wise_data;
        $section_data['items'][$unique_id]['id'] = $unique_id;

        $update_data['key'] = $slug;
        $update_data['value']   = $section_data;

        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section Item Added Successfully!')]]);
    }


    public function faqItemUpdate(Request $request,$slug) {

        $request->validate([
            'target'    => "required|string",
        ]);

        $basic_field_name = [
            'question_edit'     => "required|string|max:100",
            'answer_edit'   => "required|string|max:450",
        ];

        $slug = Str::slug(SiteSectionConst::FAQ_SECTION);
        $section = SiteSections::getData($slug)->first();
        if(!$section) return back()->with(['error' => ['Section not found!']]);
        $section_values = json_decode(json_encode($section->value),true);

        if(!isset($section_values['items'])) return back()->with(['error' => [__('Section item not found!')]]);
        if(!array_key_exists($request->target,$section_values['items'])) return back()->with(['error' => ['Section item is invalid!']]);

        $language_wise_data = $this->contentValidate($request,$basic_field_name,"faq-edit");
        if($language_wise_data instanceof RedirectResponse) return $language_wise_data;

        $language_wise_data = array_map(function($language) {
            return replace_array_key($language,"_edit");
        },$language_wise_data);


        $section_values['items'][$request->target]['language'] = $language_wise_data;

        try{
            $section->update([
                'value' => $section_values,
            ]);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Information Updated Successfully!')]]);
    }

    public function faqItemDelete(Request $request,$slug) {
        $request->validate([
            'target'    => 'required|string',
        ]);
        $slug = Str::slug(SiteSectionConst::FAQ_SECTION);
        $section = SiteSections::getData($slug)->first();
        if(!$section) return back()->with(['error' => ['Section not found!']]);
        $section_values = json_decode(json_encode($section->value),true);
        if(!isset($section_values['items'])) return back()->with(['error' => [__('Section item not found!')]]);
        if(!array_key_exists($request->target,$section_values['items'])) return back()->with(['error' => ['Section item is invalid!']]);
        try{
            unset($section_values['items'][$request->target]);
            $section->update([
                'value'     => $section_values,
            ]);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section item delete successfully!')]]);
    }



     //=======================End Faq  Section Start=======================



     //======================= How To Work View Section Start=======================

     public function howToWorkView($slug) {
        $page_title = __("How To Work Section");
        $section_slug = Str::slug(SiteSectionConst::HOW_TO_WORK_SECTION);
        $data = SiteSections::getData($section_slug)->first();
        $languages = $this->languages;

        return view('admin.sections.setup-sections.how-to-work',compact(
            'page_title',
            'data',
            'languages',
            'slug',
        ));
    }


    public function  howToWorkUpdate(Request $request,$slug) {
        $basic_field_name = [
            'title'        => "required|string|max:100",
            'heading'      => "required|string|max:100",
            'sub_heading'  => "required|string|max:1000",
        ];
        $slug = Str::slug(SiteSectionConst::HOW_TO_WORK_SECTION);
        $section = SiteSections::where("key",$slug)->first();
        if($section != null) {
            $data = json_decode(json_encode($section->value),true);
        }else {
            $data = [];
        }
        $data['language']  = $this->contentValidate($request,$basic_field_name);

        $update_data['key']    = $slug;
        $update_data['value']  = $data;

        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section Updated Successfully!')]]);
    }


    public function howToWorkItemStore(Request $request,$slug) {

        $basic_field_name = [
            'icon'   => "required|string|max:100",
            'how_to_title' => "required|string|max:200",
            'details'   => "required|string|max:400",
        ];
        $language_wise_data = $this->contentValidate($request,$basic_field_name,"how-to-work-add");

        if($language_wise_data instanceof RedirectResponse) return $language_wise_data;
        $slug = Str::slug(SiteSectionConst::HOW_TO_WORK_SECTION);
        $section = SiteSections::where("key",$slug)->first();

        if($section != null) {
            $section_data = json_decode(json_encode($section->value),true);
        }else {
            $section_data = [];
        }
        $unique_id = uniqid();
        $section_data['items'][$unique_id]['language'] = $language_wise_data;
        $section_data['items'][$unique_id]['id'] = $unique_id;

        $update_data['key'] = $slug;
        $update_data['value']   = $section_data;

        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section Item Added Successfully!')]]);
    }




    public function howToWorkItemUpdate(Request $request,$slug) {

        $request->validate([
            'target'    => "required|string",
        ]);

        $basic_field_name = [
            'icon_edit'   => "required|string|max:100",
            'how_to_title_edit' => "required|string|max:200",
            'details_edit'   => "required|string|max:400",
        ];

        $slug = Str::slug(SiteSectionConst::HOW_TO_WORK_SECTION);
        $section = SiteSections::getData($slug)->first();
        if(!$section) return back()->with(['error' => ['Section not found!']]);
        $section_values = json_decode(json_encode($section->value),true);

        if(!isset($section_values['items'])) return back()->with(['error' => [__('Section item not found!')]]);
        if(!array_key_exists($request->target,$section_values['items'])) return back()->with(['error' => ['Section item is invalid!']]);

        $language_wise_data = $this->contentValidate($request,$basic_field_name,"how-to-work-edit");
        if($language_wise_data instanceof RedirectResponse) return $language_wise_data;

        $language_wise_data = array_map(function($language) {
            return replace_array_key($language,"_edit");
        },$language_wise_data);


        $section_values['items'][$request->target]['language'] = $language_wise_data;

        try{
            $section->update([
                'value' => $section_values,
            ]);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something Went Wrong! Please Try Again')]]);
        }

        return back()->with(['success' => [__('Information Updated Successfully!')]]);
    }


    public function howToWorkItemDelete(Request $request,$slug) {
        $request->validate([
            'target'    => 'required|string',
        ]);
        $slug = Str::slug(SiteSectionConst::HOW_TO_WORK_SECTION);
        $section = SiteSections::getData($slug)->first();
        if(!$section) return back()->with(['error' => ['Section not found!']]);
        $section_values = json_decode(json_encode($section->value),true);
        if(!isset($section_values['items'])) return back()->with(['error' => [__('Section item not found!')]]);
        if(!array_key_exists($request->target,$section_values['items'])) return back()->with(['error' => ['Section item is invalid!']]);
        try{
            unset($section_values['items'][$request->target]);
            $section->update([
                'value'     => $section_values,
            ]);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section item delete successfully!')]]);
    }




     //======================= End How To Work View Section Start=======================


     //=======================  About Section  =======================

     public function aboutView($slug) {
        $page_title = "About Section";
        $section_slug = Str::slug(SiteSectionConst::ABOUT_SECTION);
        $data = SiteSections::getData($section_slug)->first();
        $languages = $this->languages;

        return view('admin.sections.setup-sections.about',compact(
            'page_title',
            'data',
            'languages',
            'slug',
        ));
    }



    public function  aboutUpdate(Request $request,$slug) {

        $validator = Validator::make($request->all(),[
            'service_providers' => 'required|string|max:255',
            'order_served'      => 'required|string|max:255',
            'happy_clients'      => 'required|string|max:255',
        ]);

        if($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('modal','category-add');
        }
        $validated = $validator->validate();

        $basic_field_name = [
            'title'        => "required|string|max:100",
            'heading'      => "required|string|max:100",
            'sub_heading'  => "required|string|max:1000",
        ];

        $slug = Str::slug(SiteSectionConst::ABOUT_SECTION);
        $section = SiteSections::where("key",$slug)->first();
        if($section != null) {
            $data = json_decode(json_encode($section->value),true);
        }else {
            $data = [];
        }
        $data['language']  = $this->contentValidate($request,$basic_field_name);

        $update_data['key']    = $slug;

        if($request->hasFile("image")) {
            $data['image']      = $this->imageValidate($request,"image",$section->value->image ?? null);
        }

        $data['service_providers']   = $validated['service_providers'];
        $data['order_served']   = $validated['order_served'];
        $data['happy_clients']   = $validated['happy_clients'];

        $update_data['value']  = $data;



        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section Updated Successfully!')]]);
    }


    public function aboutItemStore(Request $request,$slug) {

        $basic_field_name = [
            'title' => "required|string|max:200",
        ];
        $language_wise_data = $this->contentValidate($request,$basic_field_name,"add-item");

        if($language_wise_data instanceof RedirectResponse) return $language_wise_data;
        $slug = Str::slug(SiteSectionConst::ABOUT_SECTION);
        $section = SiteSections::where("key",$slug)->first();

        if($section != null) {
            $section_data = json_decode(json_encode($section->value),true);
        }else {
            $section_data = [];
        }
        $unique_id = uniqid();
        $section_data['items'][$unique_id]['language'] = $language_wise_data;
        $section_data['items'][$unique_id]['id'] = $unique_id;

        $update_data['key'] = $slug;
        $update_data['value']   = $section_data;

        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section Item Added Successfully!')]]);
    }



    public function aboutItemUpdate(Request $request,$slug) {

        $request->validate([
            'target'    => "required|string",
        ]);

        $basic_field_name = [
            'icon_edit'   => "required|string|max:100",
            'title_edit' => "required|string|max:200",
            'details_edit'   => "required|string|max:400",
        ];

        $slug = Str::slug(SiteSectionConst::ABOUT_SECTION);
        $section = SiteSections::getData($slug)->first();
        if(!$section) return back()->with(['error' => ['Section not found!']]);
        $section_values = json_decode(json_encode($section->value),true);

        if(!isset($section_values['items'])) return back()->with(['error' => [__('Section item not found!')]]);
        if(!array_key_exists($request->target,$section_values['items'])) return back()->with(['error' => ['Section item is invalid!']]);

        $language_wise_data = $this->contentValidate($request,$basic_field_name,"edit-item");
        if($language_wise_data instanceof RedirectResponse) return $language_wise_data;

        $language_wise_data = array_map(function($language) {
            return replace_array_key($language,"_edit");
        },$language_wise_data);


        $section_values['items'][$request->target]['language'] = $language_wise_data;

        try{
            $section->update([
                'value' => $section_values,
            ]);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Information Updated Successfully!')]]);
    }


    public function aboutItemDelete(Request $request,$slug) {
        $request->validate([
            'target'    => 'required|string',
        ]);
        $slug = Str::slug(SiteSectionConst::ABOUT_SECTION);
        $section = SiteSections::getData($slug)->first();
        if(!$section) return back()->with(['error' => ['Section not found!']]);
        $section_values = json_decode(json_encode($section->value),true);
        if(!isset($section_values['items'])) return back()->with(['error' => [__('Section item not found!')]]);
        if(!array_key_exists($request->target,$section_values['items'])) return back()->with(['error' => ['Section item is invalid!']]);
        try{
            unset($section_values['items'][$request->target]);
            $section->update([
                'value'     => $section_values,
            ]);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section item delete successfully!')]]);
    }


     //=======================  End About Section  =======================



     //=======================  Contact About Section start  =======================
     public function contactView($slug) {
        $page_title = "Contact Section";
        $section_slug = Str::slug(SiteSectionConst::CONTACT_SECTION);
        $data = SiteSections::getData($section_slug)->first();
        $languages = $this->languages;

        return view('admin.sections.setup-sections.contact-section',compact(
            'page_title',
            'data',
            'languages',
            'slug',
        ));
    }


    public function contactUpdate(Request $request,$slug) {


        $validator = Validator::make($request->all(), [
            'embed_map' => 'required|string'
        ]);

        if($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validate();

        $basic_field_name = [
            'title'       => "required|string|max:100",
            'heading'     => "required|string|max:100",
            'heading_two'     => "required|string|max:100",
            'sub_heading' => "required|string|max:450",
            'sub_heading_two' => "required|string|max:450",
            'address'     => "required|string|max:450",
            'phone'       => "required|string",
            'email'       => "required|string|max:100",
        ];

        $slug = Str::slug(SiteSectionConst::CONTACT_SECTION);
        $section = SiteSections::where("key",$slug)->first();
        $data['language']  = $this->contentValidate($request,$basic_field_name);
        $data['embed_map'] = $validated['embed_map'];
        $update_data['key']    = $slug;
        $update_data['value']  = $data;

        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section Updated Successfully!')]]);
    }


     //======================= start testimonials Section  =======================

     public function testimonialsView($slug) {
        $page_title = __("Testimonials Section");
        $section_slug = Str::slug(SiteSectionConst::TESTIMONIALS_SECTION);
        $data = SiteSections::getData($section_slug)->first();
        $languages = $this->languages;

        return view('admin.sections.setup-sections.testimonials',compact(
            'page_title',
            'data',
            'languages',
            'slug',
        ));
    }


    public function  testimonialsUpdate(Request $request,$slug) {

        $basic_field_name = [
            'title'        => "required|string|max:100",
            'heading'      => "required|string|max:100",
            'sub_heading'  => "required|string|max:1000",
        ];

        $slug = Str::slug(SiteSectionConst::TESTIMONIALS_SECTION);
        $section = SiteSections::where("key",$slug)->first();
        if($section != null) {
            $data = json_decode(json_encode($section->value),true);
        }else {
            $data = [];
        }
        $data['language']  = $this->contentValidate($request,$basic_field_name);

        $update_data['key']    = $slug;

        $update_data['value']  = $data;



        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section Updated Successfully!')]]);
    }

    public function testimonialsItemStore(Request $request,$slug) {

        $basic_field_name = [
            'name' => "required|string|max:200",
            'testimonials_title' => "required|string|max:500",
            'details' => "required|string|max:1000",
            'star' => "required|string|max:50",
        ];

        $language_wise_data = $this->contentValidate($request,$basic_field_name,"add-item");

        if($language_wise_data instanceof RedirectResponse) return $language_wise_data;
        $slug = Str::slug(SiteSectionConst::TESTIMONIALS_SECTION);
        $section = SiteSections::where("key",$slug)->first();

        if($section != null) {
            $section_data = json_decode(json_encode($section->value),true);
        }else {
            $section_data = [];
        }
        $unique_id = uniqid();
        $section_data['items'][$unique_id]['language'] = $language_wise_data;
        $section_data['items'][$unique_id]['id'] = $unique_id;
        $section_data['items'][$unique_id]['image'] = "";
        $section_data['items'][$unique_id]['date'] = now();

        if($request->hasFile("image")) {
            $section_data['items'][$unique_id]['image'] = $this->imageValidate($request,"image",$section->value->items->image ?? null);
        }

        $update_data['key'] = $slug;
        $update_data['value']   = $section_data;

        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }
        return back()->with(['success' => [__('Section Item Added Successfully!')]]);
    }


    public function testimonialsItemUpdate(Request $request,$slug) {

        $request->validate([
            'target'    => "required|string",
        ]);


        $basic_field_name = [
            'name_edit' => "required|string|max:200",
            'testimonials_title_edit' => "required|string|max:200",
            'details_edit' => "required|string|max:400",
            'star_edit' => "required|string|max:200",
        ];

        $slug = Str::slug(SiteSectionConst::TESTIMONIALS_SECTION);
        $section = SiteSections::getData($slug)->first();
        if(!$section) return back()->with(['error' => ['Section not found!']]);
        $section_values = json_decode(json_encode($section->value),true);
        if(!isset($section_values['items'])) return back()->with(['error' => [__('Section item not found!')]]);
        if(!array_key_exists($request->target,$section_values['items'])) return back()->with(['error' => ['Section item is invalid!']]);

        $request->merge(['old_image' => $section_values['items'][$request->target]['image'] ?? null]);

        $language_wise_data = $this->contentValidate($request,$basic_field_name,"edit-item");
        if($language_wise_data instanceof RedirectResponse) return $language_wise_data;

        $language_wise_data = array_map(function($language) {
            return replace_array_key($language,"_edit");
        },$language_wise_data);

        $section_values['items'][$request->target]['language'] = $language_wise_data;
        // $section_values['items'][$request->target]['star_edit'] = $request->star_edit;

        if($request->hasFile("image")) {
            $section_values['items'][$request->target]['image']    = $this->imageValidate($request,"image",$section_values['items'][$request->target]['image'] ?? null);
        }

        try{
            $section->update([
                'value' => $section_values,
            ]);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Information updated successfully!')]]);
    }

    public function testimonialsItemDelete(Request $request,$slug) {
        $request->validate([
            'target'    => 'required|string',
        ]);
        $slug = Str::slug(SiteSectionConst::TESTIMONIALS_SECTION);
        $section = SiteSections::getData($slug)->first();
        if(!$section) return back()->with(['error' => ['Section not found!']]);
        $section_values = json_decode(json_encode($section->value),true);
        if(!isset($section_values['items'])) return back()->with(['error' => [__('Section item not found!')]]);
        if(!array_key_exists($request->target,$section_values['items'])) return back()->with(['error' => ['Section item is invalid!']]);

        try{
            $image_link = get_files_path('site-section') . '/' . $section_values['items'][$request->target]['image'];
            unset($section_values['items'][$request->target]);
            delete_file($image_link);
            $section->update([
                'value'     => $section_values,
            ]);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section item delete successfully!')]]);
    }


     //=======================  End testimonials Section  =======================




     //=======================  Start Team Section  =======================


     public function teamView($slug) {
        $page_title = "Team Section";
        $section_slug = Str::slug(SiteSectionConst::TEAM_SECTION);
        $data = SiteSections::getData($section_slug)->first();
        $languages = $this->languages;

        return view('admin.sections.setup-sections.team-section',compact(
            'page_title',
            'data',
            'languages',
            'slug',
        ));
    }


    public function teamUpdate(Request $request,$slug) {

        $basic_field_name = [
            'title'        => "required|string|max:300",
            'heading'      => "required|string|max:500",
            'sub_heading'  => "required|string|max:1000",
        ];

        $slug = Str::slug(SiteSectionConst::TEAM_SECTION);
        $section = SiteSections::where("key",$slug)->first();
        if($section != null) {
            $data = json_decode(json_encode($section->value),true);
        }else {
            $data = [];
        }
        $data['language']  = $this->contentValidate($request,$basic_field_name);

        $update_data['key']    = $slug;

        $update_data['value']  = $data;



        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section Updated Successfully!')]]);
    }



    public function teamItemStore(Request $request, $slug)
    {
        $validator = Validator::make($request->all(), [
            'icon'              => "required|array",
            'icon.*'            => "required|string|max:200",
            'link'              => "required|array",
            'link.*'            => "required|string|url|max:255",
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('modal', 'add-item');
        }
        $validated = $validator->validate();
        $basic_field_name = [
            'name'   => "required|string|max:100",
            'team_title'   => "required|string|max:200",
        ];

        $language_wise_data = $this->contentValidate($request, $basic_field_name, "teamItem-add");


        if ($language_wise_data instanceof RedirectResponse) return $language_wise_data;
        $slug = Str::slug(SiteSectionConst::TEAM_SECTION);
        $section = SiteSections::where("key", $slug)->first();

        if ($section != null) {
            $section_data = json_decode(json_encode($section->value), true);
        } else {
            $section_data = [];
        }
        $unique_id = uniqid();

        $section_data['items'][$unique_id]['language'] = $language_wise_data;
        $section_data['items'][$unique_id]['id'] = $unique_id;
        $section_data['items'][$unique_id]['image'] = "";

        $social_links = [];
        foreach ($validated['icon'] as $key => $icon) {
            $social_links[] = [
                'icon'          => $icon,
                'link'          => $validated['link'][$key] ?? "",
            ];
        }
        $section_data['items'][$unique_id]['social_links']    = $social_links;

        if ($request->hasFile("image")) {
            $section_data['items'][$unique_id]['image'] = $this->imageValidate($request, "image", $section->value->items->image ?? null);
        }

        $update_data['key'] = $slug;
        $update_data['value']   = $section_data;
        try {
            SiteSections::updateOrCreate(['key' => $slug], $update_data);
        } catch (Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => ['Item added successfully!']]);
    }



    public function teamItemUpdate(Request $request, $slug)
    {
        $request->validate([
            'target'    => "required|string",
        ]);
        $validator = Validator::make($request->all(), [
            'icon'              => "required|array",
            'icon.*'            => "required|string|max:200",
            'link'              => "required|array",
            'link.*'            => "required|string|url|max:255",
        ]);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('modal', 'teamItem-edit');
        }
        $validated = $validator->validate();

        $basic_field_name = [
            'name_edit' => "required|string|max:100",
            'team_title_edit' => "required|string|max:200",

        ];

        $slug = Str::slug(SiteSectionConst::TEAM_SECTION);
        $section = SiteSections::getData($slug)->first();
        if (!$section) return back()->with(['error' => ['Section not found!']]);
        $section_values = json_decode(json_encode($section->value), true);

        if (!isset($section_values['items'])) return back()->with(['error' => ['Team item not found!']]);
        if (!array_key_exists($request->target, $section_values['items'])) return back()->with(['error' => ['Team item is invalid!']]);

        $request->merge(['old_image' => $section_values['items'][$request->target]['image'] ?? null]);

        $language_wise_data = $this->contentValidate($request, $basic_field_name, "teamItem-edit");
        if ($language_wise_data instanceof RedirectResponse) return $language_wise_data;

        $language_wise_data = array_map(function ($language) {
            return replace_array_key($language, "_edit");
        }, $language_wise_data);

        $social_links = [];
        foreach ($validated['icon'] as $key => $icon) {
            $social_links[] = [
                'icon'          => $icon,
                'link'          => $validated['link'][$key] ?? "",
            ];
        }
        $section_values['items'][$request->target]['social_links']    = $social_links;
        $section_values['items'][$request->target]['language'] = $language_wise_data;
        if ($request->hasFile("image")) {
            $section_values['items'][$request->target]['image']    = $this->imageValidate($request, "image", $section_values['items'][$request->target]['image'] ?? null);
        }

        try {
            $section->update([
                'value' => $section_values,
            ]);
        } catch (Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Information updated successfully!')]]);
    }


    public function teamItemDelete(Request $request, $slug)
    {
        $request->validate([
            'target'    => 'required|string',
        ]);
        $slug = Str::slug(SiteSectionConst::TEAM_SECTION);
        $section = SiteSections::getData($slug)->first();
        if (!$section) return back()->with(['error' => ['Section not found!']]);
        $section_values = json_decode(json_encode($section->value), true);
        if (!isset($section_values['items'])) return back()->with(['error' => ['Team item not found!']]);
        if (!array_key_exists($request->target, $section_values['items'])) return back()->with(['error' => ['Team item is invalid!']]);

        try {
            $image_link = get_files_path('site-section') . '/' . $section_values['items'][$request->target]['image'];
            unset($section_values['items'][$request->target]);
            delete_file($image_link);
            $section->update([
                'value'     => $section_values,
            ]);
        } catch (Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => ['Item deleted successfully!']]);
    }


     //=======================  End Team Section  =======================





     //=======================  Blog Categorey Section  =======================

     public function categoryView() {
        $page_title = __("Setup Category Type");
        $languages = Language::get();
        $allCategory = CategoryBlog::orderByDesc('id')->paginate(10);
        return view('admin.sections.category-blog.index',compact(
            'page_title',
            'allCategory',
            'languages'
        ));
    }

    public function storeCategory(Request $request){

        $basic_field_name = [
            'name'          => "required|string|max:150",
        ];

        $data['language']  = $this->contentValidate($request,$basic_field_name);
        $slugData = Str::slug($data['language']['en']['name']);
        try{
            $admin = Auth::user();
            CategoryBlog::create([
                'admin_id'      => $admin->id,
                'name'          => $data['language']['en']['name'],
                'data'          => $data,
                'slug'          => $slugData,
                'created_at'    => now(),
                'status'        => true,
            ]);
        }catch(Exception $e) {
            return back()->with(['error' => [__("Something went wrong! Please try again.")]]);
        }

        return back()->with(['success' => [__("Category Saved Successfully!")]]);
    }


    public function categoryUpdate(Request $request){
        $validated = $request->validate([
            'target'    => "required|numeric|exists:category_blogs,id",
        ]);

        $basic_field_name = [
            'name_edit'          => "required|string|max:250",
        ];

        $category = CategoryBlog::find($validated['target']);

        $language_wise_data = $this->contentValidate($request,$basic_field_name,"category-update");
        if($language_wise_data instanceof RedirectResponse) return $language_wise_data;

        $language_wise_data = array_map(function($language) {
            return replace_array_key($language,"_edit");
        },$language_wise_data);

        $data['language']  = $language_wise_data;
        $slugData = Str::slug($data['language']['en']['name']);

        try{
            $category->update([
                'name'          => $data['language']['en']['name'],
                'data'      => $data,
                'slug'          => $slugData,
            ]);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__("Category Updated Successfully!")]]);
    }

    public function categoryStatusUpdate(Request $request) {
        $validator = Validator::make($request->all(),[
            'status'                    => 'required|boolean',
            'data_target'               => 'required|string',
        ]);
        if ($validator->stopOnFirstFailure()->fails()) {
            $error = ['error' => $validator->errors()];
            return Response::error($error,null,400);
        }
        $validated = $validator->safe()->all();
        $category_id = $validated['data_target'];

        $category = CategoryBlog::where('id',$category_id)->first();
        if(!$category) {
            $error = ['error' => ['Category record not found in our system.']];
            return Response::error($error,null,404);
        }

        try{
            $category->update([
                'status' => ($validated['status'] == true) ? false : true,
            ]);
        }catch(Exception $e) {
            $error = ['error' => [__('Something went wrong! Please try again')]];
            return Response::error($error,null,500);
        }

        $success = ['success' => [__('Category status updated successfully!')]];
        return Response::success($success,null,200);
    }
    public function categoryDelete(Request $request) {
        $validator = Validator::make($request->all(),[
            'target'        => 'required|string|exists:category_blogs,id',
        ]);
        $validated = $validator->validate();
        $category = CategoryBlog::where("id",$validated['target'])->first();
        if($category->type == 1){
            $type = "FAQ"??"";

        }else{
            $type = "Event"??"";
        }

        try{
            $category->delete();
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [ $type.' '.__('Category deleted successfully!')]]);
    }

     //=======================  End Blog category Section  =======================


     // =======================  start Blog Section  =======================

     public function blogView($slug)
     {
         $page_title = __("Blog Section");
         $section_slug = Str::slug(SiteSectionConst::BLOG_SECTION);
         $data = SiteSections::getData($section_slug)->first();
         $languages = $this->languages;
         $blogs = Blog::orderBy('id', 'desc')->paginate();
         $categories = CategoryBlog::where('status', 1)->where('type', 1)->get();
         return view('admin.sections.blog.index', compact(
             'page_title',
             'languages',
             'blogs',
             'slug',
             'data',
             'categories',
         ));
     }

     public function blogUpdate(Request $request,$slug) {
        $basic_field_name = [
            'title' => "required|string|max:100",
            'heading' => "required|string|max:100",
            'sub_heading' => "required|string|max:150",
        ];

        $slug = Str::slug(SiteSectionConst::BLOG_SECTION);
        $section = SiteSections::where("key",$slug)->first();
        $data['language']  = $this->contentValidate($request,$basic_field_name);
        $update_data['value']  = $data;
        $update_data['key']    = $slug;

        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__(__('Section updated successfully!'))]]);
    }

     public function blogItemStore(Request $request){

        $validator = Validator::make($request->all(),[
            'category_blog_id'  => 'required|integer',
            'en_name'     => "required|string",
            'en_details'     => "required|string",
            'tags'          => 'nullable|array',
            'tags.*'        => 'nullable|string|max:30',
            'image'         => 'required|image|mimes:png,jpg,jpeg,svg,webp',
        ]);


        $name_filed = [
            'name'     => "required|string",
        ];
        $details_filed = [
            'details'     => "required|string",
        ];

        if($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('modal','add-blog');
        }
        $validated = $validator->validate();

        // Multiple language data set
        $language_wise_name = $this->contentValidate($request,$name_filed);
        $language_wise_details = $this->contentValidate($request,$details_filed);

        $name_data['language'] = $language_wise_name;
        $details_data['language'] = $language_wise_details;

        $validated['category_blog_id'] = $request->category_blog_id;
        $validated['admin_id']        = Auth::user()->id;
        $validated['name']            = $name_data;
        $validated['details']           = $details_data;
        $validated['slug']            = Str::slug($name_data['language']['en']['name']);
        $validated['tag']           = $request->tags;
        $validated['created_at']      = now();


        // Check Image File is Available or not
        if($request->hasFile('image')) {
            $image = get_files_from_fileholder($request,'image');
            $upload = upload_files_from_path_dynamic($image,'blog');
            $validated['image'] = $upload;
        }

        try{
            Blog::create($validated);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Blog item added successfully!')]]);

    }


    public function blogEdit($id)
    {
        $page_title = "Blog Edit";
        $languages = $this->languages;
        $data = Blog::findOrFail($id);
        $categories = CategoryBlog::where('status',1)->latest()->get();

        return view('admin.sections.blog.blog-edit', compact(
            'page_title',
            'languages',
            'data',
            'categories',
        ));
    }



    public function blogItemUpdate(Request $request) {
        $validator = Validator::make($request->all(),[
            'category_blog_id' => 'required|integer',
            'en_name'     => "required|string",
            'en_details'     => "required|string",
            'tags'          => 'required|array',
            'tags.*'        => 'nullable|string|max:30',
            'image'         => 'nullable|image|mimes:png,jpg,jpeg,svg,webp',
            'target'        => 'required|integer',
        ]);


        $name_filed = [
            'name'     => "required|string",
        ];
        $details_filed = [
            'details'     => "required|string",
        ];

        if($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('modal','blog-edit');
        }
        $validated = $validator->validate();
        $blog = Blog::findOrFail($validated['target']);

        // Multiple language data set
        $language_wise_name = $this->contentValidate($request,$name_filed);
        $language_wise_details = $this->contentValidate($request,$details_filed);

        $name_data['language'] = $language_wise_name;
        $details_data['language'] = $language_wise_details;

        $validated['category_id']        = $request->category_id;
        $validated['admin_id']        = Auth::user()->id;
        $validated['name']            = $name_data;
        $validated['details']           = $details_data;
        $validated['slug']            = Str::slug($name_data['language']['en']['name']);
        $validated['tag']           = $request->tags;
        $validated['created_at']      = now();

           // Check Image File is Available or not
           if($request->hasFile('image')) {

                $image = get_files_from_fileholder($request,'image');
                $upload = upload_files_from_path_dynamic($image,'blog',$blog->image);
                $validated['image'] = $upload;

            }

        try{
            $blog->update($validated);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Blog item updated successfully!')]]);
    }


    public function blogStatusUpdate(Request $request) {
        $validator = Validator::make($request->all(),[
            'status'                    => 'required|boolean',
            'data_target'               => 'required|string',
        ]);
        if ($validator->stopOnFirstFailure()->fails()) {
            $error = ['error' => $validator->errors()];
            return Response::error($error,null,400);
        }
        $validated = $validator->safe()->all();
        $blog_id = $validated['data_target'];

        $blog = Blog::where('id',$blog_id)->first();
        if(!$blog) {
            $error = ['error' => ['Blog record not found in our system.']];
            return Response::error($error,null,404);
        }

        try{
            $blog->update([
                'status' => ($validated['status'] == true) ? false : true,
            ]);
        }catch(Exception $e) {
            $error = ['error' => [__('Something went wrong! Please try again')]];
            return Response::error($error,null,500);
        }

        $success = ['success' => [__('Blog status updated successfully!')]];
        return Response::success($success,null,200);
    }


    public function blogItemDelete(Request $request) {
        $request->validate([
            'target'    => 'required|string',
        ]);

        $blog = Blog::findOrFail($request->target);

        try{
            $image_link = get_files_path('blog') . '/' . $blog->image;
            delete_file($image_link);
            $blog->delete();
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('BLog delete successfully!')]]);
    }

    // ============================ end blog section ===========================


    //=======================================Vendor App section Start =======================================
    public function vendorAppView($slug) {
        $page_title = __("Merchant App Section");
        $section_slug = Str::slug(SiteSectionConst::VENDOR_APP_SECTION);
        $data = SiteSections::getData($section_slug)->first();
        $languages = $this->languages;

        return view('admin.sections.setup-sections.vendor-app-section',compact(
            'page_title',
            'data',
            'languages',
            'slug',
        ));
    }


    public function vendorAppUpdate(Request $request,$slug) {
        $basic_field_name = [
                            'title' => "required|string|max:255",
                            'details' => "required|string",
                            'google_link' => "required|string|max:200|url",
                            'apple_link' => "required|string|max:200|url"
                            ];

        $slug = Str::slug(SiteSectionConst::VENDOR_APP_SECTION);
        $section = SiteSections::where("key",$slug)->first();
        $data['images']['site_image'] = $section->value->images->site_image ?? "";
        if($request->hasFile("site_image")) {
            $data['images']['site_image']      = $this->imageValidate($request,"site_image",$section->value->images->site_image ?? null);
        }
        $data['images']['google_play'] = $section->value->images->google_play ?? "";
        if($request->hasFile("google_play")) {
            $data['images']['google_play']      = $this->imageValidate($request,"google_play",$section->value->images->google_play ?? null);
        }
        $data['images']['appple_store'] = $section->value->images->appple_store ?? "";
        if($request->hasFile("appple_store")) {
            $data['images']['appple_store']      = $this->imageValidate($request,"appple_store",$section->value->images->appple_store ?? null);
        }

        $data['language']  = $this->contentValidate($request,$basic_field_name);
        $update_data['value']  = $data;
        $update_data['key']    = $slug;

        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section updated successfully!')]]);
    }
//=======================================Vendor App section End ==========================================


      // ============================ Start Vendor section ===========================

      public function  vendorView($slug) {
        $page_title = __("Vendor Section");
        $section_slug = Str::slug(SiteSectionConst::VENDOR_SECTION);
        $data = SiteSections::getData($section_slug)->first();
        $languages = $this->languages;

        return view('admin.sections.setup-sections.vendor-section',compact(
            'page_title',
            'data',
            'languages',
            'slug',
        ));
    }

    public function  vendorUpdate(Request $request,$slug) {
        $basic_field_name = [
            'heading' => "required|string|max:100",
            'sub_heading' => "required|string",
            'details' => "required|string",
        ];

        $slug = Str::slug(SiteSectionConst::VENDOR_SECTION);
        $section = SiteSections::where("key",$slug)->first();
        if($section != null) {
            $data = json_decode(json_encode($section->value),true);
        }else {
            $data = [];
        }
        $data['images']['banner_image'] = $section->value->images->banner_image ?? "";
        if($request->hasFile("banner_image")) {
            $data['images']['banner_image']      = $this->imageValidate($request,"banner_image",$section->value->images->banner_image ?? null);
        }

        $data['language']  = $this->contentValidate($request,$basic_field_name);
        $update_data['value']  = $data;
        $update_data['key']    = $slug;

        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__(__('Section updated successfully!'))]]);
    }


    public function  vendorItemStore(Request $request,$slug) {
        $basic_field_name = [
            'title'     => "required|string|max:100",
            'sub_title'     => "required|string",
            'icon'     => "required|string|max:100",
        ];

        $language_wise_data = $this->contentValidate($request,$basic_field_name,"merchant-add");
        if($language_wise_data instanceof RedirectResponse) return $language_wise_data;
        $slug = Str::slug(SiteSectionConst::VENDOR_SECTION);
        $section = SiteSections::where("key",$slug)->first();

        if($section != null) {
            $section_data = json_decode(json_encode($section->value),true);
        }else {
            $section_data = [];
        }
        $unique_id = uniqid();

        $section_data['items'][$unique_id]['language'] = $language_wise_data;
        $section_data['items'][$unique_id]['id'] = $unique_id;

        $update_data['key'] = $slug;
        $update_data['value']   = $section_data;

        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section item added successfully!')]]);
    }

    public function  vendorItemUpdate(Request $request,$slug) {

        $request->validate([
            'target'    => "required|string",
        ]);

        $basic_field_name = [
            'title_edit'     => "required|string|max:100",
            'sub_title_edit'     => "required|string",
            'icon_edit'     => "required|string|max:100"
        ];

        $slug = Str::slug(SiteSectionConst::VENDOR_SECTION);
        $section = SiteSections::getData($slug)->first();
        if(!$section) return back()->with(['error' => ['Section not found!']]);
        $section_values = json_decode(json_encode($section->value),true);
        if(!isset($section_values['items'])) return back()->with(['error' => [__('Section item not found!')]]);
        if(!array_key_exists($request->target,$section_values['items'])) return back()->with(['error' => ['Section item is invalid!']]);


        $language_wise_data = $this->contentValidate($request,$basic_field_name,"merchant-edit");
        if($language_wise_data instanceof RedirectResponse) return $language_wise_data;

        $language_wise_data = array_map(function($language) {
            return replace_array_key($language,"_edit");
        },$language_wise_data);

        $section_values['items'][$request->target]['language'] = $language_wise_data;
        try{
            $section->update([
                'value' => $section_values,
            ]);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Information updated successfully!')]]);
    }

    public function vendorItemDelete(Request $request,$slug) {
        $request->validate([
            'target'    => 'required|string',
        ]);
        $slug = Str::slug(SiteSectionConst::VENDOR_SECTION);
        $section = SiteSections::getData($slug)->first();
        if(!$section) return back()->with(['error' => ['Section not found!']]);
        $section_values = json_decode(json_encode($section->value),true);
        if(!isset($section_values['items'])) return back()->with(['error' => [__('Section item not found!')]]);
        if(!array_key_exists($request->target,$section_values['items'])) return back()->with(['error' => ['Section item is invalid!']]);
        try{
            unset($section_values['items'][$request->target]);
            $section->update([
                'value'     => $section_values,
            ]);
        }catch(Exception $e) {
            return  $e->getMessage();
        }

        return back()->with(['success' => [__('Section item delete successfully!')]]);
    }


    // ============================ End Footer section ===========================


    // ============================ Start Auth section ===========================



    // ============================ end Auth section ===========================

    // ============================ Start Footer section ===========================

    public function  footerView($slug) {
        $page_title = "Footer Section";
        $section_slug = Str::slug(SiteSectionConst::FOOTER_SECTION);
        $data = SiteSections::getData($section_slug)->first();

        $languages = $this->languages;

        return view('admin.sections.setup-sections.footer-section',compact(
            'page_title',
            'data',
            'languages',
            'slug',
        ));
    }
    public function  footerUpdate(Request $request,$slug) {
        $basic_field_name = [
            'footer_text' => "required|string|max:100",
            'newsltter_details' => "required|string|max:450",
            'about_details' => "required|string|max:450",
        ];

        $slug = Str::slug(SiteSectionConst::FOOTER_SECTION);
        $section = SiteSections::where("key",$slug)->first();
        if($section != null) {
            $data = json_decode(json_encode($section->value),true);
        }else {
            $data = [];
        }
        $data['language']  = $this->contentValidate($request,$basic_field_name);

        $update_data['key']    = $slug;
        $update_data['value']  = $data;

        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section Updated Successfully!')]]);
    }
    public function  footerItemStore(Request $request,$slug) {
        $basic_field_name = [
            'name'     => "required|string|max:100",
            'social_icon'   => "required|string|max:450",
            'link'   => "required|string|url|max:450",
        ];

        $language_wise_data = $this->contentValidate($request,$basic_field_name,"icon-add");
        if($language_wise_data instanceof RedirectResponse) return $language_wise_data;
        $slug = Str::slug(SiteSectionConst::FOOTER_SECTION);
        $section = SiteSections::where("key",$slug)->first();

        if($section != null) {
            $section_data = json_decode(json_encode($section->value),true);
        }else {
            $section_data = [];
        }
        $unique_id = uniqid();

        $section_data['items'][$unique_id]['language'] = $language_wise_data;
        $section_data['items'][$unique_id]['id'] = $unique_id;

        $update_data['key'] = $slug;
        $update_data['value']   = $section_data;

        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section Item Added Successfully!')]]);
    }

    public function  footerItemUpdate(Request $request,$slug) {

        $request->validate([
            'target'    => "required|string",
        ]);

        $basic_field_name = [
            'name_edit'     => "required|string|max:100",
            'social_icon_edit'   => "required|string|max:450",
            'link_edit'   => "required|string|url|max:450",
        ];

        $slug = Str::slug(SiteSectionConst::FOOTER_SECTION);
        $section = SiteSections::getData($slug)->first();
        if(!$section) return back()->with(['error' => ['Section not found!']]);
        $section_values = json_decode(json_encode($section->value),true);
        if(!isset($section_values['items'])) return back()->with(['error' => [__('Section item not found!')]]);
        if(!array_key_exists($request->target,$section_values['items'])) return back()->with(['error' => ['Section item is invalid!']]);

        $language_wise_data = $this->contentValidate($request,$basic_field_name,"icon-edit");
        if($language_wise_data instanceof RedirectResponse) return $language_wise_data;

        $language_wise_data = array_map(function($language) {
            return replace_array_key($language,"_edit");
        },$language_wise_data);

        $section_values['items'][$request->target]['language'] = $language_wise_data;
        try{
            $section->update([
                'value' => $section_values,
            ]);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Information Updated Successfully!')]]);
    }

    public function footerItemDelete(Request $request,$slug) {
        $request->validate([
            'target'    => 'required|string',
        ]);
        $slug = Str::slug(SiteSectionConst::FOOTER_SECTION);
        $section = SiteSections::getData($slug)->first();
        if(!$section) return back()->with(['error' => ['Section not found!']]);
        $section_values = json_decode(json_encode($section->value),true);
        if(!isset($section_values['items'])) return back()->with(['error' => [__('Section item not found!')]]);
        if(!array_key_exists($request->target,$section_values['items'])) return back()->with(['error' => ['Section item is invalid!']]);

        try{
            unset($section_values['items'][$request->target]);
            $section->update([
                'value'     => $section_values,
            ]);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section item delete successfully!')]]);
    }


    // ============================ End Footer section ===========================





    /**
     * Method for getting specific step based on incomming request
     * @param string $slug
     * @return method
     */
    public function glanceView($slug) {
        $page_title = "Glance Section";
        $section_slug = Str::slug(SiteSectionConst::GLANCE_SECTION);
        $data = SiteSections::getData($section_slug)->first();
        $languages = $this->languages;

        return view('admin.sections.setup-sections.glance-section',compact(
            'page_title',
            'data',
            'languages',
            'slug',
        ));
    }

    /**
     * Mehtod for update glance section information
     * @param string $slug
     * @param \Illuminate\Http\Request  $request
     */
    public function glanceUpdate(Request $request) {
        $basic_field_name = ['heading' => "required|string|max:100",'sub_heading' => "required|string|max:255"];

        $slug = Str::slug(SiteSectionConst::GLANCE_SECTION);
        $section = SiteSections::where("key",$slug)->first();

        $data['language']  = $this->contentValidate($request,$basic_field_name);
        $update_data['value']  = $data;
        $update_data['key']    = $slug;

        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section updated successfully!')]]);

    }

    /**
     * Mehtod for update glance section item information
     * @param string $slug
     * @param \Illuminate\Http\Request  $request
     */
    public function glanceItemUpdate(Request $request,$slug) {
        $request->validate([
            'target'    => "required|string",
        ]);

        $basic_field_name = [
            'title_edit'     => "required|string|max:255",
            'number_edit'    => "required|numeric",
        ];

        $slug = Str::slug(SiteSectionConst::GLANCE_SECTION);
        $section = SiteSections::getData($slug)->first();
        if(!$section) return back()->with(['error' => ['Section not found!']]);
        $section_values = json_decode(json_encode($section->value),true);
        if(!isset($section_values['items'])) return back()->with(['error' => [__('Section item not found!')]]);
        if(!array_key_exists($request->target,$section_values['items'])) return back()->with(['error' => ['Section item is invalid!']]);

        $request->merge(['old_image' => $section_values['items'][$request->target]['image'] ?? null]);

        $language_wise_data = $this->contentValidate($request,$basic_field_name,"solution-edit");
        if($language_wise_data instanceof RedirectResponse) return $language_wise_data;

        $language_wise_data = array_map(function($language) {
            return replace_array_key($language,"_edit");
        },$language_wise_data);

        $section_values['items'][$request->target]['language'] = $language_wise_data;

        if($request->hasFile("image")) {
            $section_values['items'][$request->target]['image']    = $this->imageValidate($request,"image",$section_values['items'][$request->target]['image'] ?? null);
        }

        try{
            $section->update([
                'value' => $section_values,
            ]);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Information updated successfully!')]]);
    }

    /**
     * Method for getting specific step based on incomming request
     * @param string $slug
     * @return method
     */
    public function introView($slug) {
        $page_title = "Intro Section";
        $section_slug = Str::slug(SiteSectionConst::INTRO_SECTION);
        $data = SiteSections::getData($section_slug)->first();
        $languages = $this->languages;

        return view('admin.sections.setup-sections.intro-section',compact(
            'page_title',
            'data',
            'languages',
            'slug',
        ));
    }

    public function introUpdate(Request $request,$slug) {
        $basic_field_name = ['heading' => "required|string|max:100",'sub_heading' => "required|string|max:255",'button_name' => "required|string|max:50",'button_link' => "required|string|url|max:255", 'video_link' => "required|string|url|max:255" , 'desc' => "required|string|max:2000"];

        $slug = Str::slug(SiteSectionConst::INTRO_SECTION);
        $section = SiteSections::where("key",$slug)->first();
        if($request->hasFile("image")) {
            $data['image']      = $this->imageValidate($request,"image",$section->value->image ?? null);
        }

        $data['language']  = $this->contentValidate($request,$basic_field_name);
        $update_data['value']  = $data;
        $update_data['key']    = $slug;

        try{
            SiteSections::updateOrCreate(['key' => $slug],$update_data);
        }catch(Exception $e) {
            return back()->with(['error' => [__('Something went wrong! Please try again')]]);
        }

        return back()->with(['success' => [__('Section updated successfully!')]]);
    }

    /**
     * Method for get languages form record with little modification for using only this class
     * @return array $languages
     */
    public function languages() {
        $languages = Language::whereNot('code',LanguageConst::NOT_REMOVABLE)->select("code","name")->get()->toArray();
        $languages[] = [
            'name'      => LanguageConst::NOT_REMOVABLE_CODE,
            'code'      => LanguageConst::NOT_REMOVABLE,
        ];
        return $languages;
    }

    /**
     * Method for validate request data and re-decorate language wise data
     * @param object $request
     * @param array $basic_field_name
     * @return array $language_wise_data
     */
    public function contentValidate($request,$basic_field_name,$modal = null) {
        $languages = $this->languages();

        $current_local = get_default_language_code();
        $validation_rules = [];
        $language_wise_data = [];
        foreach($request->all() as $input_name => $input_value) {
            foreach($languages as $language) {
                $input_name_check = explode("_",$input_name);
                $input_lang_code = array_shift($input_name_check);
                $input_name_check = implode("_",$input_name_check);
                if($input_lang_code == $language['code']) {
                    if(array_key_exists($input_name_check,$basic_field_name)) {
                        $langCode = $language['code'];
                        if($current_local == $langCode) {
                            $validation_rules[$input_name] = $basic_field_name[$input_name_check];
                        }else {
                            $validation_rules[$input_name] = str_replace("required","nullable",$basic_field_name[$input_name_check]);
                        }
                        $language_wise_data[$langCode][$input_name_check] = $input_value;
                    }
                    break;
                }
            }
        }
        if($modal == null) {
            $validated = Validator::make($request->all(),$validation_rules)->validate();
        }else {
            $validator = Validator::make($request->all(),$validation_rules);
            if($validator->fails()) {
                return back()->withErrors($validator)->withInput()->with("modal",$modal);
            }
            $validated = $validator->validate();
        }

        return $language_wise_data;
    }

    /**
     * Method for validate request image if have
     * @param object $request
     * @param string $input_name
     * @param string $old_image
     * @return boolean|string $upload
     */
    public function imageValidate($request,$input_name,$old_image) {
        if($request->hasFile($input_name)) {
            $image_validated = Validator::make($request->only($input_name),[
                $input_name         => "image|mimes:png,jpg,webp,jpeg,svg",
            ])->validate();

            $image = get_files_from_fileholder($request,$input_name);
            $upload = upload_files_from_path_dynamic($image,'site-section',$old_image);
            return $upload;
        }

        return false;
    }
}
