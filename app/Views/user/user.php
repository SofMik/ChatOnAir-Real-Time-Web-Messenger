<?php
$avatarUrl = $user['avatar']
    ? "/ChatOnAir/public/uploads/avatars/" . htmlspecialchars($user['avatar'])
    : "/ChatOnAir/public/uploads/avatars/default-avatar.png";

$username = htmlspecialchars($user['nickname'] ?: $user['email']);
?>

<!-- Одна строка: аватар + приветствие -->
<div class="profile-header">
    <img src="<?= $avatarUrl ?> " class="avatar">
    <h3 class="auth_h3">Hello, <?= $username ?>!</h3>
</div>

<!-- Вторая строка: текст-пояснение -->
<div class="empty-chat-info">
    <p class="p-info">You can change your avatar and nickname in Settings.</p>
</div>