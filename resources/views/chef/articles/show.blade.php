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

        <!-- Reviews -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-6">
            <h3 class="font-semibold text-gray-700 mb-4">Évaluations ({{ $article->reviews->count() }})</h3>

            @if($article->reviews->count() > 0)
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

                <!-- Summary -->
                @php
                    $accepts = $article->reviews->where('proposition', 'acceptation')->count();
                    $corrections = $article->reviews->where('proposition', 'acceptation_sous_reserve_correction')->count();
                    $rejets = $article->reviews->where('proposition', 'rejet')->count();
                @endphp
                <div class="mt-4 bg-indigo-50 rounded-lg p-4">
                    <h4 class="font-medium text-indigo-800 mb-2">Résumé des avis</h4>
                    <div class="flex gap-4 text-sm">
                        <span class="text-green-700">✅ {{ $accepts }} acceptation(s)</span>
                        <span class="text-orange-700">✏️ {{ $corrections }} correction(s)</span>
                        <span class="text-red-700">❌ {{ $rejets }} rejet(s)</span>
                    </div>
                </div>
            @else
                <p class="text-gray-500 text-center py-4">Aucune évaluation pour le moment.</p>
            @endif
        </div>

        <!-- Assignments -->
        @if($article->assignments->count() > 0)
            <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                <h3 class="font-semibold text-gray-700 mb-4">Reviewers Assignés</h3>
                <div class="space-y-2">
                    @foreach($article->assignments as $assignment)
                        <div class="flex items-center justify-between bg-gray-50 rounded-lg p-3">
                            <span class="text-sm text-gray-700">{{ $assignment->reviewer->name }}</span>
                            <span class="text-xs px-2 py-1 rounded-full {{ $assignment->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ $assignment->status === 'completed' ? 'Terminé' : 'En attente' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Decision Form -->
        @if($article->status === 'en_evaluation' && $article->reviews->count() > 0)
            <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                <h3 class="font-semibold text-gray-700 mb-4">⚖️ Prendre une décision</h3>
                <form method="POST" action="{{ route('chef.articles.decision', $article) }}">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Décision finale</label>
                        <div class="space-y-2">
                            <label class="flex items-center p-3 rounded-lg border border-gray-200 hover:border-green-300 hover:bg-green-50 cursor-pointer">
                                <input type="radio" name="decision" value="accepte" class="text-green-600" required>
                                <span class="ml-3 font-medium text-gray-700">✅ Accepter</span>
                            </label>
                            <label class="flex items-center p-3 rounded-lg border border-gray-200 hover:border-orange-300 hover:bg-orange-50 cursor-pointer">
                                <input type="radio" name="decision" value="correction_requise" class="text-orange-600">
                                <span class="ml-3 font-medium text-gray-700">✏️ Demander une correction</span>
                            </label>
                            <label class="flex items-center p-3 rounded-lg border border-gray-200 hover:border-red-300 hover:bg-red-50 cursor-pointer">
                                <input type="radio" name="decision" value="rejete" class="text-red-600">
                                <span class="ml-3 font-medium text-gray-700">❌ Rejeter</span>
                            </label>
                        </div>
                        @error('decision')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="commentaire" class="block text-sm font-medium text-gray-700 mb-1">Commentaire (optionnel)</label>
                        <textarea name="commentaire" id="commentaire" rows="3" class="w-full border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Ajoutez un commentaire pour l'auteur...">{{ old('commentaire') }}</textarea>
                    </div>

                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-indigo-700 transition">
                        Valider la décision
                    </button>
                </form>
            </div>
        @endif

        <!-- Publish Form -->
        @if($article->status === 'accepte')
            <div class="bg-green-50 border border-green-200 rounded-xl p-6 mb-6">
                <h3 class="font-semibold text-green-800 mb-4">📢 Publier cet article</h3>
                <form method="POST" action="{{ route('chef.articles.publish', $article) }}">
                    @csrf
                    <div class="mb-4">
                        <label for="volume" class="block text-sm font-medium text-gray-700 mb-1">Volume (optionnel)</label>
                        <input type="text" name="volume" id="volume" value="{{ old('volume') }}" class="w-full border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Ex: 2025-1">
                    </div>
                    <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-green-700 transition">
                        Publier l'article
                    </button>
                </form>
            </div>
        @endif

        <div class="mt-6">
            <a href="{{ route('chef.articles.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">← Retour aux articles</a>
        </div>
    </div>
</x-app-layout>
