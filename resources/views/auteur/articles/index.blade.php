<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold text-gray-800">Mes Articles</h1>
            <a href="{{ route('auteur.articles.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition">
                + Soumettre un article
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        @if($articles->count() > 0)
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Titre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($articles as $article)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ Str::limit($article->titre, 60) }}</div>
                                    @if($article->id_version_precedente)
                                        <span class="text-xs text-gray-400">Version corrigée</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $article->status_color }}">
                                        {{ $article->status_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $article->created_at->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 text-sm space-x-2">
                                    <a href="{{ route('auteur.articles.show', $article) }}" class="text-indigo-600 hover:text-indigo-800">Voir</a>
                                    <a href="{{ route('auteur.articles.versions', $article) }}" class="text-gray-600 hover:text-gray-800">Versions</a>
                                    @if($article->status === 'correction_requise')
                                        <a href="{{ route('auteur.articles.resubmit', $article) }}" class="text-orange-600 hover:text-orange-800 font-medium">Corriger</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $articles->links() }}
            </div>
        @else
            <div class="bg-white rounded-xl shadow-md p-12 text-center">
                <div class="text-4xl mb-4">📝</div>
                <h3 class="text-lg font-semibold text-gray-700 mb-2">Aucun article soumis</h3>
                <p class="text-gray-500 mb-6">Commencez par soumettre votre premier article scientifique.</p>
                <a href="{{ route('auteur.articles.create') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-indigo-700 transition">
                    Soumettre un article
                </a>
            </div>
        @endif
    </div>
</x-app-layout>
