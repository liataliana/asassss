
@extends('layouts.admin')

@section('title', 'Live Chat - BooksVy')
@section('page_title', 'Live Chat')
@section('page_subtitle', 'Kelola percakapan dengan pelanggan BooksVy')

@section('content')
<div class="admin-chat-layout">
    <aside class="admin-chat-sidebar">
        <div class="admin-chat-sidebar-heading">
            <div>
                <h2>Percakapan</h2>
                <p>Pesan dari pelanggan</p>
            </div>
            <span id="chatTotal" class="chat-total">{{ $conversations->count() }}</span>
        </div>

        <div id="conversationList" class="conversation-list">
            <div class="chat-empty-list">Memuat percakapan...</div>
        </div>
    </aside>

    <section class="admin-chat-main">
        <div id="adminChatWelcome" class="admin-chat-welcome">
            <div class="welcome-icon">B</div>
            <h2>BooksVy Live Chat</h2>
            <p>Pilih percakapan di sebelah kiri untuk mulai membalas pesan pelanggan.</p>
        </div>

        <div id="adminChatRoom" hidden>
            <div class="admin-chat-header">
                <div class="bv-avatar">U</div>
                <div>
                    <strong id="activeUserName">Nama User</strong>
                    <span id="activeUserEmail">email@example.com</span>
                </div>
            </div>

            <div id="adminChatMessages" class="admin-chat-messages"></div>

            <form id="adminChatForm" class="admin-chat-form">
                <input
                    type="text"
                    id="adminChatInput"
                    maxlength="2000"
                    placeholder="Tulis balasan untuk pelanggan..."
                    autocomplete="off"
                    required
                >
                <button type="submit" id="adminChatSend">Kirim</button>
            </form>
        </div>
    </section>
</div>

<div id="adminChatError" class="admin-chat-error" hidden></div>

