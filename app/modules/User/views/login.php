<div class="auth-page">
    <div class="auth-form">
        <h1>Вход в личный кабинет</h1>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required>
            </div>
            
            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Войти</button>
        </form>
        
        <div class="auth-links">
            <a href="/register">Создать аккаунт</a>
        </div>
    </div>
</div>

<style>
.auth-page {
    max-width: 400px;
    margin: 2rem auto;
    padding: 0 1rem;
}
.auth-form {
    background: #f9f9f9;
    padding: 2rem;
    border-radius: 8px;
}
.form-group {
    margin-bottom: 1rem;
}
.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: bold;
}
.form-group input {
    width: 100%;
    padding: 0.5rem;
    border: 1px solid #ddd;
    border-radius: 4px;
}
.btn-primary {
    background: #007bff;
    color: white;
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    width: 100%;
}
.alert {
    padding: 0.75rem;
    border-radius: 4px;
    margin-bottom: 1rem;
}
.alert-error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}
.auth-links {
    margin-top: 1rem;
    text-align: center;
}
</style>