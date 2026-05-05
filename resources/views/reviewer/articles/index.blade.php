<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold text-gray-800">Articles à Évaluer</h1>
    </x-slot>

    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        @if($assignments->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($assignments as $assignment)
                    <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-lg transition">
                        <div class="flex items-center justify-between mb-3">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $assignment->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ $assignment->status === 'completed' ? '✓ Évaluation terminée' : '⏳ En attente' }}
                            </span>
                            <span class="text-xs text-gray-400">{{ $assignment->created_at->format('d/m/Y') }}</span>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $assignment->article->titre }}</h3>
                        <p class="text-sm text-gray-500 mb-4">{{ Str::limit($assignment->article->description, 150) }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-400">Par {{ $assignment->article->auteur->name ?? 'Anonyme' }}</span>
                            <a href="{{ route('reviewer.articles.show', $assignment->article) }}" class="text-indigo-600 text-sm font-medium hover:text-indigo-800">
                                {{ $assignment->status === 'completed' ? 'Voir mon évaluation →' : 'Évaluer →' }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6">{{ $assignments->links() }}</div>
        @else
            <div class="bg-white rounded-xl shadow-md p-12 text-center">
                <div class="text-4xl mb-4">🔍</div>
                <h3 class="text-lg font-semibold text-gray-700">Aucun article assigné</h3>
                <p class="text-gray-500">Vous n'avez pas encore d'articles à évaluer.</p>
            </div>
        @endif
    </div>
</x-app-layout>
