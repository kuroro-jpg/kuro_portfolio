<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use App\Models\About;
use App\Models\Experience;
use App\Models\Service;
use App\Models\Project;
use App\Models\Testimonial;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function editHero()
    {
        $hero = Hero::first();
        return view('admin.hero.edit', compact('hero'));
    }

    public function updateHero(Request $request)
    {
        $hero = Hero::first();
        $data = $request->validate([
            'title' => 'required',
            'subtitle' => 'nullable',
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('background_image')) {
            $imageName = time() . '.' . $request->background_image->extension();
            $request->background_image->move(public_path('uploads'), $imageName);
            $data['background_image'] = 'uploads/' . $imageName;
        }

        $hero->update($data);
        return back()->with('success', 'Hero section updated successfully.');
    }

    public function editAbout()
    {
        $about = About::first();
        return view('admin.about.edit', compact('about'));
    }

    public function updateAbout(Request $request)
    {
        $about = About::first();
        $data = $request->validate([
            'subhead' => 'required',
            'title' => 'required',
            'description' => 'required',
            'profile_pic' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('profile_pic')) {
            $imageName = time() . '.' . $request->profile_pic->extension();
            $request->profile_pic->move(public_path('uploads'), $imageName);
            $data['profile_pic'] = 'uploads/' . $imageName;
        }

        $about->update($data);
        return back()->with('success', 'About section updated successfully.');
    }

    public function listExperiences()
    {
        $experiences = Experience::all();
        return view('admin.experiences.index', compact('experiences'));
    }

    public function create()
    {
        return view('admin.experiences.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'company' => 'required',
            'position' => 'required',
            'timeframe' => 'required',
            'description' => 'required',
        ]);

        Experience::create($data);
        return redirect()->route('admin.experiences.index')->with('success', 'Experience added successfully.');
    }

    public function edit(Experience $experience)
    {
        return view('admin.experiences.edit', compact('experience'));
    }

    public function update(Request $request, Experience $experience)
    {
        $data = $request->validate([
            'company' => 'required',
            'position' => 'required',
            'timeframe' => 'required',
            'description' => 'required',
        ]);

        $experience->update($data);
        return redirect()->route('admin.experiences.index')->with('success', 'Experience updated successfully.');
    }
// Services
public function listServices()
{
    $services = Service::all();
    return view('admin.services.index', compact('services'));
}

public function createService()
{
    return view('admin.services.create');
}

public function storeService(Request $request)
{
    $data = $request->validate([
        'title' => 'required',
        'description' => 'required',
    ]);
    Service::create($data);
    return redirect()->route('admin.services.index')->with('success', 'Service added successfully.');
}

public function editService(Service $service)
{
    return view('admin.services.edit', compact('service'));
}

public function updateService(Request $request, Service $service)
{
    $data = $request->validate([
        'title' => 'required',
        'description' => 'required',
    ]);
    $service->update($data);
    return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
}

public function deleteService(Service $service)
{
    $service->delete();
    return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully.');
}

// Projects
public function listProjects()
{
    $projects = Project::all();
    return view('admin.projects.index', compact('projects'));
}

public function createProject()
{
    return view('admin.projects.create');
}

public function storeProject(Request $request)
{
    $data = $request->validate([
        'title' => 'required',
        'category' => 'required',
        'thumbnail' => 'required|image',
        'image' => 'required|image',
        'link' => 'nullable|url',
        'description' => 'nullable',
    ]);

    if ($request->hasFile('thumbnail')) {
        $imageName = 'thumb_' . time() . '.' . $request->thumbnail->extension();
        $request->thumbnail->move(public_path('uploads'), $imageName);
        $data['thumbnail'] = 'uploads/' . $imageName;
    }

    if ($request->hasFile('image')) {
        $imageName = 'full_' . time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads'), $imageName);
        $data['image'] = 'uploads/' . $imageName;
    }

    Project::create($data);
    return redirect()->route('admin.projects.index')->with('success', 'Project added successfully.');
}

public function editProject(Project $project)
{
    return view('admin.projects.edit', compact('project'));
}

public function updateProject(Request $request, Project $project)
{
    $data = $request->validate([
        'title' => 'required',
        'category' => 'required',
        'thumbnail' => 'nullable|image',
        'image' => 'nullable|image',
        'link' => 'nullable|url',
        'description' => 'nullable',
    ]);

    if ($request->hasFile('thumbnail')) {
        $imageName = 'thumb_' . time() . '.' . $request->thumbnail->extension();
        $request->thumbnail->move(public_path('uploads'), $imageName);
        $data['thumbnail'] = 'uploads/' . $imageName;
    }

    if ($request->hasFile('image')) {
        $imageName = 'full_' . time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads'), $imageName);
        $data['image'] = 'uploads/' . $imageName;
    }

    $project->update($data);
    return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully.');
}

public function deleteProject(Project $project)
{
    $project->delete();
    return redirect()->route('admin.projects.index')->with('success', 'Project deleted successfully.');
}

// Testimonials
public function listTestimonials()
{
    $testimonials = Testimonial::all();
    return view('admin.testimonials.index', compact('testimonials'));
}

public function createTestimonial()
{
    return view('admin.testimonials.create');
}

public function storeTestimonial(Request $request)
{
    $data = $request->validate([
        'author' => 'required',
        'position' => 'required',
        'quote' => 'required',
        'avatar' => 'nullable|image',
    ]);

    if ($request->hasFile('avatar')) {
        $imageName = 'avatar_' . time() . '.' . $request->avatar->extension();
        $request->avatar->move(public_path('uploads'), $imageName);
        $data['avatar'] = 'uploads/' . $imageName;
    }

    Testimonial::create($data);
    return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial added successfully.');
}

public function editTestimonial(Testimonial $testimonial)
{
    return view('admin.testimonials.edit', compact('testimonial'));
}

public function updateTestimonial(Request $request, Testimonial $testimonial)
{
    $data = $request->validate([
        'author' => 'required',
        'position' => 'required',
        'quote' => 'required',
        'avatar' => 'nullable|image',
    ]);

    if ($request->hasFile('avatar')) {
        $imageName = 'avatar_' . time() . '.' . $request->avatar->extension();
        $request->avatar->move(public_path('uploads'), $imageName);
        $data['avatar'] = 'uploads/' . $imageName;
    }

    $testimonial->update($data);
    return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated successfully.');
}

public function deleteTestimonial(Testimonial $testimonial)
{
    $testimonial->delete();
    return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial deleted successfully.');
}

// Settings
public function editSettings()
{
    $settings = Setting::pluck('value', 'key')->toArray();
    return view('admin.settings.edit', compact('settings'));
}

public function updateSettings(Request $request)
{
    $data = $request->except('_token');
    foreach ($data as $key => $value) {
        Setting::updateOrCreate(['key' => $key], ['value' => $value]);
    }
    return back()->with('success', 'Settings updated successfully.');
}
}
