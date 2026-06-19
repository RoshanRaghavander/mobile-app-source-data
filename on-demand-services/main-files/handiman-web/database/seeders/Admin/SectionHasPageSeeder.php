<?php

namespace Database\Seeders\Admin;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Admin\SetupPageHasSection;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SectionHasPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $setup_page_has_sections = array(
          array('id' => '1','setup_page_id' => '1','site_section_id' => '2','position' => '1','status' => '0','created_at' => '2025-09-02 14:43:54','updated_at' => '2025-09-02 14:43:54'),
          array('id' => '2','setup_page_id' => '1','site_section_id' => '3','position' => '3','status' => '1','created_at' => '2025-09-02 14:43:54','updated_at' => '2025-09-02 16:25:08'),
          array('id' => '3','setup_page_id' => '1','site_section_id' => '4','position' => '3','status' => '0','created_at' => '2025-09-02 14:43:54','updated_at' => '2025-09-02 14:43:54'),
          array('id' => '4','setup_page_id' => '1','site_section_id' => '5','position' => '7','status' => '0','created_at' => '2025-09-02 14:43:54','updated_at' => '2025-09-02 16:25:08'),
          array('id' => '5','setup_page_id' => '1','site_section_id' => '6','position' => '1','status' => '1','created_at' => '2025-09-02 14:43:54','updated_at' => '2025-09-02 16:25:08'),
          array('id' => '6','setup_page_id' => '1','site_section_id' => '7','position' => '2','status' => '1','created_at' => '2025-09-02 14:43:54','updated_at' => '2025-09-02 16:25:08'),
          array('id' => '7','setup_page_id' => '1','site_section_id' => '9','position' => '4','status' => '1','created_at' => '2025-09-02 14:43:54','updated_at' => '2025-09-02 16:25:08'),
          array('id' => '8','setup_page_id' => '1','site_section_id' => '10','position' => '5','status' => '1','created_at' => '2025-09-02 14:43:54','updated_at' => '2025-09-02 16:25:08'),
          array('id' => '9','setup_page_id' => '1','site_section_id' => '11','position' => '8','status' => '0','created_at' => '2025-09-02 14:43:54','updated_at' => '2025-09-02 16:25:08'),
          array('id' => '10','setup_page_id' => '1','site_section_id' => '16','position' => '6','status' => '1','created_at' => '2025-09-02 14:43:54','updated_at' => '2025-09-02 16:25:08'),
          array('id' => '11','setup_page_id' => '2','site_section_id' => '2','position' => '1','status' => '0','created_at' => '2025-09-02 14:44:25','updated_at' => '2025-09-02 14:44:25'),
          array('id' => '12','setup_page_id' => '2','site_section_id' => '3','position' => '3','status' => '1','created_at' => '2025-09-02 14:44:25','updated_at' => '2025-09-03 12:09:33'),
          array('id' => '13','setup_page_id' => '2','site_section_id' => '4','position' => '3','status' => '0','created_at' => '2025-09-02 14:44:25','updated_at' => '2025-09-02 14:44:25'),
          array('id' => '14','setup_page_id' => '2','site_section_id' => '5','position' => '4','status' => '0','created_at' => '2025-09-02 14:44:25','updated_at' => '2025-09-02 14:44:25'),
          array('id' => '15','setup_page_id' => '2','site_section_id' => '6','position' => '5','status' => '0','created_at' => '2025-09-02 14:44:25','updated_at' => '2025-09-03 12:35:19'),
          array('id' => '16','setup_page_id' => '2','site_section_id' => '7','position' => '1','status' => '1','created_at' => '2025-09-02 14:44:25','updated_at' => '2025-09-03 12:09:33'),
          array('id' => '17','setup_page_id' => '2','site_section_id' => '9','position' => '4','status' => '1','created_at' => '2025-09-02 14:44:25','updated_at' => '2025-09-03 12:08:39'),
          array('id' => '18','setup_page_id' => '2','site_section_id' => '10','position' => '2','status' => '1','created_at' => '2025-09-02 14:44:25','updated_at' => '2025-09-03 12:09:33'),
          array('id' => '19','setup_page_id' => '2','site_section_id' => '11','position' => '9','status' => '0','created_at' => '2025-09-02 14:44:25','updated_at' => '2025-09-02 14:44:25'),
          array('id' => '20','setup_page_id' => '2','site_section_id' => '16','position' => '6','status' => '0','created_at' => '2025-09-02 14:44:25','updated_at' => '2025-09-03 12:35:19'),
          array('id' => '21','setup_page_id' => '8','site_section_id' => '3','position' => '1','status' => '0','created_at' => '2025-09-03 12:13:12','updated_at' => '2025-09-03 12:35:56'),
          array('id' => '22','setup_page_id' => '8','site_section_id' => '6','position' => '2','status' => '0','created_at' => '2025-09-03 12:13:12','updated_at' => '2025-09-03 12:35:47'),
          array('id' => '23','setup_page_id' => '8','site_section_id' => '7','position' => '3','status' => '0','created_at' => '2025-09-03 12:13:12','updated_at' => '2025-09-03 12:35:47'),
          array('id' => '24','setup_page_id' => '8','site_section_id' => '9','position' => '4','status' => '0','created_at' => '2025-09-03 12:13:12','updated_at' => '2025-09-03 12:35:47'),
          array('id' => '25','setup_page_id' => '8','site_section_id' => '10','position' => '5','status' => '0','created_at' => '2025-09-03 12:13:12','updated_at' => '2025-09-03 12:35:47'),
          array('id' => '26','setup_page_id' => '8','site_section_id' => '16','position' => '6','status' => '0','created_at' => '2025-09-03 12:13:12','updated_at' => '2025-09-03 12:35:47')
        );

        SetupPageHasSection::insert($setup_page_has_sections);
    }
}
