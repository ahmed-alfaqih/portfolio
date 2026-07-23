<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $projects = Project::whereNull('deleted_at')->orderBy('created_at', 'desc')->get();
        $skills = Skill::orderBy('sort_order', 'asc')->get()->groupBy('category');
        $experiences = Experience::orderBy('sort_order', 'asc')->get();
        $certificates = Certificate::all();
        $services = Service::orderBy('sort_order', 'asc')->get();
        $blogPosts = BlogPost::orderBy('published_at', 'desc')->get();

        return view('portfolio', compact(
            'projects',
            'skills',
            'experiences',
            'certificates',
            'services',
            'blogPosts'
        ));
    }
}
