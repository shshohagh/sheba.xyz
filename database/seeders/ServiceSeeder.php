<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            'Home Cleaning' => [
                ['name' => 'Full Home Deep Cleaning', 'slug' => 'full-home-deep-cleaning', 'price' => 2500, 'provider_name' => 'CleanPro Dhaka'],
                ['name' => 'Bathroom & Kitchen Cleaning', 'slug' => 'bathroom-kitchen-cleaning', 'price' => 1200, 'provider_name' => 'Sparkle Services'],
                ['name' => 'Sofa & Carpet Shampooing', 'slug' => 'sofa-carpet-shampooing', 'price' => 1800, 'provider_name' => 'FreshHome Solutions'],
                ['name' => 'Office Cleaning Service', 'slug' => 'office-cleaning-service', 'price' => 3500, 'provider_name' => 'CleanPro Dhaka'],
            ],
            'Plumbing' => [
                ['name' => 'Tap & Faucet Repair', 'slug' => 'tap-faucet-repair', 'price' => 500, 'provider_name' => 'AquaFix Plumbing'],
                ['name' => 'Water Heater Installation', 'slug' => 'water-heater-installation', 'price' => 2000, 'provider_name' => 'PipeMaster Services'],
                ['name' => 'Drain Cleaning Service', 'slug' => 'drain-cleaning-service', 'price' => 800, 'provider_name' => 'DrainCare BD'],
                ['name' => 'Toilet Repair & Installation', 'slug' => 'toilet-repair-installation', 'price' => 1500, 'provider_name' => 'AquaFix Plumbing'],
            ],
            'Electrical' => [
                ['name' => 'Wiring & Rewiring', 'slug' => 'wiring-rewiring', 'price' => 3000, 'provider_name' => 'VoltSafe Electric'],
                ['name' => 'Switch & Socket Installation', 'slug' => 'switch-socket-installation', 'price' => 600, 'provider_name' => 'BrightSpark Services'],
                ['name' => 'Ceiling Fan Installation', 'slug' => 'ceiling-fan-installation', 'price' => 800, 'provider_name' => 'FanFix Limited'],
                ['name' => 'Circuit Breaker Repair', 'slug' => 'circuit-breaker-repair', 'price' => 1200, 'provider_name' => 'VoltSafe Electric'],
            ],
            'Painting' => [
                ['name' => 'Interior Wall Painting', 'slug' => 'interior-wall-painting', 'price' => 5000, 'provider_name' => 'ColorCraft Painters'],
                ['name' => 'Exterior House Painting', 'slug' => 'exterior-house-painting', 'price' => 8000, 'provider_name' => 'BrushMaster Ltd'],
                ['name' => 'Wood Polish & Painting', 'slug' => 'wood-polish-painting', 'price' => 3500, 'provider_name' => 'ColorCraft Painters'],
                ['name' => 'Wallpaper Installation', 'slug' => 'wallpaper-installation', 'price' => 4000, 'provider_name' => 'WallStyle BD'],
            ],
            'Carpentry' => [
                ['name' => 'Custom Furniture Making', 'slug' => 'custom-furniture-making', 'price' => 4500, 'provider_name' => 'WoodCraft Carpentry'],
                ['name' => 'Door & Window Repair', 'slug' => 'door-window-repair', 'price' => 1500, 'provider_name' => 'FrameFix Services'],
                ['name' => 'Kitchen Cabinet Installation', 'slug' => 'kitchen-cabinet-installation', 'price' => 5000, 'provider_name' => 'WoodCraft Carpentry'],
                ['name' => 'Shelf & Rack Assembly', 'slug' => 'shelf-rack-assembly', 'price' => 800, 'provider_name' => 'AssemblyPro'],
            ],
            'Moving & Shifting' => [
                ['name' => 'Apartment Moving Service', 'slug' => 'apartment-moving-service', 'price' => 4000, 'provider_name' => 'SwiftMove Logistics'],
                ['name' => 'Office Relocation', 'slug' => 'office-relocation', 'price' => 8000, 'provider_name' => 'Corporate Movers BD'],
                ['name' => 'Packing & Unpacking Service', 'slug' => 'packing-unpacking-service', 'price' => 2500, 'provider_name' => 'PackMate Services'],
                ['name' => 'Vehicle Transport Service', 'slug' => 'vehicle-transport-service', 'price' => 5000, 'provider_name' => 'SwiftMove Logistics'],
            ],
            'Beauty & Spa' => [
                ['name' => 'Facial & Skin Care', 'slug' => 'facial-skin-care', 'price' => 1200, 'provider_name' => 'Glow Beauty Salon'],
                ['name' => 'Hair Cut & Styling', 'slug' => 'hair-cut-styling', 'price' => 800, 'provider_name' => 'StyleCraft Salon'],
                ['name' => 'Bridal Makeup Package', 'slug' => 'bridal-makeup-package', 'price' => 5000, 'provider_name' => 'Bridal Beauty Pro'],
                ['name' => 'Massage Therapy', 'slug' => 'massage-therapy', 'price' => 1500, 'provider_name' => 'Serenity Spa'],
            ],
            'Pest Control' => [
                ['name' => 'General Pest Control', 'slug' => 'general-pest-control', 'price' => 1500, 'provider_name' => 'PestGuard BD'],
                ['name' => 'Termite Treatment', 'slug' => 'termite-treatment', 'price' => 3500, 'provider_name' => 'TermiteShield Services'],
                ['name' => 'Bed Bug Extermination', 'slug' => 'bed-bug-extermination', 'price' => 2500, 'provider_name' => 'BugFree Solutions'],
                ['name' => 'Mosquito Control Service', 'slug' => 'mosquito-control-service', 'price' => 1000, 'provider_name' => 'PestGuard BD'],
            ],
            'Photography' => [
                ['name' => 'Event Photography', 'slug' => 'event-photography', 'price' => 4000, 'provider_name' => 'LensMaster Studio'],
                ['name' => 'Product Photography', 'slug' => 'product-photography', 'price' => 2500, 'provider_name' => 'ClickArt Media'],
                ['name' => 'Portrait Session', 'slug' => 'portrait-session', 'price' => 2000, 'provider_name' => 'PortraitPro'],
                ['name' => 'Videography Service', 'slug' => 'videography-service', 'price' => 6000, 'provider_name' => 'LensMaster Studio'],
            ],
            'AC Repair' => [
                ['name' => 'AC Installation', 'slug' => 'ac-installation', 'price' => 2000, 'provider_name' => 'CoolAir Services'],
                ['name' => 'AC Gas Refill', 'slug' => 'ac-gas-refill', 'price' => 1500, 'provider_name' => 'ChillZone Repair'],
                ['name' => 'AC Deep Cleaning', 'slug' => 'ac-deep-cleaning', 'price' => 1200, 'provider_name' => 'CoolAir Services'],
                ['name' => 'AC Compressor Repair', 'slug' => 'ac-compressor-repair', 'price' => 3000, 'provider_name' => 'AC Experts BD'],
            ],
            'Gardening' => [
                ['name' => 'Garden Design & Setup', 'slug' => 'garden-design-setup', 'price' => 3500, 'provider_name' => 'GreenThumb Gardens'],
                ['name' => 'Lawn Mowing Service', 'slug' => 'lawn-mowing-service', 'price' => 1000, 'provider_name' => 'TurfCare Plus'],
                ['name' => 'Plantation & Tree Care', 'slug' => 'plantation-tree-care', 'price' => 2000, 'provider_name' => 'NatureCare Services'],
                ['name' => 'Balcony Garden Setup', 'slug' => 'balcony-garden-setup', 'price' => 2500, 'provider_name' => 'GreenThumb Gardens'],
            ],
            'Cooking' => [
                ['name' => 'Home Chef Service (Daily)', 'slug' => 'home-chef-service-daily', 'price' => 3000, 'provider_name' => 'HomeChef BD'],
                ['name' => 'Party Catering (Per Person)', 'slug' => 'party-catering-per-person', 'price' => 800, 'provider_name' => 'FeastWorks Catering'],
                ['name' => 'Baking & Dessert Service', 'slug' => 'baking-dessert-service', 'price' => 1500, 'provider_name' => 'SweetTreats Bakery'],
                ['name' => 'Special Diet Meal Prep', 'slug' => 'special-diet-meal-prep', 'price' => 2500, 'provider_name' => 'NutriChef Services'],
            ],
        ];

        foreach ($services as $categoryName => $serviceList) {
            $category = Category::where('name', $categoryName)->first();
            if (!$category) {
                continue;
            }

            foreach ($serviceList as $serviceData) {
                Service::create(array_merge($serviceData, [
                    'category_id' => $category->id,
                    'description' => "Professional {$serviceData['name']} service provided by experienced {$categoryName} experts. Quality service guaranteed at affordable prices.",
                    'status' => true,
                ]));
            }
        }
    }
}
