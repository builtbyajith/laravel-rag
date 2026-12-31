<?php

use App\Ai\Agents\DocumentAssistant;
use App\Models\Document;
use App\Services\RagService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('rag-app', [
        'documents' => Document::latest()->get(),
    ]);
});

Route::post('/documents', function (Request $request, RagService $rag) {
    set_time_limit(180);

    $request->validate([
        'pdf' => 'required|file|mimes:pdf|max:5120', // 5 MB guardrail cap
    ]);

    $doc = $rag->ingestPdf($request->file('pdf'));

    return back()->with('status', "Indexed '{$doc->title}' ({$doc->total_pages} pages) into vector DB!");
});

Route::post('/ask', function (Request $request, RagService $rag) {
    $request->validate([
        'question' => 'required|string|max:500',
    ]);

    $chunks = $rag->searchSimilarChunks($request->question, 4);

    if ($chunks->isEmpty()) {
        return back()->with('answer', 'Please upload at least one PDF document first.');
    }

    $agent = new DocumentAssistant($chunks);
    $response = $agent->prompt($request->question);

    $sources = $chunks->map(fn ($chunk) => [
        'title'       => $chunk->document->title,
        'page_number' => $chunk->page_number,
        'distance'    => $chunk->distance,
        'content'     => $chunk->content,
    ])->all();

    return back()
        ->withInput()
        ->with('answer', $response->text)
        ->with('sources', $sources);
})->middleware('throttle:15,1'); // Guardrail: max 15 queries/minute
