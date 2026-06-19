<?php

namespace Database\Seeders;

use App\Enums\Status;
use Dipokhalder\EnvEditor\EnvEditor;
use Illuminate\Database\Seeder;
use App\Models\ImageGallery;

class ImageGalleryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public array $imageGalleries = [
        'Kung Pao Squid',
        'Poached Pear Salad',
        'Beef With Brocolli',
        'Beef With Mix Vegetables',
        'Roasted Salmon Salad',
        'Szechuan Beef'
    ];

    public function run()
    {
        $envService = new EnvEditor();
        if ($envService->getValue('DEMO')) {
            foreach ($this->imageGalleries as $imageGallery) {
                $imageGalleryObject = ImageGallery::create([
                    'title'       => $imageGallery,
                    'status'      => Status::ACTIVE,
                ]);
                if (file_exists(public_path('/images/seeder/image-gallery/' . strtolower(str_replace(' ', '_', $imageGallery)) . '.png'))) {
                    $imageGalleryObject->addMedia(public_path('/images/seeder/image-gallery/' . strtolower(str_replace(' ', '_', $imageGallery)) . '.png'))->preservingOriginal()->toMediaCollection('image-gallery');
                }
            }
        }
    }
}