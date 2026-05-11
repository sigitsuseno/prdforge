<?php

namespace App\Http\Controllers;

use App\Jobs\GeneratePRDJob;
use App\Jobs\GenerateQuestionsJob;
use App\Models\Project;
use App\Models\ProjectResponse;
use App\Repositories\ProjectRepository;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProjectController extends Controller
{
    public function __construct(protected ProjectRepository $repository)
    {
    }

    public function index()
    {
        return Inertia::render('Projects/Index', [
            'projects' => $this->repository->getAllForUser(auth()->id()),
        ]);
    }

    public function create()
    {
        return Inertia::render('Projects/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $project = $this->repository->create([
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'status' => 'generating_questions',
            'current_step' => 1,
        ]);

        GenerateQuestionsJob::dispatch($project);

        return redirect()->route('projects.show', $project->id);
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);

        return Inertia::render('Projects/Show', [
            'project' => $project->load(['responses', 'revisions', 'latestRevision']),
        ]);
    }

    public function submitAnswers(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $request->validate([
            'answers' => 'required|array',
            'answers.*.id' => 'required|exists:project_responses,id',
            'answers.*.answer' => 'required|string',
        ]);

        foreach ($request->answers as $answerData) {
            ProjectResponse::where('id', $answerData['id'])
                ->where('project_id', $project->id)
                ->update(['answer' => $answerData['answer']]);
        }

        $project->update(['status' => 'generating_prd', 'current_step' => 4]);

        GeneratePRDJob::dispatch($project);

        return redirect()->back();
    }
}
