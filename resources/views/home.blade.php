<x-app-layout>
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-700 text-white">
        <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl font-bold mb-4">📚 Journal Scientifique</h1>
            <p class="text-xl text-indigo-100 mb-8 max-w-2xl mx-auto">
                Plateforme de soumission, d'évaluation et de publication d'articles scientifiques
            </p>
            <div class="flex justify-center space-x-4">
                <a href="{{ route('articles.index') }}" class="bg-white text-indigo-700 px-6 py-3 rounded-lg font-semibold hover:bg-indigo-50 transition">
                    Voir les publications
                </a>
                @guest
                    <a href="{{ route('register') }}" class="bg-indigo-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-400 border border-indigo-400 transition">
                        Soumettre un article
                    </a>
                @endguest
                @auth
                    @if(auth()->user()->isAuteur())
                        <a href="{{ route('auteur.articles.create') }}" class="bg-indigo-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-400 border border-indigo-400 transition">
                            Soumettre un article
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="max-w-7xl mx-auto -mt-8 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow-md p-6 text-center">
                <div class="text-3xl font-bold text-indigo-600">{{ $totalPublies }}</div>
                <div class="text-gray-500 mt-1">Articles Publiés</div>
            </div>
            <div class="bg-white rounded-xl shadow-md p-6 text-center">
                <div class="text-3xl font-bold text-green-600">✓</div>
                <div class="text-gray-500 mt-1">Évaluation par les pairs</div>
            </div>
            <div class="bg-white rounded-xl shadow-md p-6 text-center">
                <div class="text-3xl font-bold text-purple-600">🔓</div>
                <div class="text-gray-500 mt-1">Accès libre aux résumés</div>
            </div>
        </div>
    </div>

    <!-- Recent Articles -->
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Publications Récentes</h2>

        @if($articlesRecents->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($articlesRecents as $article)
                    <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition p-6">
                        <div class="flex items-center justify-between mb-3">
                            @if($article->volume)
                                <span class="text-xs bg-indigo-100 text-indigo-700 px-2 py-1 rounded-full">Vol. {{ $article->volume }}</span>
                            @endif
                            <span class="text-xs text-gray-400">{{ $article->published_at?->format('d/m/Y') }}</span>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2 line-clamp-2">{{ $article->titre }}</h3>
                        <p class="text-sm text-gray-500 mb-4 line-clamp-3">{{ Str::limit($article->description, 150) }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-400">Par {{ $article->auteur->name ?? 'Anonyme' }}</span>
                            <a href="{{ route('articles.show', $article) }}" class="text-indigo-600 text-sm font-medium hover:text-indigo-800">
                                Lire →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-8">
                <a href="{{ route('articles.index') }}" class="text-indigo-600 font-medium hover:text-indigo-800">
                    Voir toutes les publications →
                </a>
            </div>
        @else
            <div class="bg-white rounded-xl shadow-md p-12 text-center">
                <div class="text-4xl mb-4">📝</div>
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Aucune publication pour le moment</h3>
                <p class="text-gray-500">Les premiers articles seront bientôt disponibles.</p>
            </div>
        @endif
    </div>

    <!-- Workflow Section -->
    <div class="bg-white border-t border-gray-200">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-8 text-center">Processus de Publication</h2>
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div class="text-center p-4">
                    <div class="text-3xl mb-2">📄</div>
                    <h3 class="font-semibold text-gray-700">1. Soumission</h3>
                    <p class="text-sm text-gray-500 mt-1">L'auteur soumet son article</p>
                </div>
                <div class="text-center p-4">
                    <div class="text-3xl mb-2">👥</div>
                    <h3 class="font-semibold text-gray-700">2. Affectation</h3>
                    <p class="text-sm text-gray-500 mt-1">L'éditeur affecte des reviewers</p>
                </div>
                <div class="text-center p-4">
                    <div class="text-3xl mb-2">🔍</div>
                    <h3 class="font-semibold text-gray-700">3. Évaluation</h3>
                    <p class="text-sm text-gray-500 mt-1">Les reviewers évaluent</p>
                </div>
                <div class="text-center p-4">
                    <div class="text-3xl mb-2">⚖️</div>
                    <h3 class="font-semibold text-gray-700">4. Décision</h3>
                    <p class="text-sm text-gray-500 mt-1">L'éditeur en chef décide</p>
                </div>
                <div class="text-center p-4">
                    <div class="text-3xl mb-2">📢</div>
                    <h3 class="font-semibold text-gray-700">5. Publication</h3>
                    <p class="text-sm text-gray-500 mt-1">L'article est publié</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
