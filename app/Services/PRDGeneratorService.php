<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectResponse;
use App\Models\Revision;
use App\Services\AI\AIService;
use Illuminate\Support\Facades\DB;

class PRDGeneratorService
{
    public function __construct(protected AIService $aiService)
    {
    }

    /**
     * Step 2: Generate clarification questions based on the initial idea.
     */
    public function generateClarificationQuestions(Project $project): void
    {
        $prompt = "As an expert Product Manager, generate 8 structured clarification questions for the following product idea:\n\n" . 
                  "Title: {$project->title}\n" .
                  "Description: {$project->description}\n\n" .
                  "Please provide one question for each category: Problem statement, Target users, Key features, User flow, Constraints, Monetization, KPIs, Competitors.\n" .
                  "Format the response as a JSON object where keys are categories and values are questions.";

        $result = $this->aiService->generate($prompt);
        $questions = json_decode($result['content'], true);

        if ($questions) {
            DB::transaction(function () use ($project, $questions) {
                foreach ($questions as $category => $question) {
                    ProjectResponse::create([
                        'project_id' => $project->id,
                        'category' => $category,
                        'question' => $question,
                    ]);
                }
                $project->update(['status' => 'pending_clarification', 'current_step' => 2]);
            });
        }
    }

    /**
     * Step 5: Generate the PRD Markdown.
     */
    public function generatePRD(Project $project, ?string $feedback = null): Revision
    {
        $responses = $project->responses->map(fn($r) => "{$r->category}: {$r->answer}")->implode("\n");
        
        $prompt = "Generate a comprehensive PRD in Markdown format for the following product:\n\n" .
                  "Title: {$project->title}\n" .
                  "Description: {$project->description}\n\n" .
                  "User Responses:\n{$responses}\n\n";
        
        if ($feedback) {
            $prompt .= "User Feedback for Revision: {$feedback}\n\n";
            $latestRevision = $project->latestRevision;
            if ($latestRevision) {
                $prompt .= "Current PRD Content:\n{$latestRevision->content}\n\n";
            }
        }

        $prompt .= "The PRD must include the following sections:\n" .
                   "# Product Overview\n# Problem Statement\n# Goals\n# Target Users\n# Functional Requirements\n# Non-functional Requirements\n# User Stories\n# Success Metrics\n# Risks\n# Roadmap\n# Revision Notes";

        $result = $this->aiService->generate($prompt, ['title' => $project->title]);

        return DB::transaction(function () use ($project, $result, $feedback) {
            $version = ($project->revisions()->max('version_number') ?? 0) + 1;
            
            $revision = Revision::create([
                'project_id' => $project->id,
                'version_number' => $version,
                'content' => $result['content'],
                'feedback' => $feedback,
            ]);

            $project->update(['status' => 'completed', 'current_step' => 5]);
            
            return $revision;
        });
    }
}
