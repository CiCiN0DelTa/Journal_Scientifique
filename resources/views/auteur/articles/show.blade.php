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
                <span class="text-sm text-gray-500">Soumis le {{ $article->created_at->format('d/m/Y à H:i') }}</span>
            </div>

            <h2 class="text-lg font-semibold text-gray-700 mb-2">Résumé</h2>
            <p class="text-gray-600 whitespace-pre-line mb-4">{{ $article->description }}</p>

            <a href="{{ Storage::url($article->fichier_pdf) }}" target="_blank" class="inline-flex items-center text-indigo-600 hover:text-indigo-800">
                📄 Voir le PDF
            </a>
        </div>

        <!-- Decision / Status Info -->
        @if($article->status === 'correction_requise')
            <div class="bg-orange-50 border border-orange-200 rounded-xl p-6 mb-6">
                <h3 class="font-semibold text-orange-800 mb-2">⚠️ Correction demandée</h3>
                <p class="text-orange-700 text-sm mb-4">L'éditeur en chef a demandé des corrections pour cet article. Veuillez soumettre une version corrigée.</p>
                <a href="{{ route('auteur.articles.resubmit', $article) }}" class="bg-orange-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-orange-700 transition">
                    Soumettre une version corrigée
                </a>
            </div>
        @elseif($article->status === 'rejete')
            <div class="bg-red-50 border border-red-200 rounded-xl p-6 mb-6">
                <h3 class="font-semibold text-red-800 mb-2">❌ Article rejeté</h3>
                <p class="text-red-700 text-sm">Cet article a été rejeté par l'éditeur en chef.</p>
            </div>
        @elseif($article->status === 'accepte')
            <div class="bg-green-50 border border-green-200 rounded-xl p-6 mb-6">
                <h3 class="font-semibold text-green-800 mb-2">✅ Article accepté</h3>
                <p class="text-green-700 text-sm">Votre article a été accepté et sera bientôt publié.</p>
            </div>
        @elseif($article->status === 'publie')
            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-6 mb-6">
                <h3 class="font-semibold text-emerald-800 mb-2">📢 Article publié</h3>
                <p class="text-emerald-700 text-sm">Votre article est maintenant accessible publiquement.</p>
                <a href="{{ route('articles.show', $article) }}" class="text-emerald-600 hover:text-emerald-800 text-sm font-medium">Voir la publication →</a>
            </div>
        @endif

        <!-- Assignments status -->
        @if($article->assignments->count() > 0)
            <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                <h3 class="font-semibold text-gray-700 mb-4">Reviewers assignés</h3>
                <div class="space-y-2">
                    @foreach($article->assignments as $assignment)
                        <div class="flex items-center justify-between bg-gray-50 rounded-lg p-3">
                            <span class="text-sm text-gray-700">{{ $assignment->reviewer->name }}</span>
                            <span class="text-xs px-2 py-1 rounded-full {{ $assignment->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ $assignment->status === 'completed' ? 'Terminé' : ($assignment->status === 'in_progress' ? 'En cours' : 'Assigné') }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="mt-6">
            <a href="{{ route('auteur.articles.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">← Retour à mes articles</a>
        </div>
    </div>
</x-app-layout>
