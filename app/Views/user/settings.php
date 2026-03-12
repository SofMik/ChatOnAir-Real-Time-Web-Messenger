<div class="profile-header">
    <h3 class="auth_h3">My Profile settings</h3>
</div>
<hr style="margin:5px 0;">
<div class="settings_section">
    <h4 class="auth_h4">Avatar</h4>
    <?php
    $avatarUrl = $user['avatar']
        ? "/ChatOnAir/public/uploads/avatars/" . htmlspecialchars($user['avatar'])
        : "/ChatOnAir/public/uploads/avatars/default-avatar.png";
    ?>

    <!-- Аватар -->
    <div class="profile-header">
        <img src="<?= $avatarUrl ?>"
            class="avatar">
        <p class="p-info">This is your current avatar.</p>
    </div>

    <!-- Загрузка нового -->
    <form action="/ChatOnAir/public/settings/avatar" method="post"
        enctype="multipart/form-data"
        class="form_settings">
        <input type="hidden" name="csrf_token" value="<?= \App\Core\Session::csrfToken() ?>">

        <label for="avatar" class="label_settings">Upload new avatar:</label><br>
        <input type="file" id="avatar" name="avatar" accept="image/*" required>

        <button type="submit" class="button_auth save">Save</button>
    </form>

    <!-- Удаление аватара -->
    <?php if ($user['avatar']): ?>
        <form action="/ChatOnAir/public/settings/avatar/remove" method="post">
            <input type="hidden" name="csrf_token" value="<?= \App\Core\Session::csrfToken() ?>">

            <button type="submit" class="button_auth reset">Reset my avatar</button>
        </form>
    <?php endif; ?>
</div>
<hr style="margin:10px 0;">
<div class="settings_section">
    <h4 class="auth_h4">Nickname</h4>
    <!-- Nickname -->
    <form action="/ChatOnAir/public/settings/nickname" method="post"
        class="form_settings">
        <input type="hidden" name="csrf_token" value="<?= \App\Core\Session::csrfToken() ?>">

        <label for="nickname" class="label_settings">Use by Nickname:</label>
        <input id="nickname" type="text" name="nickname"
            value="<?= htmlspecialchars($user['nickname'] ?? '') ?>"
            class="input_settings">
        <button type="submit" class="button_auth save">Save</button>
    </form>

    <?php if (!empty($user['nickname'])): ?>
        <form action="/ChatOnAir/public/settings/nickname/remove" method="post"
            class="form_settings">
            <input type="hidden" name="csrf_token" value="<?= \App\Core\Session::csrfToken() ?>">

            <button type="submit" class="button_auth reset">Remove my nickname</button>
        </form>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
</div>

<hr style="margin:10px 0;">
<div class="settings_section">
    <h4 class="auth_h4">E-mail</h4>

    <!-- Hide email -->
    <form action="/ChatOnAir/public/settings/email-hidden" method="post"
        class="form_settings">
        <input type="hidden" name="csrf_token" value="<?= \App\Core\Session::csrfToken() ?>">

        <label for="email_hidden" class="label_settings">Click to hide your email:</label>
        <?php if ($user['nickname']): ?>
            <!-- Активная опция -->
            <input id="email_hidden" type="checkbox" name="email_hidden" class="checkbox_input"
                <?= $user['email_hidden'] ? 'checked' : '' ?>>
            <button type="submit" class="button_auth save">Save</button>

        <?php else: ?>
            <!-- Неактивная опция -->
            <input type="checkbox" disabled>
            <button type="submit" disabled class="button_auth save">Save</button>
            <p class="p-info">To hide your email, you need to set a nickname first.</p>
        <?php endif; ?>
    </form>
</div>