<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold text-gray-800">Tous les Articles</h1>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
            <form method="GET" class="flex flex-wrap gap-3 items-center">
                <a href="{{ route('chef.articles.index') }}" class="px-3 py-1.5 rounded-lg text-sm {{ !request('status') ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">Tous</a>
                @foreach(['soumis', 'en_evaluation', 'correction_requise', 'accepte', 'rejete', 'publie'] as $s)
                    <a href="{{ route('chef.articles.index', ['status' => $s]) }}" class="px-3 py-1.5 rounded-lg text-sm {{ request('status') === $s ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        {{ ucfirst(str_replace('_', ' ', $s)) }}
                    </a>
                @endforeach
            </form>
        </div>

        @if($articles->count() > 0)
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Titre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Auteur</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reviews</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($articles as $article)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ Str::limit($article->titre, 40) }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $article->auteur->name }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $article->status_color }}">
                                        {{ $article->status_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $article->reviews->count() }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $article->created_at->format('d/m/Y') }}</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('chef.articles.show', $article) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">Détails →</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-6">{{ $articles->withQueryString()->links() }}</div>
        @else
            <div class="bg-white rounded-xl shadow-md p-12 text-center">
                <p class="text-gray-500">Aucun article trouvé.</p>
            </div>
        @endif
    </div>
</x-app-layout>
