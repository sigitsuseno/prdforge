<?php

namespace App\Jobs;

use App\Models\Project;
use App\Services\PRDGeneratorService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class GenerateQuestionsJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public Project $project)
    {
    }

    /**
     * Execute the job.
     */
    public function handle(PRDGeneratorService $service): void
    {
        $service->generateClarificationQuestions($this->project);
    }
}
