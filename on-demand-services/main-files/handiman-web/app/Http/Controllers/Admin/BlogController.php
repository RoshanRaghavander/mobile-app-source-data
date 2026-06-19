<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Admin\Blog;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Admin\Language;
use App\Constants\LanguageConst;
use App\Models\Admin\CategoryBlog;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class BlogController extends Controller
{
    protected $languages;
    public function __construct()
    {
        $this->languages = Language::whereNot('code', LanguageConst::NOT_REMOVABLE)->get();
    }

    public function index()
    {
        $page_title = __("Blog Section");
        $languages = $this->languages;
        $data = Blog::orderBy('id', 'desc')->paginate();
        $categories = CategoryBlog::where('status', 1)->where('type', 1)->get();

        return view('admin.sections.blog.index', compact(
            'page_title',
            'languages',
            'data',
            'categories',
        ));
    }
    /**
     * Mehtod for store campaign item
     * @param string $slug
     * @param \Illuminate\Http\Request  $request
     */
    public function blogItemStore(Request $request){
        $validator = Validator::make($request->all(),[
            'category_id'      => 'required|integer',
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
            return back()->withErrors($validator)->withInput()->with('modal','blog-add');
        }
        $validated = $validator->validate();

          // Multiple language data set
        $language_wise_name    = $this->contentValidate($request,$name_filed);
        $language_wise_details = $this->contentValidate($request,$details_filed);

        $name_data['language']    = $language_wise_name;
        $details_data['language'] = $language_wise_details;

        $validated['category_blog_id'] = $request->category_id;
        $validated['admin_id']         = Auth::user()->id;
        $validated['name']             = $name_data;
        $validated['details']          = $details_data;
        $validated['slug']             = Str::slug($name_data['language']['en']['name']);
        $validated['tag']              = $request->tags;
        $validated['created_at']       = now();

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

    /**
     * Method for get languages form record with little modification for using only this class
     * @return array $languages
     */
    public function languages()
    {
        $languages = Language::whereNot('code', LanguageConst::NOT_REMOVABLE)->select("code", "name")->get()->toArray();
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
    public function contentValidate($request, $basic_field_name, $modal = null)
    {
        $languages = $this->languages();
        $current_local = get_default_language_code();
        $validation_rules = [];
        $language_wise_data = [];
        foreach ($request->all() as $input_name => $input_value) {
            foreach ($languages as $language) {
                $input_name_check = explode("_", $input_name);
                $input_lang_code = array_shift($input_name_check);
                $input_name_check = implode("_", $input_name_check);
                if ($input_lang_code == $language['code']) {
                    if (array_key_exists($input_name_check, $basic_field_name)) {
                        $langCode = $language['code'];
                        if ($current_local == $langCode) {
                            $validation_rules[$input_name] = $basic_field_name[$input_name_check];
                        } else {
                            $validation_rules[$input_name] = str_replace("required", "nullable", $basic_field_name[$input_name_check]);
                        }
                        $language_wise_data[$langCode][$input_name_check] = $input_value;
                    }
                    break;
                }
            }
        }
        if ($modal == null) {
            $validated = Validator::make($request->all(), $validation_rules)->validate();
        } else {
            $validator = Validator::make($request->all(), $validation_rules);
            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput()->with("modal", $modal);
            }
            $validated = $validator->validate();
        }
        return $language_wise_data;
    }
}
