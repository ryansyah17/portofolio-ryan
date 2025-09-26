<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\CV;
use App\Http\Requests\ProjectRequest;
use App\Http\Requests\CVRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $projectsCount = Project::count();
        $cvCount = CV::count();
        
        return view('admin.dashboard', compact('projectsCount', 'cvCount'));
    }
    
    // Projects Management
    public function projectsIndex()
    {
        $projects = Project::orderBy('order', 'asc')->get();
        
        return view('admin.projects.index', compact('projects'));
    }
    
    public function projectsCreate()
    {
        return view('admin.projects.create');
    }
    
    public function projectsStore(ProjectRequest $request)
    {
        $data = $request->validated();
        
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('projects', 'public');
        }
        
        Project::create($data);
        
        return redirect()->route('admin.projects.index')
            ->with('success', 'Project created successfully.');
    }
    
    public function projectsEdit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }
    
    public function projectsUpdate(ProjectRequest $request, Project $project)
    {
        $data = $request->validated();
        
        if ($request->hasFile('image')) {
            // Delete old image
            if ($project->image) {
                Storage::disk('public')->delete($project->image);
            }
            
            $data['image'] = $request->file('image')->store('projects', 'public');
        }
        
        $project->update($data);
        
        return redirect()->route('admin.projects.index')
            ->with('success', 'Project updated successfully.');
    }
    
    public function projectsDestroy(Project $project)
    {
        if ($project->image) {
            Storage::disk('public')->delete($project->image);
        }
        
        $project->delete();
        
        return redirect()->route('admin.projects.index')
            ->with('success', 'Project deleted successfully.');
    }
    
    // CV Management
    public function cvIndex()
    {
        $cv = CV::latest()->first();
        
        return view('admin.cv.index', compact('cv'));
    }
    
    public function cvEdit()
    {
        $cv = CV::latest()->first();
        
        return view('admin.cv.edit', compact('cv'));
    }
    
    public function cvUpdate(CVRequest $request)
{
    $data = $request->validated();
    
    // Process skills from string to array
    if (isset($data['skills']) && is_string($data['skills'])) {
        $skillsArray = array_map('trim', explode(',', $data['skills']));
        $data['skills'] = array_filter($skillsArray); // Remove empty values
    }
    
    $cv = CV::latest()->first();
    
    if ($request->hasFile('file')) {
        if ($cv && $cv->file_path) {
            Storage::disk('public')->delete($cv->file_path);
        }
        
        $data['file_path'] = $request->file('file')->store('cv', 'public');
    }
    
    if ($cv) {
        $cv->update($data);
    } else {
        CV::create($data);
    }
    
    return redirect()->route('admin.cv.index')
        ->with('success', 'CV berhasil diperbarui.');
}
}