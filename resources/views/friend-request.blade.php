<x-friend-layout>
    <div class="flex flex-col py-12 px-3 flex-1">
        <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
            <p class="text-black dark:text-white">Daftar Teman Meminta</p>
            <div class="space-y-3 mt-2 max-h-[500px] overflow-auto">
                @forelse ($friendRequests as $friendRequest)
                    <div
                        class="p-4 sm:p-8 bg-gray-300 dark:bg-gray-600 shadow sm:rounded-lg flex justify-between items-center">
                        <p class="text-black dark:text-white">{{ $friendRequest->requester->name }}</p>
                        <div class="flex gap-7">
                            <form action="{{ route('friend.request.accept', $friendRequest->id) }}" method="post">
                                @csrf
                                @method('PATCH')
                                <button type="submit">
                                    <i class="fa-solid fa-check text-green-500 text-3xl"></i>
                                </button>
                            </form>
                            <form action="{{ route('friend.request.reject', $friendRequest->id) }}" method="post">
                                @csrf
                                @method('PATCH')
                                <button>
                                    <i class="fa-solid fa-xmark text-red-500 text-3xl"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-4 sm:p-8 bg-gray-300 dark:bg-gray-600 shadow sm:rounded-lg">
                        <p class="text-black dark:text-white">{{ __('No Friend Request') }}</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-friend-layout>