<style>
.admin-chat-layout {
    display:grid;
    grid-template-columns:320px minmax(0,1fr);
    min-height:650px;
    height:calc(100vh - 210px);
    max-height:780px;
    background:#fff;
    border:1px solid #e8eaf0;
    border-radius:15px;
    overflow:hidden;
}
.admin-chat-sidebar {
    border-right:1px solid #e9ebef;
    display:flex;
    flex-direction:column;
    min-width:0;
}
.admin-chat-sidebar-heading {
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:21px 19px;
    border-bottom:1px solid #edf0f3;
}
.admin-chat-sidebar-heading h2 {
    margin:0;
    color:#172b4d;
    font-size:16px;
}
.admin-chat-sidebar-heading p {
    margin:5px 0 0;
    color:#929bab;
    font-size:11px;
}
.chat-total {
    background:#f3eee4;
    color:#96743e;
    padding:5px 10px;
    border-radius:20px;
    font-size:11px;
    font-weight:800;
}
.conversation-list {
    flex:1;
    overflow-y:auto;
}
.conversation-item {
    display:flex;
    width:100%;
    align-items:center;
    gap:11px;
    padding:15px 17px;
    border:0;
    border-bottom:1px solid #f1f2f5;
    background:#fff;
    text-align:left;
    cursor:pointer;
}
.conversation-item:hover { background:#f8f9fb; }
.conversation-item.active {
    background:#f1f4f9;
    border-left:3px solid #b4935b;
    padding-left:14px;
}
.conversation-avatar {
    width:40px;
    height:40px;
    flex-shrink:0;
    display:grid;
    place-items:center;
    border-radius:50%;
    background:#e9edf5;
    color:#172b4d;
    font-weight:800;
}
.conversation-info { min-width:0; flex:1; }
.conversation-info strong {
    display:block;
    color:#263750;
    font-size:12px;
    overflow:hidden;
    white-space:nowrap;
    text-overflow:ellipsis;
}
.conversation-info small {
    display:block;
    color:#98a1af;
    font-size:10px;
    margin-top:5px;
}
.conversation-preview {
    display:block;
    color:#8993a3;
    font-size:11px;
    margin-top:5px;
    overflow:hidden;
    white-space:nowrap;
    text-overflow:ellipsis;
}
.conversation-unread {
    display:grid;
    place-items:center;
    min-width:19px;
    height:19px;
    padding:0 5px;
    border-radius:20px;
    background:#b4935b;
    color:#fff;
    font-size:10px;
    font-weight:800;
}
.chat-empty-list {
    padding:30px 18px;
    color:#9aa3b1;
    text-align:center;
    font-size:12px;
}
.admin-chat-main {
    min-width:0;
    display:flex;
    flex-direction:column;
    background:#f7f8fa;
}
.admin-chat-welcome {
    flex:1;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    padding:30px;
    text-align:center;
}
.welcome-icon {
    display:grid;
    place-items:center;
    width:65px;
    height:65px;
    border-radius:50%;
    background:#172b4d;
    color:#c5a36a;
    font-family:Georgia,serif;
    font-size:30px;
}
.admin-chat-welcome h2 {
    margin:20px 0 8px;
    color:#172b4d;
    font-size:19px;
}
.admin-chat-welcome p {
    max-width:330px;
    color:#929bab;
    font-size:12px;
    line-height:1.7;
}
.admin-chat-header {
    display:flex;
    align-items:center;
    gap:12px;
    padding:16px 21px;
    background:#fff;
    border-bottom:1px solid #e9ebef;
}
.bv-avatar {
    width:41px;
    height:41px;
    display:grid;
    place-items:center;
    flex-shrink:0;
    border-radius:50%;
    background:#172b4d;
    color:#c5a36a;
    font-family:Georgia,serif;
    font-size:20px;
}
.admin-chat-header strong {
    display:block;
    color:#263750;
    font-size:13px;
}
.admin-chat-header span {
    display:block;
    color:#929bab;
    font-size:11px;
    margin-top:4px;
}
.admin-chat-messages {
    flex:1;
    min-height:0;
    overflow-y:auto;
    padding:23px;
    display:flex;
    flex-direction:column;
    gap:13px;
}
.admin-message {
    display:flex;
    flex-direction:column;
    gap:5px;
    max-width:76%;
}
.admin-message.mine {
    align-self:flex-end;
    align-items:flex-end;
}
.admin-message.theirs {
    align-self:flex-start;
    align-items:flex-start;
}
.admin-message-bubble {
    padding:11px 15px;
    border-radius:13px;
    font-size:12px;
    line-height:1.65;
    white-space:pre-wrap;
    overflow-wrap:anywhere;
}
.admin-message.mine .admin-message-bubble {
    background:#172b4d;
    color:white;
    border-bottom-right-radius:4px;
}
.admin-message.theirs .admin-message-bubble {
    background:white;
    border:1px solid #e8ebf0;
    color:#35445b;
    border-bottom-left-radius:4px;
}
.admin-message-meta {
    color:#98a1af;
    font-size:10px;
    padding:0 3px;
}
.admin-chat-form {
    display:flex;
    gap:10px;
    padding:14px;
    background:white;
    border-top:1px solid #e9ebef;
}
.admin-chat-form input {
    flex:1;
    min-width:0;
    border:1px solid #e2e6ec;
    border-radius:9px;
    padding:12px 14px;
    font:inherit;
    font-size:12px;
    outline:none;
}
.admin-chat-form input:focus { border-color:#b4935b; }
.admin-chat-form button {
    padding:0 20px;
    border:0;
    border-radius:8px;
    background:#172b4d;
    color:white;
    font-weight:700;
    font-size:12px;
    cursor:pointer;
}
.admin-chat-form button:disabled { opacity:.6; cursor:not-allowed; }
.admin-chat-error {
    margin-top:12px;
    padding:12px;
    background:#fff0ef;
    color:#a33e38;
    border-radius:9px;
    font-size:12px;
}
@media(max-width:850px) {
    .admin-chat-layout {
        grid-template-columns:250px minmax(0,1fr);
        height:calc(100vh - 190px);
    }
}
@media(max-width:650px) {
    .admin-chat-layout {
        grid-template-columns:1fr;
        height:auto;
        max-height:none;
    }
    .admin-chat-sidebar { max-height:260px; }
    .conversation-list { max-height:190px; }
    .admin-chat-main { min-height:480px; }
    .admin-chat-messages { min-height:300px; }
    .admin-message { max-width:88%; }
}


</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const listBox = document.getElementById('conversationList');
    const totalBox = document.getElementById('chatTotal');
    const welcome = document.getElementById('adminChatWelcome');
    const room = document.getElementById('adminChatRoom');
    const messagesBox = document.getElementById('adminChatMessages');
    const form = document.getElementById('adminChatForm');
    const input = document.getElementById('adminChatInput');
    const sendButton = document.getElementById('adminChatSend');
    const errorBox = document.getElementById('adminChatError');
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    const listUrl = @json(route('admin.chats.list'));
    const baseUrl = @json(url('/admin/chats'));

    let activeId = null;
    let activeName = '';
    let activeEmail = '';
    let lastMessageId = 0;
    let firstLoad = true;
    let conversations = [];

    function showError(message) {
        errorBox.textContent = message;
        errorBox.hidden = false;
    }

    function renderConversations(items) {
        conversations = items;
        totalBox.textContent = items.length;
        listBox.replaceChildren();

        if (!items.length) {
            const empty = document.createElement('div');
            empty.className = 'chat-empty-list';
            empty.textContent = 'Belum ada pelanggan yang menghubungi admin.';
            listBox.appendChild(empty);
            activeId = null;
            room.hidden = true;
            welcome.hidden = false;
            return;
        }

        items.forEach(function (conversation) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'conversation-item' + (Number(conversation.id) === Number(activeId) ? ' active' : '');

            const avatar = document.createElement('span');
            avatar.className = 'conversation-avatar';
            avatar.textContent = (conversation.user_name || 'U').charAt(0).toUpperCase();

            const info = document.createElement('span');
            info.className = 'conversation-info';

            const name = document.createElement('strong');
            name.textContent = conversation.user_name;

            const preview = document.createElement('span');
            preview.className = 'conversation-preview';
            preview.textContent = conversation.last_message || 'Belum ada pesan';

            const email = document.createElement('small');
            email.textContent = conversation.user_email;

            info.append(name, preview, email);
            button.append(avatar, info);

            if (Number(conversation.unread_count) > 0) {
                const unread = document.createElement('span');
                unread.className = 'conversation-unread';
                unread.textContent = conversation.unread_count;
                button.appendChild(unread);
            }

            button.addEventListener('click', function () {
                selectConversation(conversation);
            });

            listBox.appendChild(button);
        });

        if (activeId && !items.some(item => Number(item.id) === Number(activeId))) {
            activeId = null;
            room.hidden = true;
            welcome.hidden = false;
        }
    }

    async function loadConversations() {
        try {
            const response = await fetch(listUrl, {
                headers: { 'Accept': 'application/json' }
            });

            if (!response.ok) throw new Error('Daftar percakapan gagal dimuat.');

            const data = await response.json();
            renderConversations(data.conversations || []);
            errorBox.hidden = true;

            if (!activeId && conversations.length) {
                selectConversation(conversations[0]);
            }
        } catch (error) {
            showError(error.message);
        }
    }

    function selectConversation(conversation) {
        activeId = conversation.id;
        activeName = conversation.user_name;
        activeEmail = conversation.user_email;
        lastMessageId = 0;
        firstLoad = true;

        document.getElementById('activeUserName').textContent = activeName;
        document.getElementById('activeUserEmail').textContent = activeEmail;

        welcome.hidden = true;
        room.hidden = false;

        renderConversations(conversations);
        loadMessages();
    }

    async function loadMessages() {
        if (!activeId) return;

        const currentId = activeId;

        try {
            const response = await fetch(`${baseUrl}/${currentId}/messages`, {
                headers: { 'Accept': 'application/json' }
            });

            if (!response.ok) throw new Error('Pesan gagal dimuat.');

            const data = await response.json();

            if (Number(activeId) !== Number(currentId)) return;

            renderMessages(data.messages || []);
            errorBox.hidden = true;
        } catch (error) {
            showError(error.message);
        }
    }

    function renderMessages(messages) {
        const newestId = messages.length ? messages[messages.length - 1].id : 0;
        const wasNearBottom = messagesBox.scrollHeight - messagesBox.scrollTop - messagesBox.clientHeight < 100;

        if (newestId === lastMessageId && !firstLoad) return;

        messagesBox.replaceChildren();

        if (!messages.length) {
            const empty = document.createElement('div');
            empty.className = 'chat-empty-list';
            empty.textContent = 'Mulai percakapan dengan mengirim balasan.';
            messagesBox.appendChild(empty);
        }

        messages.forEach(function (message) {
            const wrapper = document.createElement('div');
            wrapper.className = 'admin-message ' + (message.is_mine ? 'mine' : 'theirs');

            const bubble = document.createElement('div');
            bubble.className = 'admin-message-bubble';
            bubble.textContent = message.message;

            const meta = document.createElement('div');
            meta.className = 'admin-message-meta';
            meta.textContent = (message.is_mine ? 'Admin · ' : 'Pelanggan · ') + message.created_at;

            wrapper.append(bubble, meta);
            messagesBox.appendChild(wrapper);
        });

        if (firstLoad || wasNearBottom || newestId > lastMessageId) {
            messagesBox.scrollTop = messagesBox.scrollHeight;
        }

        lastMessageId = newestId;
        firstLoad = false;
    }

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        const message = input.value.trim();
        if (!message || !activeId) return;

        sendButton.disabled = true;

        try {
            const response = await fetch(`${baseUrl}/${activeId}/messages`, {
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
                throw new Error(data.message || 'Balasan gagal dikirim.');
            }

            input.value = '';
            await loadMessages();
            await loadConversations();
            input.focus();
        } catch (error) {
            showError(error.message);
        } finally {
            sendButton.disabled = false;
        }
    });

    loadConversations();
    setInterval(loadConversations, 5000);
    setInterval(loadMessages, 3000);
});
</script>
@endsection
