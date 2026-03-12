<?php
$username = htmlspecialchars($user['nickname'] ?: $user['email']);
?>
<div class="profile-header">
    <h3 class="auth_h3">Hello, <?= $username ?>!</h3>
</div>
<div class="empty-chat-info">
    <p class="p-info">Select a contact on the left to start a chat.</p>
</div>