<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold text-gray-800">Soumettre une version corrigée</h1>
    </x-slot>

    <div class="max-w-3xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <!-- Info version précédente -->
        <div class="bg-orange-50 border border-orange-200 rounded-xl p-6 mb-6">
            <h3 class="font-semibold text-orange-800 mb-2">Version précédente : {{ $article->titre }}</h3>
            <p class="text-sm text-orange-700">Soumettez une nouvelle version corrigée de cet article. La version précédente sera conservée dans l'historique.</p>
        </div>

        <div class="bg-white rounded-xl shadow-md p-8">
            <form method="POST" action="{{ route('auteur.articles.resubmit.store', $article) }}" enctype="multipart/form-data">
                @csrf

                <!-- Titre -->
                <div class="mb-6">
                    <label for="titre" class="block text-sm font-medium text-gray-700 mb-1">Titre *</label>
                    <input type="text" name="titre" id="titre" value="{{ old('titre', $article->titre) }}" required maxlength="255"
                           class="w-full border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                    @error('titre')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="mb-6">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Résumé / Description *</label>
                    <textarea name="description" id="description" rows="6" required
                              class="w-full border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">{{ old('description', $article->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Fichier PDF -->
                <div class="mb-6">
                    <label for="fichier_pdf" class="block text-sm font-medium text-gray-700 mb-1">Nouveau fichier PDF *</label>
                    <input type="file" name="fichier_pdf" id="fichier_pdf" accept=".pdf" required
                           class="w-full border border-gray-300 rounded-lg p-2">
                    <p class="text-xs text-gray-400 mt-1">Format PDF uniquement, taille maximale : 10 Mo</p>
                    @error('fichier_pdf')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit -->
                <div class="flex items-center justify-between">
                    <a href="{{ route('auteur.articles.index') }}" class="text-gray-600 hover:text-gray-800">← Retour</a>
                    <button type="submit" class="bg-orange-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-orange-700 transition">
                        📤 Soumettre la version corrigée
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
