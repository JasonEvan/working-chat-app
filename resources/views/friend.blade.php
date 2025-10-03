<x-chat-layout>
    <div class="flex flex-col py-12 px-3 space-y-2 flex-1">
        <x-chats.add-friend />

        <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
            <p class="text-black dark:text-white">Daftar Teman</p>
            <div class="space-y-3 mt-2 max-h-[500px] overflow-auto">
                @forelse ($friends as $friend)
                    @php
                        if ($friend->user_id === Auth::user()->id) {
                            $otherUser = $friend->friend;
                        } else {
                            $otherUser = $friend->requester;
                        }
                    @endphp

                    <div
                        class="p-4 sm:p-8 bg-gray-300 dark:bg-gray-600 shadow sm:rounded-lg flex justify-between items-center">
                        <p class="text-white">{{ $otherUser->name }}</p>
                        <x-chats.chip :status="$friend->status">
                            {{ $friend->status }}
                        </x-chats.chip>
                    </div>
                @empty
                    <div class="p-4 sm:p-8 bg-gray-300 dark:bg-gray-600 shadow sm:rounded-lg">
                        <p class="text-white">{{ __('No Friend Added') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-chat-layout>
