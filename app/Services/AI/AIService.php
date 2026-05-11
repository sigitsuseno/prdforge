<?php

namespace App\Services\AI;

use App\Models\AIProvider;
use App\Services\AI\Drivers\MockDriver;
use Exception;

class AIService
{
    protected ?AIProvider $activeProvider = null;

    public function __construct()
    {
        $this->activeProvider = AIProvider::where('is_active', true)->first();
    }

    public function getDriver(): AIDriverInterface
    {
        if (!$this->activeProvider) {
            return new MockDriver();
        }

        return match ($this->activeProvider->driver) {
            'mock' => new MockDriver(),
            // 'openai' => new OpenAIDriver($this->activeProvider->api_key, $this->activeProvider->default_model),
            // 'anthropic' => new AnthropicDriver($this->activeProvider->api_key, $this->activeProvider->default_model),
            default => new MockDriver(),
        };
    }

    public function generate(string $prompt, array $options = []): array
    {
        $driver = $this->getDriver();
        return $driver->generate($prompt, $options);
    }
}
