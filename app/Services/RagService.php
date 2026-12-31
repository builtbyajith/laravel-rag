<?php

namespace App\Services;

use App\Models\Document;
use App\Models\DocumentChunk;
use Illuminate\Http\UploadedFile;
use Laravel\Ai\Embeddings;
use Smalot\PdfParser\Parser;

class RagService
{
    public function ingestPdf(UploadedFile $file): Document
    {
        $path = $file->store('documents', 'local');
        $parser = new Parser();
        $pdf = $parser->parseFile(storage_path("app/private/{$path}"));
        $pages = $pdf->getPages();

        $document = Document::create([
            'title' => $file->getClientOriginalName(),
            'file_path' => $path,
            'total_pages' => count($pages),
        ]);

        $chunkIndex = 0;

        foreach ($pages as $pageIdx => $page) {
            $pageNumber = $pageIdx + 1;
            $text = trim(preg_replace('/\s+/', ' ', $page->getText()));

            if (empty($text)) {
                continue;
            }

            foreach ($this->chunkText($text, 800, 150) as $chunkText) {
                $embedding = Embeddings::for([$chunkText])
                    ->dimensions(768)
                    ->generate()
                    ->embeddings[0];

                DocumentChunk::create([
                    'document_id' => $document->id,
                    'page_number' => $pageNumber,
                    'chunk_index' => $chunkIndex++,
                    'content' => $chunkText,
                    'embedding' => $embedding,
                ]);
            }
        }

        return $document;
    }

    public function searchSimilarChunks(string $question, int $limit = 4)
    {
        $queryVector = Embeddings::for([$question])
            ->dimensions(768)
            ->generate()
            ->embeddings[0];

        $vectorString = '[' . implode(',', $queryVector) . ']';

        return DocumentChunk::with('document')
            ->selectRaw('*, (embedding <=> ?) AS distance', [$vectorString])
            ->orderBy('distance')
            ->limit($limit)
            ->get();
    }

    protected function chunkText(string $text, int $size = 800, int $overlap = 150): array
    {
        $chunks = [];
        $length = mb_strlen($text);
        $start = 0;

        while ($start < $length) {
            $chunks[] = mb_substr($text, $start, $size);
            $start += ($size - $overlap);
        }

        return $chunks;
    }
}
