<?php

namespace App\Ai\Agents;

use Illuminate\Support\Collection;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Enums\Lab;
use Laravel\Ai\Promptable;

class DocumentAssistant implements Agent
{
    use Promptable;

    public function __construct(
        protected Collection $chunks
    ) {}

    public function instructions(): string
    {
        $contextBlock = $this->chunks->map(function ($chunk, $i) {
            $docName = $chunk->document->title;
            return "--- SOURCE " . ($i + 1) . ": [{$docName}, Page {$chunk->page_number}] ---\n{$chunk->content}";
        })->implode("\n\n");

        return <<<PROMPT
You are a strict enterprise document assistant.
Answer the user's question using ONLY the numbered sources below.

Rules:
1. Do NOT use outside knowledge.
2. If the answer is not in the sources, reply: "I cannot find this information in the uploaded documents."
3. Cite every claim inline using [DocumentName, Page X].

RETRIEVED SOURCES:
{$contextBlock}
PROMPT;
    }

    public function provider(): string
    {
        return Lab::Groq->value;
    }
}
