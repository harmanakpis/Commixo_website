<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\Category;
class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
  public function run()
    {
        $data = [

            'Home Services' => [
                ['Plumbing', 30],
                ['Electrical work', 35],
                ['Appliance repair', 25],
                ['Handyman', 20],
                ['Carpentry', 40],
                ['Painting', 30],
                ['Cleaning', 15],
                ['HVAC', 50],
                ['Pest control', 25],
            ],

            'Auto Services' => [
                ['Car repair', 40],
                ['Mobile mechanic', 35],
                ['Car wash', 10],
                ['Oil change', 20],
                ['Tire change', 15],
            ],

            'Beauty' => [
                ['Haircut', 15],
                ['Makeup artist', 25],
                ['Nail technician', 20],
                ['Massage', 30],
            ],

            'Pet Services' => [
                ['Dog walking', 5],
                ['Pet grooming', 15],
                ['Pet sitting', 10],
            ],

            'Digital Services' => [
                ['Website development', 100],
                ['Graphic design', 50],
                ['Video editing', 40],
                ['SEO', 60],
            ],

        ];

        foreach ($data as $categoryName => $services) {

            $category = Category::where('name', $categoryName)->first();

            if (!$category) continue;

            foreach ($services as $service) {
                Service::create([
                    'category_id' => $category->id,
                    'name' => $service[0],
                    'price' => $service[1],
                ]);
            }
        }
    }
}
