<?php
// AI usage planted on purpose: see expected-findings.json. Nothing here runs.

use Anthropic\Client as AnthropicClient;
use OpenAI\Client;

// We compared gpt-4-turbo last year and dropped it (a comment is not usage).
const PRINTER_MODEL = 'LaserJet-4000';

function chat(): string
{
    $client = OpenAI::client(getenv('OPENAI_API_KEY'));
    $r = $client->chat()->create([
        'model' => 'gpt-4o-mini',
        'messages' => [['role' => 'user', 'content' => 'hello']],
    ]);
    $client->embeddings()->create(['model' => 'text-embedding-3-small', 'input' => 'hello']);
    return $r->choices[0]->message->content;
}

function claude(AnthropicClient $client)
{
    return $client->messages->create(['model' => 'claude-sonnet-4-5', 'max_tokens' => 256, 'messages' => []]);
}

function local_model()
{
    return file_get_contents('http://localhost:11434/api/chat', false, stream_context_create(['http' => [
        'method' => 'POST',
        'content' => json_encode(['model' => 'llama3.1:8b', 'messages' => []]),
    ]]));
}

function direct()
{
    return file_get_contents('https://api.mistral.ai/v1/chat/completions');
}
