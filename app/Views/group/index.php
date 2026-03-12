<div class="profile-header">
    <h3 class="auth_h3">Create a group chat (3 users)</h3>
</div>

<form method="POST" action="/ChatOnAir/public/group/create" class="auth_form">

    <label>Select user #2:</label>
    <select name="user2" required>
        <option value="">-- choose --</option>
        <?php foreach ($contacts as $c): ?>
            <option value="<?= $c['id'] ?>">
                <?= htmlspecialchars($c['nickname'] ?: $c['email']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Select user #3:</label>
    <select name="user3" required>
        <option value="">-- choose --</option>
        <?php foreach ($contacts as $c): ?>
            <option value="<?= $c['id'] ?>">
                <?= htmlspecialchars($c['nickname'] ?: $c['email']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit" class="auth_btn">Create group</button>
</form>