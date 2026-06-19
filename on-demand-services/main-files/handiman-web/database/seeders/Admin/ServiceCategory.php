<?php

namespace Database\Seeders\Admin;

use App\Models\Admin\ServiceCategory as AdminServiceCategory;
use App\Models\Admin\StateByCategory;
use Illuminate\Database\Seeder;

class ServiceCategory extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        /* `handiman`.`service_categories` */
        $service_categories = array(
            array('id' => '1','name' => 'Cleaning','slug' => 'cleaning','image' => 'fe128c64-f1bd-4704-97a1-2b3a410ebbcb.webp','admin_id' => '1','status' => '1','home' => '1','created_at' => '2023-11-02 05:16:03','updated_at' => '2024-01-31 05:43:58'),
            array('id' => '2','name' => 'Mechanics','slug' => 'mechanics','image' => '9bba7a42-bc41-4bcc-aaa9-98f457332d4b.webp','admin_id' => '1','status' => '1','home' => '1','created_at' => '2023-11-02 05:17:06','updated_at' => '2024-01-31 05:43:42'),
            array('id' => '3','name' => 'Electrics','slug' => 'electrics','image' => 'dc667f8b-1d06-46c6-b8cd-41087cf53c81.webp','admin_id' => '1','status' => '1','home' => '0','created_at' => '2024-01-08 10:48:37','updated_at' => '2024-01-31 05:43:25'),
            array('id' => '4','name' => 'Plumbing','slug' => 'plumbing','image' => 'd962b0fd-4e19-44f8-a4b2-093ff00805c9.webp','admin_id' => '1','status' => '1','home' => '0','created_at' => '2024-01-25 09:14:45','updated_at' => '2024-01-31 05:43:08'),
            array('id' => '5','name' => 'Landscaping','slug' => 'landscaping','image' => '2a7d6d14-c154-425f-a850-58c7a8aee724.webp','admin_id' => '1','status' => '1','home' => '0','created_at' => '2024-01-25 09:46:34','updated_at' => '2024-01-31 05:42:54'),
            array('id' => '6','name' => 'Beauty','slug' => 'beauty','image' => '903b9f97-fbab-4e09-bcb4-69f14d93690f.webp','admin_id' => '1','status' => '1','home' => '0','created_at' => '2024-01-25 09:47:38','updated_at' => '2024-01-31 05:42:35'),
            array('id' => '7','name' => 'Delivery','slug' => 'delivery','image' => '1217f20b-20d3-4220-be4a-55c117119e8e.webp','admin_id' => '1','status' => '1','home' => '0','created_at' => '2024-01-25 09:48:32','updated_at' => '2024-01-31 05:42:19'),
            array('id' => '8','name' => 'Events','slug' => 'events','image' => 'f95fc403-95fb-465f-9a26-f7607df10a88.webp','admin_id' => '1','status' => '1','home' => '0','created_at' => '2024-01-25 09:49:23','updated_at' => '2024-01-31 05:42:03'),
            array('id' => '9','name' => 'Design','slug' => 'design','image' => '096158c3-3ceb-42b0-bd1f-0d26339aa9ac.webp','admin_id' => '1','status' => '1','home' => '0','created_at' => '2024-01-25 09:50:48','updated_at' => '2024-01-31 05:41:19'),
            array('id' => '10','name' => 'Fitness','slug' => 'fitness','image' => 'e14d2fa7-0b7d-4e9d-88f3-63f75f8b1c52.webp','admin_id' => '1','status' => '1','home' => '0','created_at' => '2024-01-25 09:51:12','updated_at' => '2024-01-31 05:41:04')

        );

          AdminServiceCategory::insert($service_categories);

          $state_by_categories = array(
            array('id' => '6','category_id' => '10','state_id' => '8','created_at' => '2024-01-26 12:49:39','updated_at' => '2024-01-26 12:49:39'),
            array('id' => '7','category_id' => '10','state_id' => '7','created_at' => '2024-01-26 12:49:39','updated_at' => '2024-01-26 12:49:39'),
            array('id' => '8','category_id' => '10','state_id' => '6','created_at' => '2024-01-26 12:49:39','updated_at' => '2024-01-26 12:49:39'),
            array('id' => '9','category_id' => '10','state_id' => '5','created_at' => '2024-01-26 12:49:39','updated_at' => '2024-01-26 12:49:39'),
            array('id' => '10','category_id' => '10','state_id' => '4','created_at' => '2024-01-26 12:49:39','updated_at' => '2024-01-26 12:49:39'),
            array('id' => '11','category_id' => '9','state_id' => '5','created_at' => '2024-01-26 12:49:52','updated_at' => '2024-01-26 12:49:52'),
            array('id' => '12','category_id' => '9','state_id' => '4','created_at' => '2024-01-26 12:49:52','updated_at' => '2024-01-26 12:49:52'),
            array('id' => '13','category_id' => '9','state_id' => '3','created_at' => '2024-01-26 12:49:52','updated_at' => '2024-01-26 12:49:52'),
            array('id' => '14','category_id' => '9','state_id' => '2','created_at' => '2024-01-26 12:49:52','updated_at' => '2024-01-26 12:49:52'),
            array('id' => '19','category_id' => '7','state_id' => '8','created_at' => '2024-01-26 12:50:15','updated_at' => '2024-01-26 12:50:15'),
            array('id' => '20','category_id' => '7','state_id' => '7','created_at' => '2024-01-26 12:50:15','updated_at' => '2024-01-26 12:50:15'),
            array('id' => '21','category_id' => '7','state_id' => '4','created_at' => '2024-01-26 12:50:15','updated_at' => '2024-01-26 12:50:15'),
            array('id' => '22','category_id' => '7','state_id' => '1','created_at' => '2024-01-26 12:50:15','updated_at' => '2024-01-26 12:50:15'),
            array('id' => '23','category_id' => '6','state_id' => '7','created_at' => '2024-01-26 12:50:25','updated_at' => '2024-01-26 12:50:25'),
            array('id' => '24','category_id' => '6','state_id' => '6','created_at' => '2024-01-26 12:50:25','updated_at' => '2024-01-26 12:50:25'),
            array('id' => '25','category_id' => '6','state_id' => '4','created_at' => '2024-01-26 12:50:25','updated_at' => '2024-01-26 12:50:25'),
            array('id' => '26','category_id' => '6','state_id' => '3','created_at' => '2024-01-26 12:50:25','updated_at' => '2024-01-26 12:50:25'),
            array('id' => '31','category_id' => '4','state_id' => '6','created_at' => '2024-01-26 12:50:44','updated_at' => '2024-01-26 12:50:44'),
            array('id' => '32','category_id' => '4','state_id' => '5','created_at' => '2024-01-26 12:50:44','updated_at' => '2024-01-26 12:50:44'),
            array('id' => '33','category_id' => '4','state_id' => '4','created_at' => '2024-01-26 12:50:44','updated_at' => '2024-01-26 12:50:44'),
            array('id' => '34','category_id' => '4','state_id' => '3','created_at' => '2024-01-26 12:50:44','updated_at' => '2024-01-26 12:50:44'),
            array('id' => '35','category_id' => '3','state_id' => '8','created_at' => '2024-01-26 12:50:54','updated_at' => '2024-01-26 12:50:54'),
            array('id' => '36','category_id' => '3','state_id' => '7','created_at' => '2024-01-26 12:50:54','updated_at' => '2024-01-26 12:50:54'),
            array('id' => '37','category_id' => '3','state_id' => '4','created_at' => '2024-01-26 12:50:54','updated_at' => '2024-01-26 12:50:54'),
            array('id' => '38','category_id' => '3','state_id' => '3','created_at' => '2024-01-26 12:50:54','updated_at' => '2024-01-26 12:50:54')
          );

          StateByCategory::insert($state_by_categories);
    }
}
