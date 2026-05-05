<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold text-gray-800">{{ $article->titre }}</h1>
    </x-slot>

    <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-md p-8">
            <!-- Méta-informations -->
            <div class="flex flex-wrap items-center gap-3 mb-6 text-sm text-gray-500">
                @if($article->volume)
                    <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full font-medium">Vol. {{ $article->volume }}</span>
                @endif
                <span>Publié le {{ $article->published_at?->format('d/m/Y') }}</span>
                <span>·</span>
                <span>Par {{ $article->auteur->name ?? 'Anonyme' }}</span>
            </div>

            <!-- Description / Résumé -->
            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-700 mb-3">Résumé</h2>
                <p class="text-gray-600 leading-relaxed whitespace-pre-line">{{ $article->description }}</p>
            </div>

            <!-- Téléchargement PDF -->
            <div class="bg-gray-50 rounded-lg p-6 text-center">
                <div class="text-3xl mb-3">📄</div>
                <h3 class="font-semibold text-gray-700 mb-2">Télécharger l'article complet</h3>
                @auth
                    <a href="{{ route('articles.download', $article) }}" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-indigo-700 transition">
                        📥 Télécharger le PDF
                    </a>
                @else
                    <p class="text-sm text-gray-500 mb-3">Vous devez être connecté pour télécharger le PDF complet.</p>
                    <a href="{{ route('login') }}" class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-indigo-700 transition">
                        Se connecter
                    </a>
                @endauth
            </div>
        </div>

        <!-- Retour -->
        <div class="mt-6">
            <a href="{{ route('articles.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                ← Retour aux publications
            </a>
        </div>
    </div>
</x-app-layout>
