<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['name' => 'Electrician',         'description' => 'Wiring, panel upgrades, fault-finding, and all electrical installations handled by certified experts.', 'icon' => 'M13 2L3 14h9l-1 8 10-12h-9l1-8z'],
            ['name' => 'Plumber',             'description' => 'Leak repairs, pipe fitting, tap installation, drainage cleaning, and more.', 'icon' => 'M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z'],
            ['name' => 'Carpenter',           'description' => 'Custom furniture, door fitting, modular kitchens, and wood repair by skilled carpenters.', 'icon' => 'M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z'],
            ['name' => 'AC & Refrigerator',   'description' => 'Installation, gas refilling, deep cleaning, and repairs for all AC and refrigerator brands.', 'icon' => 'M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01'],
            ['name' => 'Painter',             'description' => 'Interior and exterior painting with premium paints, texture work, and waterproofing.', 'icon' => 'M12 19l7-7 3 3-7 7-3-3zM18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z'],
            ['name' => 'CCTV Installation',   'description' => '4–16 camera HD surveillance setups with night vision, DVR configuration, and remote access.', 'icon' => 'M15 10a5 5 0 0 1-5 5H5l-3 3V8a5 5 0 0 1 5-5h3'],
            ['name' => 'Deep Cleaning',       'description' => 'Comprehensive home and office deep cleaning including kitchen, bathroom, sofa, and carpet.', 'icon' => 'M12 2a10 10 0 0 1 10 10c0 5.52-4.48 10-10 10S2 17.52 2 12 6.48 2 12 2zM8 14s1.5 2 4 2 4-2 4-2'],
            ['name' => 'Interior Design',     'description' => 'Space planning, modular furniture, false ceilings, lighting, and full interior makeovers.', 'icon' => 'M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1zM4 22v-7'],
            ['name' => 'Construction',        'description' => 'Civil work, tiling, waterproofing, renovation, and structural repairs by verified contractors.', 'icon' => 'M2 20h20M17 20V4a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v16'],
            ['name' => 'Grill & Fabrication', 'description' => 'Window grills, safety doors, railing, and custom MS/SS fabrication work.', 'icon' => 'M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2v-4M9 21H5a2 2 0 0 0-2-2v-4m0 0h18'],
            ['name' => 'Salon at Home',       'description' => 'Haircut, threading, waxing, facials, and beauty treatments at your doorstep by trained professionals.', 'icon' => 'M6 3v7a6 6 0 0 0 6 6 6 6 0 0 0 6-6V3M4 21h16'],
            ['name' => 'Sofa & Upholstery',   'description' => 'Sofa cleaning, refilling, re-upholstery, and fabric replacement for all types of furniture.', 'icon' => 'M20 9V7a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v2M4 9h16v11a2 2 0 0 0 2 2v1H2v-1a2 2 0 0 0 2-2V9z'],
        ];

        foreach ($services as $i => $service) {
            Service::firstOrCreate(
                ['name' => $service['name']],
                array_merge($service, ['sort_order' => ($i + 1) * 10])
            );
        }
    }
}
