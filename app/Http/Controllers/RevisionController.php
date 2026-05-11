<?php

namespace App\Http\Controllers;

use App\Jobs\GeneratePRDJob;
use App\Models\Project;
use App\Models\Revision;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class RevisionController extends Controller
{
    public function regenerate(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'feedback' => 'required|string',
        ]);

        $project->update(['status' => 'generating_revision']);

        GeneratePRDJob::dispatch($project, $validated['feedback']);

        return redirect()->back();
    }

    public function download(Revision $revision)
    {
        $this->authorize('view', $revision->project);

        $filename = "PRD-{$revision->project->title}-v{$revision->version_number}.md";
        
        return Response::make($revision->content, 200, [
            'Content-Type' => 'text/markdown',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
