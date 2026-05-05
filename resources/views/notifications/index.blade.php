<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h1 class="text-xl font-semibold text-gray-800">Mes Notifications</h1>
            @if($notifications->where('is_read', false)->count() > 0)
                <form method="POST" action="{{ route('notifications.readAll') }}">
                    @csrf
                    <button type="submit" class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                        Tout marquer comme lu
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        @if($notifications->count() > 0)
            <div class="space-y-3">
                @foreach($notifications as $notifRecipient)
                    @php $notif = $notifRecipient->notification; @endphp
                    <div class="bg-white rounded-xl shadow-sm p-5 flex items-start gap-4 {{ !$notifRecipient->is_read ? 'border-l-4 border-indigo-500' : 'opacity-75' }}">
                        <div class="text-2xl">{{ $notif->type_icon }}</div>
                        <div class="flex-grow">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs font-semibold bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">{{ $notif->type_label }}</span>
                                <span class="text-xs text-gray-400">{{ $notif->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-gray-700">{{ $notif->message }}</p>
                            @if($notif->actor)
                                <p class="text-xs text-gray-400 mt-1">Par {{ $notif->actor->name }}</p>
                            @endif
                            @if($notif->article)
                                <a href="{{ route('articles.show', $notif->article) }}" class="text-xs text-indigo-600 hover:text-indigo-800 mt-1 inline-block">Voir l'article →</a>
                            @endif
                        </div>
                        @if(!$notifRecipient->is_read)
                            <form method="POST" action="{{ route('notifications.read', $notifRecipient) }}">
                                @csrf
                                <button type="submit" class="text-xs text-gray-400 hover:text-gray-600" title="Marquer comme lu">✓</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="mt-6">{{ $notifications->links() }}</div>
        @else
            <div class="bg-white rounded-xl shadow-md p-12 text-center">
                <div class="text-4xl mb-4">🔔</div>
                <h3 class="text-lg font-semibold text-gray-700">Aucune notification</h3>
                <p class="text-gray-500">Vous n'avez pas encore de notifications.</p>
            </div>
        @endif
    </div>
</x-app-layout>
