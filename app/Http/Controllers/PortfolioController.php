<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\CV;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PortfolioController extends Controller
{
    public function index()
    {
        try {
            $projects = Project::where('is_active', true)
                ->orderBy('order', 'asc')
                ->get();
            
            $cv = CV::latest()->first();
            
        } catch (\Exception $e) {
            Log::error('Error loading portfolio data: ' . $e->getMessage());
            
            // Fallback data jika database error
            $projects = collect([]);
            $cv = null;
        }
        
        return view('portfolio.index', compact('projects', 'cv'));
    }
    
    public function cv()
    {
        try {
            $cv = CV::latest()->first();
        } catch (\Exception $e) {
            Log::error('Error loading CV: ' . $e->getMessage());
            $cv = null;
        }
        
        return view('portfolio.cv', compact('cv'));
    }
}