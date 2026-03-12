<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>ChatOnAir</title>
    <link rel="stylesheet" href="/ChatOnAir/public/css/style.css?v=<?= time() ?>">


</head>

<body class="auth">
    <main>

        <?php

        use App\Services\ChatService;
        use App\Core\Session;

        $userId = Session::get('user_id');
        $groups = ChatService::getUserGroupChats($userId);
        ?>
        <audio id="notifySound" src="/ChatOnAir/public/sounds/notify.wav" preload="auto"></audio>

        <!-- contacts-panel -->
        <button class="burger-contacts" id="burgerContacts">☰ My contacts</button>

        <div class="contacts-panel">
            <h3 class="auth_h3">My contacts</h3>
            <?php if (!empty($contacts)): ?>

                <?php foreach ($contacts as $c): ?>
                    <?php
                    $avatarUrl = $c['avatar']
                        ? "/ChatOnAir/public/uploads/avatars/" . htmlspecialchars($c['avatar'])
                        : "/ChatOnAir/public/uploads/avatars/default-avatar.png";
                    ?>
                    <div class="contact-box">
                        <div class="contact-name">
                            <a href="/ChatOnAir/public/chats/open?contact_id=<?= $c['id'] ?>" class="contact-row">
                                <img src="<?= $avatarUrl ?>" class="small-avatar">
                                <span class="nickname">
                                    <?= htmlspecialchars($c['nickname'] ?: ($c['email_hidden'] ? 'Hidden user' : $c['email'])) ?>
                                </span>

                            </a>
                        </div>
                        <div class="contact-buttons">
                            <form method="post" action="/ChatOnAir/public/contacts/remove" style="display:inline;">
                                <input type="hidden" name="csrf_token" value="<?= \App\Core\Session::csrfToken() ?>">
                                <input type="hidden" name="contact_id" value="<?= $c['id'] ?>">

                                <!-- notifications -->
                                <span class="notify-icon <?= ($c['notifications_enabled'] ? '' : 'muted') ?>"
                                    data-contact-id="<?= $c['id'] ?>">
                                    <?= $c['notifications_enabled'] ? "🔔" : "🔕" ?>
                                </span>
                                <button class="contacts-panel-remove-btn">Remove</button>
                        </div>
                        </form>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>
                <p>No contacts yet</p>
            <?php endif; ?>
            <h3 class="auth_h3">My group chats</h3>

            <?php if (!empty($groups)): ?>
                <?php foreach ($groups as $g): ?>
                    <div class="contact-box">
                        <a href="/ChatOnAir/public/chats/open?chat_id=<?= $g['id'] ?>" class="contact-row">
                            <img src="/ChatOnAir/public/uploads/avatars/default-group.png" class="small-avatar">
                            <span class="nickname">
                                <?= htmlspecialchars(\App\Services\ChatService::getGroupTitle($g['id'])) ?>
                            </span>

                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No group chats yet</p>
            <?php endif; ?>

            <div class="button-box">
                <a href="/ChatOnAir/public/contacts/search" class="contacts-panel-search-btn">Search users</a>
            </div>
        </div>

        <!-- chat-area -->
        <div class="chat-area">
            <?= $content ?>
        </div>

        <!-- nav-panel -->
        <button class="burger-btn" id="burgerNav">☰ My profile</button>

        <div class="nav-panel">
            <a href="/ChatOnAir/public/profile">Profile</a>
            <a href="/ChatOnAir/public/settings">Settings</a>
            <a href="/ChatOnAir/public/group">Create group</a>
            <a href="/ChatOnAir/public/logout">Logout</a>
        </div>
    </main>
    <script src="/ChatOnAir/public/js/layout_auth.js?v=<?= time() ?>"></script>


    <script>
        window.csrfToken = "<?= \App\Core\Session::csrfToken() ?>";
    </script>

</body>

</html>