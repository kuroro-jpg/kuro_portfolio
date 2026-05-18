<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Hero;
use App\Models\About;
use App\Models\Experience;
use App\Models\Service;
use App\Models\Project;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();
        $hero = Hero::first();
        if (!$hero) {
            $hero = new Hero([
                'background_image' => 'images/hero-bg-3000.jpg',
                'title' => 'Welcome to my portfolio.',
                'subtitle' => '',
            ]);
        }
        $about = About::first();
        $experiences = Experience::all();
        $services = Service::all();
        $projects = Project::all();
        $testimonials = Testimonial::all();

        return view('index', compact('settings', 'hero', 'about', 'experiences', 'services', 'projects', 'testimonials'));
    }
}
