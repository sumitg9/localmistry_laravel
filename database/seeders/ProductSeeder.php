<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name'        => 'Home Electrical Kit',
                'category'    => 'electrical',
                'description' => 'All-in-one electrical repair kit with insulated tools, wire stripper, tester, and safety gloves.',
                'price'       => 499,
                'rating'      => 5,
                'badge'       => 'Bestseller',
                'badge_class' => 'bg-gold/90 text-white',
                'action'      => 'Buy Kit',
                'svg'         => '<svg class="h-20 w-20 text-yellow-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>',
            ],
            [
                'name'        => 'MCB Circuit Breaker Kit',
                'category'    => 'electrical',
                'description' => 'Premium 6A–32A MCB set with DIN rail mount and surge protection accessories.',
                'price'       => 749,
                'rating'      => 4,
                'badge'       => 'Popular',
                'badge_class' => 'bg-blue-600 text-white',
                'action'      => 'Buy Kit',
                'svg'         => '<svg class="h-20 w-20 text-blue-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="18" rx="2"/><path d="M8 7v10M12 7v10M16 7v10M2 12h20"/></svg>',
            ],
            [
                'name'        => 'Plumbing Repair Kit',
                'category'    => 'plumbing',
                'description' => 'Professional plumbing kit with pipe cutter, wrench, Teflon tape, and compression fittings.',
                'price'       => 599,
                'rating'      => 4,
                'badge'       => 'Top Rated',
                'badge_class' => 'bg-green-600 text-white',
                'action'      => 'Buy Kit',
                'svg'         => '<svg class="h-20 w-20 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>',
            ],
            [
                'name'        => 'Drain Cleaning Kit',
                'category'    => 'plumbing',
                'description' => 'Flexible drain snake with power drill attachment for clearing stubborn blockages.',
                'price'       => 399,
                'rating'      => 4,
                'badge'       => 'Value Pick',
                'badge_class' => 'bg-purple-600 text-white',
                'action'      => 'Buy Kit',
                'svg'         => '<svg class="h-20 w-20 text-purple-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22V12M12 12C12 7 6 4 6 4s0 5 6 8zM12 12c0-5 6-8 6-8s0 5-6 8z"/><path d="M5 19a7 7 0 0 1 14 0"/></svg>',
            ],
            [
                'name'        => 'Home Deep Clean Package',
                'category'    => 'cleaning',
                'description' => 'Full-home cleaning supplies bundle — eco-friendly floor cleaner, scrubbers, mop, and microfibre cloths.',
                'price'       => 849,
                'rating'      => 5,
                'badge'       => 'Eco Friendly',
                'badge_class' => 'bg-emerald-600 text-white',
                'action'      => 'Buy Package',
                'svg'         => '<svg class="h-20 w-20 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
            ],
            [
                'name'        => 'Steam Cleaning Kit',
                'category'    => 'cleaning',
                'description' => 'Portable steam cleaner for sofa, upholstery, tiles, and kitchen surfaces. Chemical-free deep clean.',
                'price'       => 1299,
                'rating'      => 5,
                'badge'       => 'Premium',
                'badge_class' => 'bg-navy text-white',
                'action'      => 'Buy Kit',
                'svg'         => '<svg class="h-20 w-20 text-sky-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2h8l1 7H7L8 2z"/><path d="M7 9v6a5 5 0 0 0 10 0V9"/><path d="M9 14c0 1 .5 2 2 2s2-1 2-2"/></svg>',
            ],
            [
                'name'        => 'Carpenter Starter Kit',
                'category'    => 'carpentry',
                'description' => 'Essential woodworking tools — hammer, chisels, hand saw, measuring tape, and spirit level.',
                'price'       => 899,
                'rating'      => 4,
                'badge'       => 'Bestseller',
                'badge_class' => 'bg-gold/90 text-white',
                'action'      => 'Buy Kit',
                'svg'         => '<svg class="h-20 w-20 text-amber-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 12l-8.5 8.5a2.12 2.12 0 0 1-3-3L12 9"/><path d="M17.64 15L22 10.64"/><path d="M20.91 11.7l-1.25-1.25c-.6-.6-.93-1.4-.93-2.25v-.86L16.01 5.6a5.009 5.009 0 0 0-6.22.77l1.77 1.77 1.41-1.41 1.41 1.41-1.41 1.41 1.41 1.41-1.41 1.41 1.41 1.41c.97.97 2.56.97 3.54 0z"/></svg>',
            ],
            [
                'name'        => 'Premium Wood Polish Kit',
                'category'    => 'carpentry',
                'description' => 'Professional wood polish, sandpaper set, wood filler, and brushes for furniture restoration.',
                'price'       => 549,
                'rating'      => 5,
                'badge'       => 'Top Rated',
                'badge_class' => 'bg-green-600 text-white',
                'action'      => 'Buy Kit',
                'svg'         => '<svg class="h-20 w-20 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>',
            ],
            [
                'name'        => 'CCTV Setup Package – 4 Cam',
                'category'    => 'security',
                'description' => '1080p outdoor cameras, 1TB DVR, cables, and professional installation by certified technicians.',
                'price'       => 2499,
                'rating'      => 5,
                'badge'       => 'Popular',
                'badge_class' => 'bg-blue-600 text-white',
                'action'      => 'Book Setup',
                'svg'         => '<svg class="h-20 w-20 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M23 7l-7 5 7 5V7z"/><rect x="1" y="5" width="15" height="14" rx="2"/></svg>',
            ],
            [
                'name'        => 'Smart Wi-Fi Door Lock',
                'category'    => 'security',
                'description' => 'Fingerprint + PIN + app-controlled smart door lock with auto-lock and intruder alert feature.',
                'price'       => 3299,
                'rating'      => 5,
                'badge'       => 'Premium',
                'badge_class' => 'bg-navy text-white',
                'action'      => 'Buy Lock',
                'svg'         => '<svg class="h-20 w-20 text-indigo-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/><circle cx="12" cy="16" r="1"/></svg>',
            ],
            [
                'name'        => 'Pro Power Drill Rental',
                'category'    => 'tools',
                'description' => '800W corded drill with 10mm chuck, drill bits set, carry case — available for daily or weekly rental.',
                'price'       => 299,
                'rating'      => 4,
                'badge'       => 'Rent',
                'badge_class' => 'bg-orange-500 text-white',
                'action'      => 'Rent Now',
                'svg'         => '<svg class="h-20 w-20 text-orange-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>',
            ],
            [
                'name'        => 'Angle Grinder Rental',
                'category'    => 'tools',
                'description' => '850W angle grinder with cutting and grinding discs — perfect for metal cutting, tiling, and masonry work.',
                'price'       => 249,
                'rating'      => 4,
                'badge'       => 'Rent',
                'badge_class' => 'bg-orange-500 text-white',
                'action'      => 'Rent Now',
                'svg'         => '<svg class="h-20 w-20 text-orange-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="3"/><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>',
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(['name' => $product['name']], $product);
        }
    }
}
