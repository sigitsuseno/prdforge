<?php

namespace App\Services\AI\Drivers;

use App\Services\AI\AIDriverInterface;

class MockDriver implements AIDriverInterface
{
    public function generate(string $prompt, array $options = []): array
    {
        // Simulate AI delay
        usleep(500000);

        $content = "This is a mock AI response for the prompt: " . substr($prompt, 0, 50) . "...";

        // Logic for generating structured questions if the prompt looks like Step 1
        if (str_contains(strtolower($prompt), 'clarification questions')) {
            $content = json_encode([
                'Problem statement' => 'Who exactly faces this problem today?',
                'Target users' => 'What is the age range of your primary persona?',
                'Key features' => 'List the top 3 must-have features.',
                'User flow' => 'How does a user first discover the product?',
                'Constraints' => 'Are there any technical or budget limitations?',
                'Monetization' => 'How do you plan to charge for this?',
                'KPIs' => 'What is the one metric that matters most?',
                'Competitors' => 'Who are the top 2 players in this space?'
            ]);
        } elseif (str_contains(strtolower($prompt), 'generate prd')) {
            $content = "# Product Overview\nMock PRD for: " . ($options['title'] ?? 'New Project') . "\n\n# Problem Statement\nDetails about the problem.\n\n# Goals\n- Goal 1\n- Goal 2\n\n# Target Users\nPrimary and Secondary personas.\n\n# Functional Requirements\nFR1, FR2...\n\n# Non-functional Requirements\nPerformance, Security...\n\n# User Stories\nAs a user, I want...\n\n# Success Metrics\nConversion rate, churn...\n\n# Risks\nTechnical debt, market fit...\n\n# Roadmap\nPhase 1, Phase 2...\n\n# Revision Notes\nInitial version.";
        }

        return [
            'content' => $content,
            'tokens_in' => 100,
            'tokens_out' => 200,
        ];
    }
}
