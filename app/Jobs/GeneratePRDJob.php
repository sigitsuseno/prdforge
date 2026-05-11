<?php

namespace App\Jobs;

use App\Models\Project;
use App\Services\PRDGeneratorService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class GeneratePRDJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Project $project,
        public ?string $feedback = null
    ) {
    }

    /**
     * Execute the job.
     */
    public function handle(PRDGeneratorService $service): void
    {
        $service->generatePRD($this->project, $this->feedback);
    }
}
