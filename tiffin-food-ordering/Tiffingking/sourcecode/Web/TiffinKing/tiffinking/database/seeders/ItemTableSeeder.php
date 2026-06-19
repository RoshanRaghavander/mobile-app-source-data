<?php

namespace Database\Seeders;

use App\Enums\Ask;
use App\Models\Item;
use App\Enums\Status;
use App\Enums\ItemType;
use App\Models\ItemTax;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Dipokhalder\EnvEditor\EnvEditor;

class ItemTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public array $items = [
        [
            'name'        => 'Masala Dosa',
            'category'    => 1,
            'tax_id'      => 2,
            'price'       => '2.5',
            'type'        => ItemType::VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Gluten alert . ii). Spicy items may not be suitable for children.',
            'description' => 'crispy rice crepe with spiced potato filling and chutneys.'
        ],
        [
            'name'        => 'Anda Bhurji Pav',
            'category'    => 1,
            'tax_id'      => 2,
            'price'       => '1.5',
            'type'        => ItemType::NON_VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Gluten alert. ii). Spicy items may not be suitable for children. iii). Contains dairy products. iv).May contain eggs.',
            'description' => 'Spiced scrambled eggs ser ved with buttered pav.'
        ],
        [
            'name'        => 'English Breakfast Platter',
            'category'    => 1,
            'tax_id'      => 2,
            'price'       => '2.0',
            'type'        => ItemType::NON_VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Gluten alert. ii). May contain eggs.',
            'description' => 'Includes scrambled eggs, sausage, baked beans, and toast.'
        ],
        [
            'name'        => 'Granola Yogurt Bowl',
            'category'    => 1,
            'tax_id'      => 2,
            'price'       => '2.5',
            'type'        => ItemType::VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Gluten alert. ii). Contains dairy products.',
            'description' => 'Granola with fresh fruits, honey, and Greek yogurt.'
        ],
        [
            'name'        => 'Chinese Omelette Wrap',
            'category'    => 1,
            'tax_id'      => 2,
            'price'       => '1.0',
            'type'        => ItemType::NON_VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Gluten alert. ii). May contain eggs. iii).Prepared in a facility that uses nuts. iv).Spicy items may not be suitable for children',
            'description' => 'Egg wrap with stir fried veggies and soy sauce drizzle.'
        ],
        [
            'name'        => 'Zaatar Manakeesh',
            'category'    => 1,
            'tax_id'      => 1,
            'price'       => '5.5',
            'type'        => ItemType::VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Gluten alert. ii). Contains dairy productsContains dairy products.',
            'description' => 'Arabic atbread topped with zaatar and olive oil.'
        ],
        [
            'name'        => 'Chole Kulche',
            'category'    => 2,
            'tax_id'      => 1,
            'price'       => '4.0',
            'type'        => ItemType::VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Contains gluten. ii). Spicy items may not be suitable for children.',
            'description' => 'Spicy chickpeas ser ved with soft kulchas.'
        ],
        [
            'name'        => 'Keema Pav',
            'category'    => 2,
            'tax_id'      => 2,
            'price'       => '3.5',
            'type'        => ItemType::NON_VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). May contain eggs and meat. ii). Spicy items may not be suitable for children.',
            'description' => 'Minced mutton curry ser ved with buttered pav.'
        ],
        [
            'name'        => 'Veg Hakka Noodles',
            'category'    => 2,
            'tax_id'      => 1,
            'price'       => '3.0',
            'type'        => ItemType::VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Soy & MSG. ii). Spicy items may not be suitable for children.',
            'description' => 'Stir fried noodles with mi ed vegetables.'
        ],
        [
            'name'        => 'Chicken Spring Roll',
            'category'    => 2,
            'tax_id'      => 1,
            'price'       => '2.5',
            'type'        => ItemType::NON_VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). May contain eggs and meat. ii). Soy MSG.',
            'description' => 'Crispy rolls filled with minced chicken and cabbage.'
        ],
        [
            'name'        => 'Cheesy Veg Panini',
            'category'    => 2,
            'tax_id'      => 1,
            'price'       => '2.0',
            'type'        => ItemType::VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Contains gluten. ii). Falafel and hummus may contain sesame and garlic.',
            'description' => 'Grilled sandwich with bell peppers, olives, and cheese.'
        ],
        [
            'name'        => 'Chicken Shawarma Wrap',
            'category'    => 2,
            'tax_id'      => 2,
            'price'       => '3.5',
            'type'        => ItemType::NON_VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). May contain eggs and meat. ii). Contains gluten. iii). Falafel and hummus may contain sesame and garlic.',
            'description' => 'Grilled chicken, pickles, and garlic sauce in pita bread.'
        ],
        [
            'name'        => 'Gujarati Thali',
            'category'    => 3,
            'tax_id'      => 1,
            'price'       => '3.0',
            'type'        => ItemType::VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Contains dairy, gluten, and nuts. ii). May contain dairy',
            'description' => 'Includes dal, sabzi, roti, rice, papad, and sweet.'
        ],
        [
            'name'        => 'Butter Chicken Naan',
            'category'    => 3,
            'tax_id'      => 1,
            'price'       => '3.0',
            'type'        => ItemType::NON_VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). May contain eggs and meat. ii). Contains dairy, gluten, and nuts. iii). May contain whole spices and nuts',
            'description' => 'Rich tomato based chicken curry with soft naan.'
        ],
        [
            'name'        => 'Manchurian & Fried Rice',
            'category'    => 3,
            'tax_id'      => 1,
            'price'       => '3.0',
            'type'        => ItemType::VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Contains dairy, gluten, and nuts. ii). May include soy, MSG, sesame oil.',
            'description' => 'Fried veggie balls in gravy with eggless fried rice.'
        ],
        [
            'name'        => 'Chicken Schezwan Rice',
            'category'    => 3,
            'tax_id'      => 1,
            'price'       => '3.0',
            'type'        => ItemType::NON_VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). May contain eggs and meat. ii). May contain whole spices and nuts.',
            'description' => 'Spicy Indo Chinese chicken rice combo.'
        ],
        [
            'name'        => 'Falafel Rice Bowl',
            'category'    => 3,
            'tax_id'      => 1,
            'price'       => '3.0',
            'type'        => ItemType::VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Contains dairy, gluten, and nuts. ii). May include soy, MSG, sesame oil.',
            'description' => 'Falafels on rice with hummus and tahini drizzle.'
        ],
        [
            'name'        => 'Mutton Kebab Platter',
            'category'    => 3,
            'tax_id'      => 1,
            'price'       => '3.0',
            'type'        => ItemType::NON_VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Contains dairy, gluten, and nuts. ii). May contain eggs and meat. iii). May contain whole spices and nuts.',
            'description' => 'Juicy seekh kebabs with rice and salad.'
        ],
        [
            'name'        => 'Dahi Puri Chaat',
            'category'    => 4,
            'tax_id'      => 1,
            'price'       => '3.0',
            'type'        => ItemType::VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Nuts or nut oil may be used. ii). Spicy condiments may trigger sensitivities',
            'description' => 'Crispy puris filled with curd, chutneys, and spices.'
        ],
        [
            'name'        => 'Chicken Pakoda',
            'category'    => 4,
            'tax_id'      => 1,
            'price'       => '2.5',
            'type'        => ItemType::NON_VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Nuts or nut oil may be used. ii). May contain eggs and meat. iii). Fried items cooked in shared oil.',
            'description' => 'Spiced chicken fritters, crunchy and golden.'
        ],
        [
            'name'        => 'French Fries with Cheese Dip',
            'category'    => 4,
            'tax_id'      => 2,
            'price'       => '3.0',
            'type'        => ItemType::VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Fried items cooked in shared oil. ii). May include dairy',
            'description' => 'Classic golden fries with gooey cheese.'
        ],
        [
            'name'        => 'Chicken Popcorn',
            'category'    => 4,
            'tax_id'      => 1,
            'price'       => '4.5',
            'type'        => ItemType::NON_VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Contains soy and gluten. ii). May contain eggs and meat. iii). Fried items cooked in shared oil.',
            'description' => 'Bite sized crispy chicken nuggets.'
        ],
        [
            'name'        => 'Veg Momos',
            'category'    => 4,
            'tax_id'      => 1,
            'price'       => '4.5',
            'type'        => ItemType::VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Fried items cooked in shared oil. ii). Contains soy and gluten',
            'description' => 'Steamed dumplings filled with vegetables.'
        ],
        [
            'name'        => 'Chicken Chili Dry',
            'category'    => 4,
            'tax_id'      => 2,
            'price'       => '3.5',
            'type'        => ItemType::NON_VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Contains soy and gluten. ii). May contain eggs and meat. iii). Fried items cooked in shared oil.',
            'description' => 'Wok tossed spicy chicken with bell peppers.'
        ],
        [
            'name'        => 'Paneer Lababdar with Paratha',
            'category'    => 5,
            'tax_id'      => 1,
            'price'       => '4.0',
            'type'        => ItemType::VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Contains dairy, gluten, and nuts. ii). May include soy, MSG, sesame oil',
            'description' => 'Rich paneer curry with buttery paratha.'
        ],
        [
            'name'        => 'Chicken Biryani',
            'category'    => 5,
            'tax_id'      => 1,
            'price'       => '3.5',
            'type'        => ItemType::NON_VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Contains dairy, gluten, and nuts. ii). May contain dairy and whole spices. iii). May contain eggs and meat.',
            'description' => 'Aromatic rice layered with chicken and spices.'
        ],
        [
            'name'        => 'Schezwan Thali',
            'category'    => 5,
            'tax_id'      => 1,
            'price'       => '4.0',
            'type'        => ItemType::VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Contains dairy, gluten, and nuts. ii). May include soy, MSG, sesame oil.    ',
            'description' => 'Includes noodles, rice, Manchurian, and chili paneer.'
        ],
        [
            'name'        => 'Garlic Butter Chicken Noodles',
            'category'    => 5,
            'tax_id'      => 1,
            'price'       => '4.0',
            'type'        => ItemType::NON_VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Contains dairy, gluten, and nuts. ii). May include soy, MSG, sesame oil. iii). May contain eggs and meat.',
            'description' => 'Stir fried noodles with garlic chicken in butter sauce.'
        ],
        [
            'name'        => 'Vegetarian Mezze Platter',
            'category'    => 5,
            'tax_id'      => 2,
            'price'       => '3.5',
            'type'        => ItemType::VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Contains dairy, gluten, and nuts. ii). May contain sesame, garlic, and lemon',
            'description' => 'Hummus, falafel, tabbouleh, baba ganoush pita.'
        ],
        [
            'name'        => 'Grilled Chicken with Couscous',
            'category'    => 5,
            'tax_id'      => 1,
            'price'       => '3.0',
            'type'        => ItemType::NON_VEG,
            'featured'    => Ask::YES,
            'caution'     => 'LMIV - Allergen - i). Contains dairy, gluten, and nuts. ii). May contain sesame, garlic, and lemon. iii). May contain eggs and meat.',
            'description' => 'Herb marinated chicken with u y couscous.'
        ],
    ];

    public function run()
    {
        $envService = new EnvEditor();
        if ($envService->getValue('DEMO')) {
            foreach ($this->items as $item) {
                $itemObject = Item::create([
                    'name'             => $item['name'],
                    'slug'             => Str::slug($item['name']),
                    'item_category_id' => $item['category'],
                    'price'            => $item['price'],
                    'item_type'        => $item['type'],
                    'status'           => Status::ACTIVE,
                    'order'            => 1,
                    'is_featured'      => $item['featured'],
                    'caution'          => $item['caution'],
                    'description'      => $item['description']
                ]);

                ItemTax::create([
                    'item_id' => $itemObject->id,
                    'tax_id'  => $item['tax_id']
                ]);

                if (file_exists(public_path('/images/seeder/item/' . strtolower(str_replace(' ', '_', $item['name'])) . '.png'))) {
                    $itemObject->addMedia(public_path('/images/seeder/item/' . strtolower(str_replace(' ', '_', $item['name'])) . '.png'))->preservingOriginal()->toMediaCollection('item');
                }
            }
        }
    }
}