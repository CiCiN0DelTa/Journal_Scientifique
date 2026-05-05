<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold text-gray-800">Historique des versions</h1>
    </x-slot>

    <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-md p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-700 mb-2">{{ $article->titre }}</h2>
            <p class="text-sm text-gray-500">Historique de toutes les versions de cet article.</p>
        </div>

        <div class="space-y-4">
            @foreach($versions as $index => $version)
                <div class="bg-white rounded-xl shadow-sm border {{ $version->id === $article->id ? 'border-indigo-300 ring-2 ring-indigo-100' : 'border-gray-200' }} p-6">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-3">
                            <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm font-medium">
                                Version {{ $index + 1 }}
                            </span>
                            @if($version->id === $article->id)
                                <span class="text-xs text-indigo-600 font-medium">(version actuelle)</span>
                            @endif
                        </div>
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $version->status_color }}">
                            {{ $version->status_label }}
                        </span>
                    </div>

                    <h3 class="font-medium text-gray-800 mb-1">{{ $version->titre }}</h3>
                    <p class="text-sm text-gray-500 mb-3">{{ Str::limit($version->description, 200) }}</p>

                    <div class="flex items-center justify-between text-xs text-gray-400">
                        <span>Soumis le {{ $version->created_at->format('d/m/Y à H:i') }}</span>
                        <a href="{{ route('auteur.articles.show', $version) }}" class="text-indigo-600 hover:text-indigo-800 text-sm">Voir détails →</a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            <a href="{{ route('auteur.articles.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">← Retour à mes articles</a>
        </div>
    </div>
</x-app-layout>
