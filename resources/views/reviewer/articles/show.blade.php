<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold text-gray-800">Évaluer : {{ $article->titre }}</h1>
    </x-slot>

    <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Article Info -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-6">
            <div class="flex items-center gap-3 mb-4">
                <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full {{ $article->status_color }}">
                    {{ $article->status_label }}
                </span>
                <span class="text-sm text-gray-500">Par {{ $article->auteur->name }}</span>
            </div>

            <h2 class="text-lg font-semibold text-gray-700 mb-2">Résumé</h2>
            <p class="text-gray-600 whitespace-pre-line mb-4">{{ $article->description }}</p>

            <a href="{{ Storage::url($article->fichier_pdf) }}" target="_blank" class="inline-flex items-center bg-indigo-50 text-indigo-700 px-4 py-2 rounded-lg hover:bg-indigo-100 transition">
                📄 Lire le PDF complet
            </a>
        </div>

        <!-- Existing Review -->
        @if($existingReview)
            <div class="bg-green-50 border border-green-200 rounded-xl p-6 mb-6">
                <h3 class="font-semibold text-green-800 mb-3">✅ Votre évaluation a été soumise</h3>
                <div class="space-y-2">
                    <p><strong class="text-gray-700">Proposition :</strong>
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $existingReview->proposition_color }}">
                            {{ $existingReview->proposition_label }}
                        </span>
                    </p>
                    <p><strong class="text-gray-700">Observation :</strong></p>
                    <p class="text-gray-600 bg-white rounded-lg p-4">{{ $existingReview->observation }}</p>
                    <p class="text-xs text-gray-400">Soumise le {{ $existingReview->submitted_at?->format('d/m/Y à H:i') }}</p>
                </div>
            </div>
        @else
            <!-- Review Form -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="font-semibold text-gray-700 mb-4">Déposer votre évaluation</h3>

                <form method="POST" action="{{ route('reviewer.articles.review', $article) }}">
                    @csrf

                    <!-- Proposition -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Votre proposition *</label>
                        <div class="space-y-2">
                            <label class="flex items-center p-3 rounded-lg border border-gray-200 hover:border-green-300 hover:bg-green-50 cursor-pointer transition">
                                <input type="radio" name="proposition" value="acceptation" class="text-green-600 focus:ring-green-500" {{ old('proposition') === 'acceptation' ? 'checked' : '' }}>
                                <span class="ml-3">
                                    <span class="font-medium text-gray-700">Acceptation</span>
                                    <span class="block text-xs text-gray-500">L'article est prêt à être publié</span>
                                </span>
                            </label>
                            <label class="flex items-center p-3 rounded-lg border border-gray-200 hover:border-orange-300 hover:bg-orange-50 cursor-pointer transition">
                                <input type="radio" name="proposition" value="acceptation_sous_reserve_correction" class="text-orange-600 focus:ring-orange-500" {{ old('proposition') === 'acceptation_sous_reserve_correction' ? 'checked' : '' }}>
                                <span class="ml-3">
                                    <span class="font-medium text-gray-700">Acceptation sous réserve de correction</span>
                                    <span class="block text-xs text-gray-500">L'article nécessite des modifications mineures</span>
                                </span>
                            </label>
                            <label class="flex items-center p-3 rounded-lg border border-gray-200 hover:border-red-300 hover:bg-red-50 cursor-pointer transition">
                                <input type="radio" name="proposition" value="rejet" class="text-red-600 focus:ring-red-500" {{ old('proposition') === 'rejet' ? 'checked' : '' }}>
                                <span class="ml-3">
                                    <span class="font-medium text-gray-700">Rejet</span>
                                    <span class="block text-xs text-gray-500">L'article ne remplit pas les critères</span>
                                </span>
                            </label>
                        </div>
                        @error('proposition')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Observation -->
                    <div class="mb-6">
                        <label for="observation" class="block text-sm font-medium text-gray-700 mb-1">Observation / Commentaire *</label>
                        <textarea name="observation" id="observation" rows="6" required
                                  class="w-full border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"
                                  placeholder="Détaillez vos observations sur la qualité de l'article, les points forts, les points à améliorer...">{{ old('observation') }}</textarea>
                        @error('observation')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <a href="{{ route('reviewer.articles.index') }}" class="text-gray-600 hover:text-gray-800">← Retour</a>
                        <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-indigo-700 transition">
                            ✅ Soumettre l'évaluation
                        </button>
                    </div>
                </form>
            </div>
        @endif

        <div class="mt-6">
            <a href="{{ route('reviewer.articles.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">← Retour à mes évaluations</a>
        </div>
    </div>
</x-app-layout>
