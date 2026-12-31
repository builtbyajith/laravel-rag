<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>RAG Prototype — Step 1</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen p-8">
    <div class="max-w-3xl mx-auto space-y-6">
        <h1 class="text-2xl font-bold text-indigo-400">Cloud RAG Chatbot — Step 1 Prototype</h1>
        <p class="text-slate-400 text-sm">Test strict grounded answers and guardrails before adding PDF uploads & vector search.</p>

        <form method="POST" action="/ask" class="space-y-4 bg-slate-900 p-6 rounded-xl border border-slate-800">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Paste Document Content (Simulated Document)</label>
                <textarea name="document_text" rows="6" class="w-full rounded-lg bg-slate-950 border border-slate-700 p-3 text-sm" placeholder="Paste any policy, manual, or contract text here...">{{ old('document_text', "Leave Policy 2026: Full-time employees receive 20 paid annual leave days per year. Up to 5 unused leave days may be carried over to the next calendar year if approved by a manager before December 15.") }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Ask a Question</label>
                <input type="text" name="question" value="{{ old('question', 'How many leave days can I carry over?') }}" class="w-full rounded-lg bg-slate-950 border border-slate-700 p-3 text-sm">
            </div>

            <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 px-5 py-2.5 rounded-lg font-medium text-sm">
                Ask AI with Guardrails
            </button>
        </form>

        @if(session('answer'))
            <div class="bg-slate-900 border border-emerald-500/40 p-6 rounded-xl">
                <h2 class="text-xs uppercase tracking-wider text-emerald-400 font-semibold mb-2">Grounded Answer & Citation</h2>
                <p class="text-slate-200 whitespace-pre-line">{{ session('answer') }}</p>
            </div>
        @endif
    </div>
</body>
</html>