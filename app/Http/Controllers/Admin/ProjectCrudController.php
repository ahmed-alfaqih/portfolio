<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectStoreRequest;
use App\Models\Project;
use App\Services\ProjectService;
use Illuminate\Http\JsonResponse;

class ProjectCrudController extends Controller
{
    protected ProjectService $projectService;

    public function __construct(ProjectService $projectService)
    {
        $this->projectService = $projectService;
    }

    public function store(ProjectStoreRequest $request): JsonResponse
    {
        $project = $this->projectService->createProject($request->validated());
        return response()->json(['success' => true, 'project' => $project], 201);
    }

    public function destroy(string $id): JsonResponse
    {
        $project = Project::findOrFail($id);
        $this->projectService->deleteProject($project);
        return response()->json(['success' => true, 'message' => 'Project deleted']);
    }
}
