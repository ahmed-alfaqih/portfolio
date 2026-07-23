<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class ProjectService
{
    public function getAllProjects(?string $category = null): Collection
    {
        $query = Project::with('galleryImages')->orderBy('created_at', 'desc');

        if ($category && $category !== 'All') {
            $query->where(function ($q) use ($category) {
                $q->where('category', $category)
                  ->orWhereJsonContains('technologies', $category);
            });
        }

        return $query->get();
    }

    public function getProjectBySlug(string $slug): ?Project
    {
        return Project::with('galleryImages')->where('slug', $slug)->firstOrFail();
    }

    public function createProject(array $data): Project
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        return Project::create($data);
    }

    public function updateProject(Project $project, array $data): Project
    {
        if (isset($data['name']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        $project->update($data);
        return $project;
    }

    public function deleteProject(Project $project): bool
    {
        return $project->delete();
    }
}
