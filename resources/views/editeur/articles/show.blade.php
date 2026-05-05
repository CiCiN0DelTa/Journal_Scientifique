<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold text-gray-800">{{ $article->titre }}</h1>
    </x-slot>

    <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Article Info -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-6">
            <div class="flex items-center gap-3 mb-4">
                <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full {{ $article->status_color }}">
                    {{ $article->status_label }}
                </span>
                <span class="text-sm text-gray-500">Par {{ $article->auteur->name }}</span>
                <span class="text-sm text-gray-400">· {{ $article->created_at->format('d/m/Y') }}</span>
            </div>
            <p class="text-gray-600 whitespace-pre-line mb-4">{{ $article->description }}</p>
            <a href="{{ Storage::url($article->fichier_pdf) }}" target="_blank" class="text-indigo-600 hover:text-indigo-800">📄 Voir le PDF</a>
        </div>

        <!-- Reviews existantes -->
        @if($article->reviews->count() > 0)
            <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                <h3 class="font-semibold text-gray-700 mb-4">Évaluations reçues ({{ $article->reviews->count() }})</h3>
                <div class="space-y-4">
                    @foreach($article->reviews as $review)
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="font-medium text-gray-700">{{ $review->reviewer->name }}</span>
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $review->proposition_color }}">
                                    {{ $review->proposition_label }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600">{{ $review->observation }}</p>
                            <span class="text-xs text-gray-400 mt-2 block">{{ $review->submitted_at?->format('d/m/Y à H:i') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Assign Reviewers Form -->
        @if(in_array($article->status, ['soumis', 'en_evaluation']))
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-semibold text-gray-700 mb-4">Affecter des Reviewers</h3>

                @if($article->assignments->count() > 0)
                    <div class="mb-4">
                        <p class="text-sm text-gray-500 mb-2">Reviewers déjà assignés :</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($article->assignments as $assignment)
                                <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm">
                                    {{ $assignment->reviewer->name }}
                                    ({{ $assignment->status === 'completed' ? '✓ terminé' : 'en attente' }})
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('editeur.articles.assign', $article) }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Sélectionner les reviewers (minimum 3)
                        </label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 max-h-64 overflow-y-auto border border-gray-200 rounded-lg p-3">
                            @foreach($reviewers as $reviewer)
                                <label class="flex items-center p-2 rounded hover:bg-gray-50 cursor-pointer {{ in_array($reviewer->id, $assignedIds) ? 'opacity-50' : '' }}">
                                    <input type="checkbox" name="reviewers[]" value="{{ $reviewer->id }}"
                                           class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                           {{ in_array($reviewer->id, $assignedIds) ? 'disabled checked' : '' }}
                                           {{ in_array($reviewer->id, old('reviewers', [])) ? 'checked' : '' }}>
                                    <span class="ml-2 text-sm text-gray-700">{{ $reviewer->name }} ({{ $reviewer->email }})</span>
                                </label>
                            @endforeach
                        </div>
                        @error('reviewers')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-indigo-700 transition">
                        👥 Affecter les reviewers
                    </button>
                </form>
            </div>
        @endif

        <div class="mt-6">
            <a href="{{ route('editeur.articles.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">← Retour</a>
        </div>
    </div>
</x-app-layout>
