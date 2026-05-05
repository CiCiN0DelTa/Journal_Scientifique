<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold text-gray-800">Gestion des Articles</h1>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        @if($articles->count() > 0)
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Titre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Auteur</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reviewers</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($articles as $article)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ Str::limit($article->titre, 50) }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $article->auteur->name }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $article->status_color }}">
                                        {{ $article->status_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $article->assignments->count() }} assigné(s)
                                    <br>
                                    <span class="text-xs text-green-600">{{ $article->assignments->where('status', 'completed')->count() }} terminé(s)</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $article->created_at->format('d/m/Y') }}</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('editeur.articles.show', $article) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                                        Gérer →
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-6">{{ $articles->links() }}</div>
        @else
            <div class="bg-white rounded-xl shadow-md p-12 text-center">
                <div class="text-4xl mb-4">📋</div>
                <h3 class="text-lg font-semibold text-gray-700">Aucun article à gérer</h3>
                <p class="text-gray-500">Les articles soumis apparaîtront ici.</p>
            </div>
        @endif
    </div>
</x-app-layout>
