
@extends('layouts.app')

@section('title', 'Live Chat - BooksVy')

@section('content')
<section class="section">
    <div class="container">
        <div class="bv-chat-page">
            <div class="bv-chat-heading">
                <div>
                    <span class="section-kicker">BOOKSVY CUSTOMER SERVICE</span>
                    <h1 class="section-title">Hubungi Admin</h1>
                    <p class="bv-chat-subtitle">Ada yang ingin ditanyakan? Kami siap membantu kamu.</p>
                </div>
                <a href="{{ route('home') }}" class="bv-back-link">← Kembali</a>
            </div>

            <div class="bv-user-chat">
                <div class="bv-chat-top">
                    <div class="bv-avatar">B</div>
                    <div>
                        <strong>BooksVy Customer Service</strong>
                        <span><i></i> Layanan bantuan</span>
                    </div>
                </div>

                <div class="bv-chat-messages" id="chatMessages">
                    <div class="bv-chat-loading">Memuat percakapan...</div>
                </div>

                <form id="chatForm" class="bv-chat-form">
                    <input
                        type="text"
                        id="chatInput"
                        maxlength="2000"
                        placeholder="Tulis pesan kamu..."
                        autocomplete="off"
                        required
                    >
                    <button type="submit" id="chatSend">Kirim</button>
                </form>
                <div class="bv-chat-hint">Tekan Enter untuk mengirim pesan</div>
            </div>
            <div id="chatError" class="bv-chat-error" hidden></div>
        </div>
    </div>
</section>

