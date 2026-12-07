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
        throw new Error(payload.errors?.message?.[0] ?? payload.message ?? 'Không thể gửi tin nhắn. Vui lòng thử lại.');
    }

    return payload;
}

function formatTime(value) {
    if (!value) {
        return '';
    }

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return '';
    }

    return new Intl.DateTimeFormat('vi-VN', { hour: '2-digit', minute: '2-digit' }).format(date);
}

function messageNode(message, isCustomer) {
    const row = document.createElement('div');
    const isMine = message.sender_type === (isCustomer ? 'customer' : 'admin');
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
    time.textContent = formatTime(message.created_at);
    bubble.append(time);

    row.append(bubble);

    return row;
}

export function initializeCustomerChat() {
    const productChatTrigger = document.querySelector('[data-product-chat-trigger]');
    const productChatDialog = document.querySelector('[data-product-chat-dialog]');
    const productChatConfirm = productChatDialog?.querySelector('[data-product-chat-confirm]');
    const productChatError = productChatDialog?.querySelector('[data-product-chat-error]');

    if (productChatTrigger && productChatDialog) {
        productChatTrigger.addEventListener('click', () => {
            if (!productChatDialog.open) {
                productChatDialog.showModal();
            }
        });

        productChatDialog.querySelectorAll('[data-product-chat-cancel]').forEach((button) => {
            button.addEventListener('click', () => productChatDialog.close());
        });

        productChatDialog.addEventListener('click', (event) => {
            if (event.target !== productChatDialog) {
                return;
            }

            const bounds = productChatDialog.getBoundingClientRect();

            if (event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom) {
                productChatDialog.close();
            }
        });
    }

    const widget = document.querySelector('[data-store-chat]');

    if (!widget) {
        return;
    }

    const trigger = widget.querySelector('[data-chat-trigger]');
    const panel = widget.querySelector('[data-chat-panel]');
    const closeButton = widget.querySelector('[data-chat-close]');

    if (!trigger || !panel) {
        return;
    }

    if (widget.dataset.authenticated !== 'true') {
        let isOpen = false;
        const setLoginPromptOpen = (open) => {
            isOpen = open;
            panel.hidden = !open;
            trigger.setAttribute('aria-expanded', String(open));

            if (open) {
                closeButton?.focus();
            } else {
                trigger.focus();
            }
        };

        trigger.addEventListener('click', () => setLoginPromptOpen(!isOpen));
        closeButton?.addEventListener('click', () => setLoginPromptOpen(false));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && isOpen && !productChatDialog?.open) {
                setLoginPromptOpen(false);
            }
        });

        return;
    }

    const messages = widget.querySelector('[data-chat-message-list]');
    const emptyMessage = widget.querySelector('[data-chat-empty]');
    const errorMessage = widget.querySelector('[data-chat-error]');
    const form = widget.querySelector('[data-chat-form]');
    const input = widget.querySelector('[data-chat-input]');
    const sendButton = widget.querySelector('[data-chat-send]');

    if (!messages || !emptyMessage || !form || !input || !sendButton) {
        return;
    }

    let isOpen = false;
    let isRefreshing = false;
    let refreshQueued = false;
    let queuedScroll = false;
    let isSending = false;
    let renderedMessageIds = '';
    let conversationId = null;
    let subscribedConversationId = null;
    let isConversationChannelSubscribed = false;

    const showError = (message = '') => {
        if (!errorMessage) {
            return;
        }

        errorMessage.textContent = message;
        errorMessage.hidden = !message;
    };

    const renderMessages = (items, forceScroll = false) => {
        const wasNearBottom = messages.scrollHeight - messages.scrollTop - messages.clientHeight < 64;
        const messageIds = items.map((message) => String(message.id)).join(',');

        if (messageIds === renderedMessageIds) {
            if (forceScroll) {
                messages.scrollTop = messages.scrollHeight;
            }

            return;
        }

        renderedMessageIds = messageIds;
        messages.querySelectorAll('.chat-message-row').forEach((row) => row.remove());
        emptyMessage.hidden = items.length > 0;

        items.forEach((message) => messages.append(messageNode(message, true)));

        if (forceScroll || wasNearBottom) {
            messages.scrollTop = messages.scrollHeight;
        }
    };

    const setConversationId = (value) => {
        const nextConversationId = value ? String(value) : null;

        if (nextConversationId === conversationId) {
            return;
        }

        if (subscribedConversationId) {
            window.Echo?.leave(`chat.conversations.${subscribedConversationId}`);
        }

        conversationId = nextConversationId;
        subscribedConversationId = null;
        isConversationChannelSubscribed = false;

        if (!conversationId) {
            return;
        }

        const echo = window.initializeChatEcho?.();

        if (!echo) {
            return;
        }

        subscribedConversationId = conversationId;
        const channel = echo.private(`chat.conversations.${conversationId}`);

        channel.listen('.chat.message.sent', (event) => {
            if (String(event.conversation_id) === String(conversationId)) {
                refreshMessages(isOpen);
            }
        });
        channel.subscribed(() => {
            isConversationChannelSubscribed = subscribedConversationId === conversationId;
        });
        channel.error(() => {
            if (subscribedConversationId === conversationId) {
                isConversationChannelSubscribed = false;
            }
        });
    };

    const refreshMessages = async (forceScroll = false) => {
        if (isRefreshing) {
            refreshQueued = true;
            queuedScroll = queuedScroll || forceScroll;
            return;
        }

        isRefreshing = true;

        try {
            const payload = await requestJson(widget.dataset.messagesUrl);
            setConversationId(payload.conversation_id);
            renderMessages(payload.messages ?? [], forceScroll);
            showError();
        } catch (error) {
            showError(error.message);
        } finally {
            isRefreshing = false;

            if (refreshQueued) {
                const shouldScroll = queuedScroll;
                refreshQueued = false;
                queuedScroll = false;
                refreshMessages(shouldScroll);
            }
        }
    };

    const sendMessage = async (message) => {
        if (!message || isSending) {
            return { success: false, error: 'Tin nhắn đang được gửi.' };
        }

        isSending = true;
        sendButton.disabled = true;
        input.disabled = true;
        showError();

        try {
            const payload = await requestJson(widget.dataset.sendUrl, {
                method: 'POST',
                body: JSON.stringify({ message }),
            });
            setConversationId(payload.conversation_id);
            await refreshMessages(true);

            return { success: true };
        } catch (error) {
            return { success: false, error: error.message };
        } finally {
            isSending = false;
            sendButton.disabled = false;
            input.disabled = false;
        }
    };

    const setOpen = (open) => {
        isOpen = open;
        panel.hidden = !open;
        trigger.setAttribute('aria-expanded', String(open));

        if (open) {
            const focusTarget = window.matchMedia('(max-width: 767px)').matches ? closeButton : input;
            focusTarget?.focus();
            refreshMessages(true);
        } else {
            trigger.focus();
        }
    };

    trigger.addEventListener('click', () => setOpen(!isOpen));
    closeButton?.addEventListener('click', () => setOpen(false));

    if (productChatTrigger && productChatDialog && productChatConfirm) {
        productChatConfirm.addEventListener('click', async () => {
            if (isSending) {
                return;
            }

            const productName = productChatTrigger.dataset.productName?.trim();
            const productUrl = productChatTrigger.dataset.productUrl;

            if (!productName || !productUrl) {
                return;
            }

            const message = `Tôi muốn hỏi về sản phẩm: ${productName}\n${new URL(productUrl, window.location.href).toString()}`;
            const originalText = productChatConfirm.textContent;
            productChatConfirm.disabled = true;
            productChatConfirm.textContent = 'Đang gửi...';

            if (productChatError) {
                productChatError.textContent = '';
                productChatError.hidden = true;
            }

            const result = await sendMessage(message);

            if (result.success) {
                productChatDialog.close();
                setOpen(true);
            } else if (productChatError) {
                productChatError.textContent = result.error;
                productChatError.hidden = false;
            }

            productChatConfirm.disabled = false;
            productChatConfirm.textContent = originalText;
        });
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isOpen && !productChatDialog?.open) {
            setOpen(false);
        }
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const message = input.value.trim();

        if (!message || isSending) {
            return;
        }

        const result = await sendMessage(message);

        if (!result.success) {
            showError(result.error);
            return;
        }

        input.value = '';
        input.focus();
    });

    window.setInterval(() => {
        const isSocketConnected = window.Echo?.connector?.pusher?.connection?.state === 'connected';

        if (isOpen && conversationId && (!isConversationChannelSubscribed || !isSocketConnected)) {
            refreshMessages();
        }
    }, 10000);
}
