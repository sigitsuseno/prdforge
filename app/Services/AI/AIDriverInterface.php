<?php

namespace App\Services\AI;

interface AIDriverInterface
{
    /**
     * Generate text based on a prompt.
     *
     * @param string $prompt
     * @param array $options
     * @return array [ 'content' => string, 'tokens_in' => int, 'tokens_out' => int ]
     */
    public function generate(string $prompt, array $options = []): array;
}
