<?php

namespace App\Services;

use App\Models\BlogPost;
use App\Models\Certificate;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;

class SearchService
{
    public function globalSearch(string $query): array
    {
        $q = strtolower(trim($query));
        if (strlen($q) < 2) {
            return [
                'projects' => [],
                'blog' => [],
                'skills' => [],
                'certificates' => [],
                'services' => [],
            ];
        }

        return [
            'projects' => Project::where('name', 'like', "%{$q}%")
                ->orWhere('short_description', 'like', "%{$q}%")
                ->orWhere('category', 'like', "%{$q}%")
                ->get(),
            'blog' => BlogPost::where('title', 'like', "%{$q}%")
                ->orWhere('summary', 'like', "%{$q}%")
                ->get(),
            'skills' => Skill::where('name', 'like', "%{$q}%")
                ->orWhere('category', 'like', "%{$q}%")
                ->get(),
            'certificates' => Certificate::where('title', 'like', "%{$q}%")
                ->orWhere('issuer', 'like', "%{$q}%")
                ->get(),
            'services' => Service::where('title', 'like', "%{$q}%")
                ->orWhere('description', 'like', "%{$q}%")
                ->get(),
        ];
    }
}
