<?php

namespace App\Repositories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;

class ProjectRepository
{
    public function getAllForUser(int $userId): Collection
    {
        return Project::where('user_id', $userId)
            ->with(['latestRevision'])
            ->orderBy('updated_at', 'desc')
            ->get();
    }

    public function findById(int $id): ?Project
    {
        return Project::with(['responses', 'revisions', 'user'])->find($id);
    }

    public function create(array $data): Project
    {
        return Project::create($data);
    }

    public function update(Project $project, array $data): bool
    {
        return $project->update($data);
    }

    public function delete(Project $project): bool
    {
        return $project->delete();
    }
}
