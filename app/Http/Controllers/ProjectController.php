<?php

namespace App\Http\Controllers;

use App\Services\ProjectService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    protected ProjectService $projectService;

    public function __construct(ProjectService $projectService)
    {
        $this->projectService = $projectService;
    }

    public function index(Request $request): JsonResponse
    {
        $category = $request->query('category');
        $projects = $this->projectService->getAllProjects($category);
        return response()->json($projects);
    }

    public function show(string $slug): JsonResponse
    {
        $project = $this->projectService->getProjectBySlug($slug);
        return response()->json($project);
    }
}
