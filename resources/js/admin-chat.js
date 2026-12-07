function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
}

async function requestJson(url, options = {}) {
    const headers = {
        Accept: 'application/json',
        'X-CSRF-TOKEN': csrfToken(),
        ...options.headers,
    };

    if (options.body) {
        headers['Content-Type'] = 'application/json';
    }

    const response = await fetch(url, {
        credentials: 'same-origin',
        ...options,
        headers,
    });
    const payload = await response.json().catch(() => ({}));

    if (!response.ok) {
        throw new Error(payload.errors?.message?.[0] ?? payload.message ?? 'Không thể tải nội dung tin nhắn.');
    }

    return payload;
}

function formatMessageTime(value) {
    if (!value) {
        return '';
    }

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return '';
    }

    return new Intl.DateTimeFormat('vi-VN', { hour: '2-digit', minute: '2-digit' }).format(date);
}

function formatConversationTime(value) {
    if (!value) {
        return '';
    }

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return '';
    }

    const isToday = new Date().toDateString() === date.toDateString();
    const options = isToday ? { hour: '2-digit', minute: '2-digit' } : { day: '2-digit', month: '2-digit' };

    return new Intl.DateTimeFormat('vi-VN', options).format(date);
}

function messageNode(message) {
    const row = document.createElement('div');
    const isMine = message.sender_type === 'admin';
    row.className = `chat-message-row${isMine ? ' chat-message-row--mine' : ''}`;

    const bubble = document.createElement('article');
    bubble.className = 'chat-message-bubble';

    const body = document.createElement('p');
    body.className = 'chat-message-body';
    const content = String(message.body ?? '');
    const urlPattern = /https?:\/\/[^\s<>]+/g;
    let contentPosition = 0;

    for (const match of content.matchAll(urlPattern)) {
        body.append(document.createTextNode(content.slice(contentPosition, match.index)));

        const link = document.createElement('a');
        link.href = match[0];
        link.target = '_blank';
        link.rel = 'noopener noreferrer';
        link.textContent = match[0];
        body.append(link);
        contentPosition = match.index + match[0].length;
    }

    body.append(document.createTextNode(content.slice(contentPosition)));
    bubble.append(body);

    const time = document.createElement('time');
    time.className = 'chat-message-time';
    time.dateTime = message.created_at ?? '';
    time.textContent = formatMessageTime(message.created_at);
    bubble.append(time);
    row.append(bubble);

    return row;
}

function conversationNode(conversation, selectedId) {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = `admin-chat-conversation${String(conversation.id) === String(selectedId) ? ' is-active' : ''}`;
    button.dataset.conversationId = String(conversation.id);
    button.dataset.conversationName = conversation.name;
    button.dataset.conversationEmail = conversation.email ?? '';
    button.setAttribute('aria-current', String(conversation.id) === String(selectedId) ? 'true' : 'false');

    const avatar = document.createElement('span');
    avatar.className = 'admin-chat-avatar';
    avatar.setAttribute('aria-hidden', 'true');
    avatar.textContent = [...(conversation.name ?? 'K')][0]?.toLocaleUpperCase('vi-VN') ?? 'K';
    button.append(avatar);

    const copy = document.createElement('span');
    copy.className = 'admin-chat-conversation-copy';

    const top = document.createElement('span');
    top.className = 'admin-chat-conversation-top';
    const name = document.createElement('span');
    name.className = 'admin-chat-conversation-name';
    name.textContent = conversation.name;
    const time = document.createElement('time');
    time.className = 'admin-chat-conversation-time';
    time.dateTime = conversation.last_message_at ?? '';
    time.textContent = formatConversationTime(conversation.last_message_at);
    top.append(name, time);

    const bottom = document.createElement('span');
    bottom.className = 'admin-chat-conversation-bottom';
    const preview = document.createElement('span');
    preview.className = 'admin-chat-conversation-preview';
    preview.textContent = conversation.preview || 'Chưa có tin nhắn';
    bottom.append(preview);

    const unread = document.createElement('span');
    unread.className = 'admin-chat-unread';
    unread.hidden = !conversation.unread_count;
    unread.textContent = String(conversation.unread_count);
    unread.setAttribute('aria-label', `${conversation.unread_count} tin nhắn chưa đọc`);
    bottom.append(unread);

    copy.append(top, bottom);
    button.append(copy);

    return button;
}

