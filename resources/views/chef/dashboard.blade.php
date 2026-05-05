<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold text-gray-800">Tableau de Bord — Éditeur en Chef</h1>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Stats Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4 mb-8">
            <div class="bg-white rounded-xl shadow-sm p-5 text-center">
                <div class="text-2xl font-bold text-blue-600">{{ $stats['soumis'] }}</div>
                <div class="text-xs text-gray-500 mt-1">Soumis</div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-5 text-center">
                <div class="text-2xl font-bold text-yellow-600">{{ $stats['en_evaluation'] }}</div>
                <div class="text-xs text-gray-500 mt-1">En Évaluation</div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-5 text-center">
                <div class="text-2xl font-bold text-orange-600">{{ $stats['corrections'] }}</div>
                <div class="text-xs text-gray-500 mt-1">Corrections</div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-5 text-center">
                <div class="text-2xl font-bold text-green-600">{{ $stats['acceptes'] }}</div>
                <div class="text-xs text-gray-500 mt-1">Acceptés</div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-5 text-center">
                <div class="text-2xl font-bold text-emerald-600">{{ $stats['publies'] }}</div>
                <div class="text-xs text-gray-500 mt-1">Publiés</div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="bg-white rounded-xl shadow-sm p-5 text-center">
                <div class="text-2xl font-bold text-gray-700">{{ $stats['total_articles'] }}</div>
                <div class="text-xs text-gray-500 mt-1">Total Articles</div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-5 text-center">
                <div class="text-2xl font-bold text-gray-700">{{ $stats['total_users'] }}</div>
                <div class="text-xs text-gray-500 mt-1">Utilisateurs</div>
            </div>
            <div class="bg-white rounded-xl shadow-sm p-5 text-center">
                <div class="text-2xl font-bold text-gray-700">{{ $stats['total_reviews'] }}</div>
                <div class="text-xs text-gray-500 mt-1">Reviews Totales</div>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <a href="{{ route('chef.articles.index') }}" class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition group">
                <div class="text-2xl mb-2">📋</div>
                <h3 class="font-semibold text-gray-700 group-hover:text-indigo-600">Tous les Articles</h3>
                <p class="text-sm text-gray-500">Gérer les articles et prendre des décisions</p>
            </a>
            <a href="{{ route('chef.users.index') }}" class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition group">
                <div class="text-2xl mb-2">👥</div>
                <h3 class="font-semibold text-gray-700 group-hover:text-indigo-600">Gestion Utilisateurs</h3>
                <p class="text-sm text-gray-500">Créer des éditeurs et reviewers</p>
            </a>
            <a href="{{ route('editeur.articles.index') }}" class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition group">
                <div class="text-2xl mb-2">📝</div>
                <h3 class="font-semibold text-gray-700 group-hover:text-indigo-600">Affecter Reviewers</h3>
                <p class="text-sm text-gray-500">Affecter des reviewers aux articles soumis</p>
            </a>
        </div>

        <!-- Recent Articles -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="font-semibold text-gray-700 mb-4">Articles Récents</h3>
            @if($articlesRecents->count() > 0)
                <div class="space-y-3">
                    @foreach($articlesRecents as $article)
                        <div class="flex items-center justify-between bg-gray-50 rounded-lg p-4">
                            <div>
                                <span class="font-medium text-gray-800">{{ Str::limit($article->titre, 50) }}</span>
                                <span class="text-xs text-gray-400 ml-2">par {{ $article->auteur->name }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $article->status_color }}">
                                    {{ $article->status_label }}
                                </span>
                                <a href="{{ route('chef.articles.show', $article) }}" class="text-indigo-600 hover:text-indigo-800 text-sm">Voir →</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-4">Aucun article récent.</p>
            @endif
        </div>
    </div>
</x-app-layout>
