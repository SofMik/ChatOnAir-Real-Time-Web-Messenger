<div id="chat"
    class="chat-box"
    data-chat-id="<?= $chatId ?>"
    data-user-id="<?= $userId ?>"
    data-contact-id="<?= $contactId ?>"
    data-notify="<?= $notifications_enabled ?>">

    <div id="messages" class="messages-box">

        <h2 class="chat-title">
            <?php if (!empty($isGroup) && $isGroup): ?>
                Group: <?= htmlspecialchars(\App\Services\ChatService::getGroupTitle($chatId)) ?>
            <?php else: ?>
                Chat with <?= htmlspecialchars($contact['nickname'] ?: $contact['email']) ?>
            <?php endif; ?>
        </h2>

        <?php if (empty($isGroup) || !$isGroup): ?>
            <h2 class="chat-title">
                Chat with <?= htmlspecialchars($contact['nickname'] ?: $contact['email']) ?>
            </h2>
        <?php endif; ?>

        <?php if (empty($messages)): ?>

            <div class="no-messages">
                No messages yet. Say hello to start the conversation.
            </div>

        <?php else: ?>
            <?php foreach ($messages as $m): ?>
                <?php $messageClass = ($m['user_id'] == $userId) ? 'me' : 'other'; ?>
                <div class="message <?= $messageClass ?>" data-id="<?= $m['id'] ?>">

                    <div class="author">
                        <?= $m['user_id'] == $userId ? 'You' : htmlspecialchars($m['nickname'] ?: $m['email']) ?>
                    </div>

                    <!-- text of message -->
                    <div class="text"><?= htmlspecialchars($m['text']) ?></div>

                    <!-- МЕТА (edited / время) -->
                    <div class="meta">
                        <?php if ($m['is_edited']): ?>
                            edited • <?= date('d.m.Y H:i', strtotime($m['created_at'])) ?>
                        <?php else: ?>
                            <?= date('d.m.Y H:i', strtotime($m['created_at'])) ?>
                        <?php endif; ?>
                    </div>

                </div>
            <?php endforeach; ?>

        <?php endif; ?>

    </div>

    <div class="input-row">
        <input type="text" id="messageInput" class="msg-input" placeholder="Type your message here...">
        <button id="sendBtn" class="send-btn">
            <img src="/ChatOnAir/public/uploads/img/sendBtn.png" alt="Send" class="send-icon">
        </button>
    </div>
</div>

<!-- Message-menu -->
<div id="msg-menu" class="msg-menu">
    <div data-action="edit">Edit message</div>
    <div data-action="delete">Delete message</div>
    <div data-action="forward">Forward message</div>
</div>

<!-- Forward-modal -->
<div id="forward-modal" class="forward-modal">
    <div class="forward-window">
        <h3 class="forward-window-user">Forward to</h3>

        <div id="forward-contact-list"
            class="forward-list">
        </div>
    </div>
</div>

<script src="/ChatOnAir/public/js/message.js?v=<?= time() ?>"></script>
<script src="/ChatOnAir/public/js/chat.js?v=<?= time() ?>"></script>