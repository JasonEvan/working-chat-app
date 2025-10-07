<x-chat-layout>
    <x-slot name="chats">
        <div class="h-full w-full overflow-y-auto space-y-2">
            @foreach ($friends as $friend)
                <x-chats.card :name="$friend->name" :href="route('chat', $friend->id)" />
            @endforeach
        </div>
    </x-slot>

    <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg w-full">
        @if (isset($user))
            <div class="flex flex-col h-full space-y-2" x-data>
                <p class="text-black dark:text-white">{{ $user->name }}</p>
                <div class="flex flex-col space-y-2 h-[450px] overflow-y-auto"
                    x-init='$store.privateChat.registerData({{ Auth::user()->id }}, {{ $user->id }}, @json($messages))'
                    x-ref="chatBox"
                    x-effect="
                        $store.privateChat.messages;
                        $nextTick(() => {
                            $refs.chatBox.scrollTop = $refs.chatBox.scrollHeight;
                        });
                    ">
                    <x-chats.bubble-chat />
                </div>
                <div class="flex items-center">
                    <x-text-input id="message" class="mt-1 w-full" type="text" name="message" required autofocus
                        x-model="$store.privateChat.newMessage" />
                    <x-primary-button class="ml-4" type="button" x-on:click="$store.privateChat.sendMessage()">
                        {{ __('Send') }}
                    </x-primary-button>
                </div>
            </div>
        @else
            <p class="text-black dark:text-white">Mulai chat dengan temanmu!</p>
        @endif

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                window.Echo.private("private.chat.{{ Auth::user()->id }}")
                    .listen('SendPrivateMessage', function(e) {
                        Alpine.store('privateChat').getMessage(e);
                    })
            })
        </script>
    </div>
</x-chat-layout>
