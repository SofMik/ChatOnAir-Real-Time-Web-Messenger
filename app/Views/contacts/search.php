<div class="profile-header">
    <h3 class="auth_h3">User search</h3>
</div>

<form method="get" action="/ChatOnAir/public/contacts/search" class="form_search">
    <input type="text" name="q"
        value="<?= htmlspecialchars($query) ?>"
        placeholder="Search by nickname or email"
        class="input_search">
    <button type="submit" class="button_auth search">Search</button>
</form>

<?php if (!empty($results)): ?>
    <?php foreach ($results as $u): ?>
        <?php
        // Правильная логика аватара
        $avatarUrl = $u['avatar']
            ? "/ChatOnAir/public/uploads/avatars/" . htmlspecialchars($u['avatar'])
            : "/ChatOnAir/public/uploads/avatars/default-avatar.png";
        ?>
        <div class="search-results">

            <!-- Аватар -->
            <img src="<?= $avatarUrl ?>" class="avatar">

            <!-- Имя -->
            <strong><?= htmlspecialchars($u['nickname'] ?: $u['email']) ?></strong>

            <!-- Кнопка Add -->
            <form method="post" action="/ChatOnAir/public/contacts/add">
                <input type="hidden" name="csrf_token" value="<?= \App\Core\Session::csrfToken() ?>">
                <input type="hidden" name="contact_id" value="<?= $u['id'] ?>">
                <button type="submit" class="button_auth add">Add</button>
            </form>

        </div>

    <?php endforeach; ?>
<?php elseif (!empty($query)): ?>
    <p>No users found. Try again!</p>
<?php endif; ?>