<style>
.bv-chat-page { max-width: 920px; margin: 0 auto; color: #25334b; }
.bv-chat-heading { display:flex; justify-content:space-between; align-items:center; gap:20px; margin-bottom:24px; }
.bv-chat-subtitle { color:#8490a2; font-size:14px; margin-top:8px; }
.bv-back-link { text-decoration:none; color:#172b4d; border:1px solid #e5e7eb; padding:10px 15px; border-radius:9px; font-size:13px; white-space:nowrap; }
.bv-user-chat { background:#fff; border:1px solid #e9e7e1; border-radius:16px; overflow:hidden; box-shadow:0 12px 35px rgba(23,43,77,.06); }
.bv-chat-top { display:flex; align-items:center; gap:12px; padding:17px 21px; background:#172b4d; color:#fff; }
.bv-avatar { width:42px; height:42px; display:grid; place-items:center; border-radius:50%; background:#c5a36a; color:#172b4d; font-family:Georgia,serif; font-size:21px; font-weight:bold; }
.bv-chat-top strong { display:block; font-size:14px; }
.bv-chat-top span { display:flex; align-items:center; gap:7px; margin-top:5px; color:#d3dbea; font-size:11px; }
.bv-chat-top span i { width:7px; height:7px; border-radius:50%; background:#6bd39a; }
.bv-chat-messages { height:460px; overflow-y:auto; padding:24px; display:flex; flex-direction:column; gap:13px; background:#f7f8fa; }
.bv-chat-loading { margin:auto; color:#8b95a5; font-size:13px; }
.bv-message { max-width:76%; display:flex; flex-direction:column; gap:5px; }
.bv-message.mine { align-self:flex-end; align-items:flex-end; }
.bv-message.theirs { align-self:flex-start; align-items:flex-start; }
.bv-bubble { padding:11px 15px; border-radius:13px; font-size:13px; line-height:1.65; white-space:pre-wrap; overflow-wrap:anywhere; }
.bv-message.mine .bv-bubble { background:#172b4d; color:white; border-bottom-right-radius:4px; }
.bv-message.theirs .bv-bubble { background:white; color:#35445b; border:1px solid #e9ebef; border-bottom-left-radius:4px; }
.bv-message-meta { display:flex; gap:7px; color:#98a1af; font-size:10px; padding:0 3px; }
.bv-chat-form { display:flex; gap:10px; padding:15px 18px 8px; border-top:1px solid #edf0f3; }
.bv-chat-form input { flex:1; min-width:0; border:1px solid #e2e6ec; border-radius:10px; padding:13px 15px; outline:none; font:inherit; font-size:13px; }
.bv-chat-form input:focus { border-color:#b4935b; box-shadow:0 0 0 3px rgba(180,147,91,.12); }
.bv-chat-form button { border:0; border-radius:9px; background:#172b4d; color:#fff; padding:0 22px; font-weight:700; cursor:pointer; }
.bv-chat-form button:disabled { opacity:.6; cursor:not-allowed; }
.bv-chat-hint { padding:0 20px 13px; color:#a0a8b4; font-size:10px; }
.bv-chat-error { margin-top:12px; padding:12px 15px; border-radius:9px; background:#fff0ef; color:#a33e38; font-size:12px; }
@media(max-width:600px) {
    .bv-chat-heading { align-items:flex-start; flex-direction:column; }
    .bv-chat-messages { height:55vh; min-height:330px; padding:15px; }
    .bv-message { max-width:88%; }
    .bv-chat-form { padding:12px 10px 7px; }
    .bv-chat-form button { padding:0 15px; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const messagesBox = document.getElementById('chatMessages');
    const form = document.getElementById('chatForm');
    const input = document.getElementById('chatInput');
    const sendButton = document.getElementById('chatSend');
    const errorBox = document.getElementById('chatError');
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    const messagesUrl = @json(route('chat.messages'));
    const sendUrl = @json(route('chat.send'));

    let lastMessageId = 0;
    let firstLoad = true;

    function showError(message) {
        errorBox.textContent = message;
        errorBox.hidden = false;
    }

    function renderMessages(messages) {
        const previousHeight = messagesBox.scrollHeight;
        const wasNearBottom = messagesBox.scrollHeight - messagesBox.scrollTop - messagesBox.clientHeight < 100;
        const newestId = messages.length ? messages[messages.length - 1].id : 0;

        if (newestId === lastMessageId && !firstLoad) return;

        messagesBox.replaceChildren();

        if (!messages.length) {
            const empty = document.createElement('div');
            empty.className = 'bv-chat-loading';
            empty.textContent = 'Belum ada pesan. Mulai percakapan dengan admin BooksVy.';
            messagesBox.appendChild(empty);
        }

        messages.forEach(function (message) {
            const wrapper = document.createElement('div');
            wrapper.className = 'bv-message ' + (message.is_mine ? 'mine' : 'theirs');

            const bubble = document.createElement('div');
            bubble.className = 'bv-bubble';
            bubble.textContent = message.message;

            const meta = document.createElement('div');
            meta.className = 'bv-message-meta';
            meta.textContent = message.created_at + (message.is_mine && message.read_at ? ' · Dibaca' : '');

            wrapper.append(bubble, meta);
            messagesBox.appendChild(wrapper);
        });

        if (firstLoad || wasNearBottom || newestId > lastMessageId) {
            messagesBox.scrollTop = messagesBox.scrollHeight;
        } else {
            messagesBox.scrollTop = previousHeight;
        }

        lastMessageId = newestId;
        firstLoad = false;
    }

    async function loadMessages() {
        try {
            const response = await fetch(messagesUrl, {
                headers: { 'Accept': 'application/json' }
            });

            if (!response.ok) throw new Error('Tidak dapat memuat pesan.');

            const data = await response.json();
            renderMessages(data.messages || []);
            errorBox.hidden = true;
        } catch (error) {
            showError(error.message);
        }
    }

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        const message = input.value.trim();
        if (!message) return;

        sendButton.disabled = true;

        try {
            const response = await fetch(sendUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({ message })
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Pesan gagal dikirim.');
            }

            input.value = '';
            await loadMessages();
            input.focus();
        } catch (error) {
            showError(error.message);
        } finally {
            sendButton.disabled = false;
        }
    });

    loadMessages();
    setInterval(loadMessages, 3000);
});
</script>
@endsection
