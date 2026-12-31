<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cloud RAG Knowledge Assistant</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen p-6 md:p-10">
    <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="md:col-span-3 bg-slate-900 border border-slate-800 rounded-xl px-5 py-3 flex flex-wrap items-center justify-between gap-4 text-xs">
            <div class="flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="font-semibold text-slate-200">Cloud RAG Engine</span>
                <span class="text-slate-500">| Supabase pgvector + S3 Bucket</span>
            </div>
            <div class="flex flex-wrap gap-4 text-slate-400">
                <span>Guardrails: <strong class="text-emerald-400">Strict Grounding + Rate Limit</strong></span>
                <span>Avg Latency: <strong class="text-indigo-300">{{ $avgLatency ?? 0 }} ms</strong></span>
                <span>Daily Budget: <strong class="text-amber-300">{{ $todayCount ?? 0 }} / 100 queries</strong></span>
            </div>
        </div>
        <!-- Left Sidebar: Upload & Indexed Documents -->
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5 space-y-5 h-fit">
            <h2 class="text-lg font-bold text-indigo-400">Knowledge Base</h2>

            @if(session('status'))
                <div class="p-3 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-xs">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="/documents" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <label class="block text-xs text-slate-400">Upload PDF Document (Max 5MB)</label>
                <input type="file" name="pdf" accept="application/pdf" required
                       class="block w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-indigo-600 file:text-white hover:file:bg-indigo-500">
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 py-2 rounded-lg text-sm font-medium">
                    Upload & Index PDF
                </button>
            </form>

            <div class="border-t border-slate-800 pt-4">
                <h3 class="text-xs uppercase tracking-wider text-slate-400 mb-2">Indexed Documents ({{ $documents->count() }})</h3>
                <ul class="space-y-2 text-xs">
                    @forelse($documents as $doc)
                        <li class="p-2.5 rounded-lg bg-slate-950 border border-slate-800 flex justify-between">
                            <span class="truncate font-medium">{{ $doc->title }}</span>
                            <span class="text-slate-500 shrink-0 ml-2">{{ $doc->total_pages }}p</span>
                        </li>
                    @empty
                        <li class="text-slate-500">No PDFs uploaded yet.</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <!-- Right Main Area: Chat & Cited Sources -->
        <div class="md:col-span-2 space-y-6">
            <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 space-y-4">
                <h1 class="text-xl font-bold">Ask Your Documents</h1>
                <form method="POST" action="/ask" class="flex gap-3">
                    @csrf
                    <input type="text" name="question" value="{{ old('question') }}" required
                           placeholder="Ask anything from your uploaded PDFs..."
                           class="flex-1 rounded-lg bg-slate-950 border border-slate-700 px-4 py-2.5 text-sm">
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 px-5 py-2.5 rounded-lg text-sm font-medium">
                        Ask
                    </button>
                </form>
            </div>

            @if(session('answer'))
                <div class="bg-slate-900 border border-emerald-500/40 rounded-xl p-6 space-y-4">
                    <h2 class="text-xs uppercase tracking-wider text-emerald-400 font-semibold">Verified Answer</h2>
                    <div class="text-slate-200 text-sm leading-relaxed whitespace-pre-line">{{ session('answer') }}</div>

                    @if(session('sources'))
                        <div class="border-t border-slate-800 pt-4 space-y-2">
                            <h3 class="text-xs uppercase tracking-wider text-slate-400 font-semibold">Retrieved Sources</h3>
                            @foreach(session('sources') as $source)
                                <details class="bg-slate-950 border border-slate-800 rounded-lg p-3 text-xs">
                                    <summary class="cursor-pointer font-medium text-indigo-300">
                                        {{ $source['title'] }} — Page {{ $source['page_number'] }}
                                        <span class="text-slate-500 ml-2">(Match score: {{ number_format((1 - $source['distance']) * 100, 1) }}%)</span>
                                    </summary>
                                    <p class="mt-2 text-slate-400 leading-relaxed">{{ $source['content'] }}</p>
                                </details>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</body>
</html>
