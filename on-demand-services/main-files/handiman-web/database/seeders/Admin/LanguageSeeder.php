<?php

namespace Database\Seeders\Admin;

use Illuminate\Database\Seeder;
use App\Models\Admin\Language;

class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $languages = array(
            array('id' => '1','name' => 'English','code' => 'en','dir' => 'ltr','status' => '1','last_edit_by' => '1','created_at' => '2024-06-14 15:58:22','updated_at' => NULL),
            array('id' => '2','name' => 'Spanish','code' => 'es','dir' => 'ltr','status' => '0','last_edit_by' => '1','created_at' => '2024-06-14 15:58:22','updated_at' => NULL),
            array('id' => '3','name' => 'Arabic','code' => 'ar','dir' => 'rtl','status' => '0','last_edit_by' => '1','created_at' => '2024-06-14 15:58:22','updated_at' => NULL),
            array('id' => '4','name' => 'French','code' => 'fr','dir' => 'ltr','status' => '0','last_edit_by' => '1','created_at' => '2024-11-20 15:12:21','updated_at' => '2024-11-20 15:12:21'),
            array('id' => '5','name' => 'Hindi','code' => 'hi','dir' => 'ltr','status' => '0','last_edit_by' => '1','created_at' => '2024-11-20 15:12:45','updated_at' => '2024-11-20 15:12:45')
          );

        Language::truncate();
        Language::insert($languages);
    }
}
