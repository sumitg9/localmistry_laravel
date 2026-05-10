<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Service;

class HomeController extends Controller
{
    public function index()
    {
        $jobs = [
            [
                'title'       => 'Account Executive Required',
                'location'    => 'Mumbai',
                'type'        => 'Fulltime',
                'badge'       => 'Featured',
                'badge_class' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300',
                'description' => 'Looking for a confident account executive to manage client relationships and drive service bookings.',
                'rate'        => '₹25',
            ],
            [
                'title'       => 'Project Manager Required',
                'location'    => 'Bengaluru',
                'type'        => 'Contract',
                'badge'       => 'Urgent',
                'badge_class' => 'bg-gold/10 text-gold',
                'description' => 'Seeking a proactive project manager to oversee multiple service delivery streams across zones.',
                'rate'        => '₹25',
            ],
            [
                'title'       => 'Electrician Required in Delhi',
                'location'    => 'Delhi NCR',
                'type'        => 'Gig',
                'badge'       => 'Open',
                'badge_class' => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
                'description' => 'Licensed electrician needed for residential panel upgrade and fault-finding in East Delhi.',
                'rate'        => '₹25',
            ],
            [
                'title'       => 'Librarian Required in Delhi',
                'location'    => 'Delhi',
                'type'        => 'Parttime',
                'badge'       => 'Featured',
                'badge_class' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300',
                'description' => 'A reputed school in South Delhi is hiring a part-time librarian with good organisation skills.',
                'rate'        => '₹25',
            ],
            [
                'title'       => 'Nursing Assistant Hospital',
                'location'    => 'Pune',
                'type'        => 'Fulltime',
                'badge'       => 'Urgent',
                'badge_class' => 'bg-gold/10 text-gold',
                'description' => 'Certified nursing assistants needed for a growing private hospital in Pune.',
                'rate'        => '₹25',
            ],
            [
                'title'       => 'Freelance Sales Required',
                'location'    => 'Chennai',
                'type'        => 'Remote',
                'badge'       => 'Open',
                'badge_class' => 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300',
                'description' => 'Remote freelance sales role to acquire new service clients across South India.',
                'rate'        => '₹25',
            ],
        ];

        $testimonials = [
            [
                'name'  => 'Priya Malhotra',
                'role'  => 'Homeowner · Mumbai',
                'quote' => 'It was a great experience from start to finish. The electrician was professional, punctual, and fixed everything in one visit. I will definitely book again!',
            ],
            [
                'name'  => 'Arjun Sethi',
                'role'  => 'Product Designer · Delhi NCR',
                'quote' => 'Booked sofa cleaning and AC servicing together — both teams were excellent and the bundled pricing was a clear win. Highly recommend LocalMistry.',
            ],
            [
                'name'  => 'Meera Nair',
                'role'  => 'Marketing Lead · Bengaluru',
                'quote' => 'Found a skilled carpenter in minutes. The booking flow is very smooth on mobile, and the finished woodwork exceeded my expectations completely.',
            ],
            [
                'name'  => 'Rahul Kapoor',
                'role'  => 'Business Owner · Pune',
                'quote' => 'The false ceiling work done by LocalMistry\'s team was absolutely stunning. Very neat finish, on-time delivery, and the price was fair. Will use again!',
            ],
            [
                'name'  => 'Sunita Verma',
                'role'  => 'Retired Teacher · Ahmedabad',
                'quote' => 'Got my CCTV installed quickly and professionally. The technician explained everything clearly and the cameras are working perfectly. Superb service!',
            ],
        ];

        $categories = Category::active()->orderBy('sort_order')->orderBy('id')->get();

        return view('home', compact('jobs', 'testimonials', 'categories'));
    }

    public function services()
    {
        $services = Service::where('active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->toArray();

        return view('services', compact('services'));
    }

    public function about()
    {
        return view('about');
    }

    public function privacy()
    {
        return view('privacy');
    }

    public function terms()
    {
        return view('terms');
    }
}