export function initializeAdminChat() {
    const root = document.querySelector('[data-admin-chat]');

    if (!root) {
        return;
    }

    const list = root.querySelector('[data-chat-conversation-list]');
    const listEmpty = root.querySelector('[data-chat-list-empty]');
    const loadMoreButton = root.querySelector('[data-chat-load-more]');
    const emptyState = root.querySelector('[data-chat-empty-state]');
    const thread = root.querySelector('[data-chat-thread]');
    const name = root.querySelector('[data-chat-customer-name]');
    const email = root.querySelector('[data-chat-customer-email]');
    const avatar = root.querySelector('[data-chat-avatar]');
    const messageList = root.querySelector('[data-chat-message-list]');
    const emptyMessage = root.querySelector('[data-chat-empty]');
    const form = root.querySelector('[data-chat-form]');
    const input = root.querySelector('[data-chat-input]');
    const sendButton = root.querySelector('[data-chat-send]');
    const errorMessage = root.querySelector('[data-chat-error]');
    const backButton = root.querySelector('[data-chat-back]');

    if (!list || !listEmpty || !loadMoreButton || !emptyState || !thread || !messageList || !emptyMessage || !form || !input || !sendButton) {
        return;
    }

    let selectedId = null;
    let isSending = false;
    let isRefreshingList = false;
    let isAdminChannelSubscribed = false;
    let conversationRefreshQueued = false;
    let isRefreshingMessages = false;
    let refreshQueued = false;
    let queuedScroll = false;
    let isLoadingMore = false;
    let hasMoreConversations = false;
    let nextConversationPage = 1;
    let lastLoadedConversationPage = 0;
    let lastReadIncomingId = 0;
    let renderedMessageIds = '';
    const conversationPages = new Map();

    const urlFor = (template, conversationId = selectedId) => template.replace('__conversation__', encodeURIComponent(conversationId));

    const showError = (message = '') => {
        if (!errorMessage) {
            return;
        }

        errorMessage.textContent = message;
        errorMessage.hidden = !message;
    };

    const renderMessages = (items, forceScroll = false) => {
        const wasNearBottom = messageList.scrollHeight - messageList.scrollTop - messageList.clientHeight < 64;
        const messageIds = items.map((message) => String(message.id)).join(',');

        if (messageIds === renderedMessageIds) {
            if (forceScroll) {
                messageList.scrollTop = messageList.scrollHeight;
            }

            return;
        }

        renderedMessageIds = messageIds;
        messageList.querySelectorAll('.chat-message-row').forEach((row) => row.remove());
        emptyMessage.hidden = items.length > 0;

        items.forEach((message) => messageList.append(messageNode(message)));

        if (forceScroll || wasNearBottom) {
            messageList.scrollTop = messageList.scrollHeight;
        }
    };

    const refreshConversations = async (page = 1) => {
        if (isRefreshingList) {
            if (page === 1) {
                conversationRefreshQueued = true;
            }

            return;
        }

        isRefreshingList = true;
        loadMoreButton.disabled = true;
        const scrollTop = list.scrollTop;
        const wasNearBottom = list.scrollHeight - list.scrollTop - list.clientHeight < 64;
        const focusedLoadMoreButton = document.activeElement === loadMoreButton;
        const focusedConversationId = list.contains(document.activeElement)
            ? document.activeElement.dataset.conversationId
            : null;

        try {
            const pageUrl = new URL(root.dataset.conversationsUrl, window.location.href);
            pageUrl.searchParams.set('page', String(page));
            const payload = await requestJson(pageUrl.toString());
            conversationPages.set(page, payload.conversations ?? []);

            if (page === 1) {
                hasMoreConversations = Boolean(payload.has_more);

                if (lastLoadedConversationPage > 1) {
                    nextConversationPage = lastLoadedConversationPage + 1;
                }
            }

            if (page >= lastLoadedConversationPage) {
                lastLoadedConversationPage = page;
                hasMoreConversations = Boolean(payload.has_more);
                nextConversationPage = payload.next_page ?? page + 1;
            }

            const uniqueConversations = new Map();
            [...conversationPages.entries()]
                .sort(([leftPage], [rightPage]) => leftPage - rightPage)
                .forEach(([, conversations]) => {
                    conversations.forEach((conversation) => {
                        if (!uniqueConversations.has(String(conversation.id))) {
                            uniqueConversations.set(String(conversation.id), conversation);
                        }
                    });
                });
            const items = [...uniqueConversations.values()];

            list.replaceChildren();
            list.append(listEmpty);
            listEmpty.textContent = 'Chưa có hội thoại nào.';
            listEmpty.hidden = items.length > 0;
            items.forEach((conversation) => {
                const button = conversationNode(conversation, selectedId);
                list.append(button);
            });
            loadMoreButton.hidden = !hasMoreConversations;
            list.append(loadMoreButton);
            list.scrollTop = page > 1 && wasNearBottom ? list.scrollHeight : scrollTop;

            if (focusedLoadMoreButton && !loadMoreButton.hidden) {
                loadMoreButton.focus({ preventScroll: true });
            } else {
                list.querySelector(`[data-conversation-id="${CSS.escape(focusedConversationId ?? '')}"]`)?.focus({ preventScroll: true });
            }
        } catch {
            if (conversationPages.size === 0) {
                listEmpty.textContent = 'Không thể tải danh sách hội thoại.';
                listEmpty.hidden = false;
            }
        } finally {
            isRefreshingList = false;
            loadMoreButton.disabled = isLoadingMore;

            if (conversationRefreshQueued) {
                conversationRefreshQueued = false;
                refreshConversations();
            }
        }
    };

    const markRead = async (items, conversationId) => {
        const incomingIds = items
            .filter((message) => message.sender_type === 'customer')
            .map((message) => Number(message.id));
        const newestIncomingId = Math.max(0, ...incomingIds);

        if (newestIncomingId <= lastReadIncomingId) {
            return;
        }

        await requestJson(urlFor(root.dataset.readUrlTemplate, conversationId), { method: 'PATCH' });

        if (String(selectedId) === String(conversationId)) {
            lastReadIncomingId = newestIncomingId;
        }
    };

    const refreshMessages = async (forceScroll = false) => {
        if (!selectedId) {
            return;
        }

        if (isRefreshingMessages) {
            refreshQueued = true;
            queuedScroll = queuedScroll || forceScroll;
            return;
        }

        const conversationId = selectedId;
        isRefreshingMessages = true;

        try {
            const payload = await requestJson(urlFor(root.dataset.messagesUrlTemplate, conversationId));

            if (String(selectedId) !== String(conversationId)) {
                return;
            }

            const items = payload.messages ?? [];
            renderMessages(items, forceScroll);
            await markRead(items, conversationId);
            showError();
        } catch (error) {
            if (String(selectedId) === String(conversationId)) {
                showError(error.message);
            }
        } finally {
            isRefreshingMessages = false;

            if (refreshQueued) {
                const shouldScroll = queuedScroll;
                refreshQueued = false;
                queuedScroll = false;
                refreshMessages(shouldScroll);
            }
        }
    };

    function selectConversation(conversation, focusInput = false) {
        selectedId = conversation.id;
        lastReadIncomingId = 0;
        root.classList.add('has-selection');
        emptyState.hidden = true;
        thread.hidden = false;
        name.textContent = conversation.name;
        email.textContent = conversation.email || 'Khách truy cập';
        avatar.textContent = [...(conversation.name ?? 'K')][0]?.toLocaleUpperCase('vi-VN') ?? 'K';
        showError();
        renderMessages([], true);
        refreshMessages(true).then(() => refreshConversations());

        if (focusInput && window.matchMedia('(min-width: 1024px)').matches) {
            input.focus();
        }
    }

    list.addEventListener('click', (event) => {
        const button = event.target.closest('[data-conversation-id]');

        if (!button) {
            return;
        }

        selectConversation({
            id: button.dataset.conversationId,
            name: button.dataset.conversationName,
            email: button.dataset.conversationEmail,
        }, true);
    });

    loadMoreButton?.addEventListener('click', async () => {
        if (isLoadingMore || !hasMoreConversations) {
            return;
        }

        isLoadingMore = true;
        loadMoreButton.disabled = true;
        loadMoreButton.textContent = 'Đang tải...';

        try {
            await refreshConversations(nextConversationPage);
        } finally {
            isLoadingMore = false;
            loadMoreButton.disabled = false;
            loadMoreButton.textContent = 'Tải hội thoại cũ hơn';
        }
    });

    backButton?.addEventListener('click', () => {
        selectedId = null;
        root.classList.remove('has-selection');
        thread.hidden = true;
        emptyState.hidden = false;
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const message = input.value.trim();

        if (!message || !selectedId || isSending) {
            return;
        }

        isSending = true;
        sendButton.disabled = true;
        input.disabled = true;
        showError();

        try {
            await requestJson(urlFor(root.dataset.sendUrlTemplate), {
                method: 'POST',
                body: JSON.stringify({ message }),
            });
            input.value = '';
            await refreshMessages(true);
            await refreshConversations();
            input.focus();
        } catch (error) {
            showError(error.message);
        } finally {
            isSending = false;
            sendButton.disabled = false;
            input.disabled = false;
        }
    });

    const echo = window.initializeChatEcho?.();
    const adminChannel = echo?.private('chat.admin');

    if (adminChannel) {
        adminChannel.listen('.chat.message.sent', (event) => {
            refreshConversations();

            if (String(selectedId) === String(event.conversation_id)) {
                refreshMessages();
            }
        });
        adminChannel.subscribed(() => {
            isAdminChannelSubscribed = true;
        });
        adminChannel.error(() => {
            isAdminChannelSubscribed = false;
        });
    }

    refreshConversations();
    window.setInterval(() => {
        const isSocketConnected = window.Echo?.connector?.pusher?.connection?.state === 'connected';

        if (!isAdminChannelSubscribed || !isSocketConnected) {
            refreshConversations();
            refreshMessages();
        }
    }, 15000);
}
