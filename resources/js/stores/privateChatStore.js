export default {
    authId: null,
    userId: null,
    messages: [],
    newMessage: "",

    registerData(authId, userId, messages) {
        this.authId = authId;
        this.userId = userId;
        this.messages = messages;
    },

    formatTime(timeString) {
        const date = new Date(timeString);
        return date.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false,
        })
    },

    sendMessage() {
        if (this.newMessage.trim() === "") return;

        const content = this.newMessage;
        this.newMessage = "";

        // Optimistically add the message to the chat
        const optimisticNewData = {
            sender_id: this.authId,
            receiver_id: this.userId,
            group_id: null,
            content,
            status: 'sent',
            created_at: new Date().toISOString(),
        };

        this.messages = [...this.messages, optimisticNewData];

        // Send the message to the server
        fetch(`/chats/${this.userId}`, {
            cache: "no-store",
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                sender_id: this.authId,
                receiver_id: this.userId,
                group_id: null,
                content,
                status: 'sent',
                created_at: new Date().toISOString(),
            })
        }).then(response => {
            if (response.ok) {
                // Broadcast the message via reverb
            }
        });
    },

    getMessage({ content, sender_id, receiver_id, created_at }) {
        const optimisticNewData = {
            sender_id,
            receiver_id,
            group_id: null,
            content,
            status: 'sent',
            created_at,
        };

        this.messages = [...this.messages, optimisticNewData];
    }
}