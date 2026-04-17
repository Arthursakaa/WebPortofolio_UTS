<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Skill;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $projectsCount = Project::count();
        $skillsCount = Skill::count();
        return view('admin.dashboard', compact('projectsCount', 'skillsCount'));
    }

    // Projects CRUD
    public function index()
    {
        $projects = Project::all();
        $skills = Skill::all();
        if(request()->routeIs('admin.skills.index')){
             return view('admin.skills', compact('skills'));
        }
        return view('admin.projects', compact('projects'));
    }

    public function create()
    {
        // For modals, not used
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'tech_stack' => 'required',
            'year' => 'required|integer',
            'detail_link' => 'nullable|url',
            'live_link' => 'nullable|url',
        ]);
        $data['tech_stack'] = explode(',', $request->tech_stack);

        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('projects', 'public');
            $data['thumbnail'] = '/storage/' . $path;
        }

        Project::create($data);
        return back()->with('success', 'Project added.');
    }

    public function edit($id)
    {
        // For modals, not used
    }

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);
        $data = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'tech_stack' => 'required',
            'year' => 'required|integer',
            'detail_link' => 'nullable|url',
            'live_link' => 'nullable|url',
        ]);
        $data['tech_stack'] = explode(',', $request->tech_stack);

        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('projects', 'public');
            $data['thumbnail'] = '/storage/' . $path;
        }

        $project->update($data);
        return back()->with('success', 'Project updated.');
    }

    public function destroy($id)
    {
        Project::findOrFail($id)->delete();
        return back()->with('success', 'Project deleted.');
    }

    // Skills CRUD
    public function storeSkill(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'category' => 'required',
            'icon' => 'nullable',
        ]);
        Skill::create($data);
        return back()->with('success', 'Skill added.');
    }

    public function destroySkill($id)
    {
        Skill::findOrFail($id)->delete();
        return back()->with('success', 'Skill deleted.');
    }

    // Settings
    public function settings()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $data = $request->except(['_token', 'profile_photo_file']);
        
        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        if ($request->hasFile('profile_photo_file')) {
            $path = $request->file('profile_photo_file')->store('profile', 'public');
            Setting::updateOrCreate(['key' => 'profile_photo'], ['value' => '/storage/' . $path]);
        }

        return back()->with('success', 'Settings updated.');
    }
}
