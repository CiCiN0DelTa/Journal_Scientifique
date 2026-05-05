<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold text-gray-800">Publications Scientifiques</h1>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Search & Filter -->
        <form method="GET" action="{{ route('articles.index') }}" class="mb-8 bg-white rounded-xl shadow-sm p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Rechercher par titre</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Tapez un mot-clé..." class="w-full border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Volume</label>
                    <select name="volume" class="w-full border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Tous les volumes</option>
                        @foreach($volumes as $vol)
                            <option value="{{ $vol }}" {{ request('volume') == $vol ? 'selected' : '' }}>Vol. {{ $vol }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end space-x-2">
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                        Rechercher
                    </button>
                    <a href="{{ route('articles.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
                        Réinitialiser
                    </a>
                </div>
            </div>
        </form>

        <!-- Articles Grid -->
        @if($articles->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($articles as $article)
                    <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition p-6 flex flex-col">
                        <div class="flex items-center justify-between mb-3">
                            @if($article->volume)
                                <span class="text-xs bg-indigo-100 text-indigo-700 px-2 py-1 rounded-full font-medium">Vol. {{ $article->volume }}</span>
                            @else
                                <span></span>
                            @endif
                            <span class="text-xs text-gray-400">{{ $article->published_at?->format('d/m/Y') }}</span>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2 line-clamp-2">{{ $article->titre }}</h3>
                        <p class="text-sm text-gray-500 mb-4 flex-grow line-clamp-4">{{ Str::limit($article->description, 200) }}</p>
                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                            <span class="text-xs text-gray-400">Par {{ $article->auteur->name ?? 'Anonyme' }}</span>
                            <a href="{{ route('articles.show', $article) }}" class="text-indigo-600 text-sm font-medium hover:text-indigo-800">
                                Lire l'article →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $articles->withQueryString()->links() }}
            </div>
        @else
            <div class="bg-white rounded-xl shadow-md p-12 text-center">
                <div class="text-4xl mb-4">🔍</div>
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Aucun article trouvé</h3>
                <p class="text-gray-500">Essayez de modifier vos critères de recherche.</p>
            </div>
        @endif
    </div>
</x-app-layout>
