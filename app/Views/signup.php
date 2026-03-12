<div class="auth-box">
    <h2 class="auth_h2">Sign Up</h2>
    <form method="POST" action="/ChatOnAir/public/signup/submit" class="form_auth">
        <input type="hidden" name="csrf_token" value="<?= \App\Core\Session::csrfToken() ?>">

        <label>Email:</label>
        <input type="email" name="email" required class="input_auth">
        <label>Password:</label>
        <input type="password" name="password" required class="input_auth">
        <button type="submit" class="button_guest primary">Create Account</button>
    </form>
    <p class="auth-box_p"> Have an account? Login</p>
    <a href="/ChatOnAir/public/login" class="button_guest secondary">Login</a>
    <a href="/ChatOnAir/public/" class="button_guest home">Home</a>
</div>