<template x-for="(message, index) in $store.privateChat.messages" :key="index">
    <div class="w-full flex"
        x-bind:class="message.sender_id === $store.privateChat.authId ? 'justify-end' : 'justify-start'">
        <div class="max-w-[75%] min-h-14 p-3 break-words flex flex-col"
            x-bind:class="message.sender_id === $store.privateChat.authId ?
                'bg-blue-500 rounded-tl-xl rounded-bl-xl rounded-tr-xl' :
                'bg-gray-300 rounded-tl-xl rounded-br-xl rounded-tr-xl'">
            <p x-text="message.content"></p>
            <small x-text="$store.privateChat.formatTime(message.created_at)"
                x-bind:class="message.sender_id === $store.privateChat.authId && 'self-end'">
            </small>
        </div>
    </div>
</template>
