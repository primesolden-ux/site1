<div class="profile-page">
    <div class="profile-header">
        <h1>Настройки профиля</h1>
        <p>Управление вашими персональными данными</p>
    </div>
    
    <div class="profile-layout">
        <aside class="profile-sidebar">
            <nav class="profile-nav">
                <a href="/profile" class="nav-item">
                    <i class="nav-icon">📊</i>
                    <span>Обзор</span>
                </a>
                <a href="/profile/orders" class="nav-item">
                    <i class="nav-icon">📦</i>
                    <span>Мои заказы</span>
                </a>
                <a href="/profile/settings" class="nav-item active">
                    <i class="nav-icon">⚙️</i>
                    <span>Настройки</span>
                </a>
                <a href="/logout" class="nav-item">
                    <i class="nav-icon">🚪</i>
                    <span>Выйти</span>
                </a>
            </nav>
        </aside>
        
        <main class="profile-content">
            <div class="settings-card">
                <?php if (isset($success)): ?>
                    <div class="alert alert-success">
                        <i class="alert-icon">✅</i>
                        <span><?= $success ?></span>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-error">
                        <i class="alert-icon">⚠️</i>
                        <span><?= $error ?></span>
                    </div>
                <?php endif; ?>
                
                <form method="POST" class="settings-form" id="settings-form">
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="section-icon">👤</i>
                            Основная информация
                        </h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name" class="form-label">Имя *</label>
                                <input type="text" id="name" name="name" 
                                       value="<?= htmlspecialchars($user['name'] ?? '') ?>" 
                                       required class="form-input"
                                       placeholder="Ваше имя">
                                <div class="form-error" id="name-error"></div>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" 
                                       value="<?= htmlspecialchars($user['email'] ?? '') ?>" 
                                       disabled class="form-input disabled"
                                       placeholder="Ваш email">
                                <div class="form-help">Email нельзя изменить</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h3 class="section-title">
                            <i class="section-icon">📞</i>
                            Контактная информация
                        </h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone" class="form-label">Телефон *</label>
                                <input type="tel" id="phone" name="phone" 
                                       value="<?= htmlspecialchars($user['phone'] ?? '') ?>" 
                                       required class="form-input"
                                       placeholder="+7 XXX XXX XX XX">
                                <div class="form-help">Формат: +7 XXX XXX XX XX</div>
                                <div class="form-error" id="phone-error"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary" id="submit-btn">
                            <span class="btn-text">Сохранить изменения</span>
                            <span class="btn-loader" style="display: none;">⏳</span>
                        </button>
                        <a href="/profile" class="btn btn-secondary">Отмена</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('settings-form');
    const phoneInput = document.getElementById('phone');
    const submitBtn = document.getElementById('submit-btn');
    const btnText = document.querySelector('.btn-text');
    const btnLoader = document.querySelector('.btn-loader');
    
    // Элементы для ошибок
    const errors = {
        name: document.getElementById('name-error'),
        phone: document.getElementById('phone-error')
    };
    
    // Маска для телефона
    phoneInput.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        
        if (value.startsWith('7') || value.startsWith('8')) {
            value = '7' + value.substring(1);
        }
        
        if (value.startsWith('7') && value.length > 1) {
            let formatted = '+7';
            if (value.length > 1) formatted += ' ' + value.substring(1, 4);
            if (value.length > 4) formatted += ' ' + value.substring(4, 7);
            if (value.length > 7) formatted += ' ' + value.substring(7, 9);
            if (value.length > 9) formatted += ' ' + value.substring(9, 11);
            
            e.target.value = formatted;
        }
        
        validatePhone();
        updateSubmitButton();
    });
    
    // Валидация
    function validateName() {
        const name = document.getElementById('name').value.trim();
        const isValid = name.length >= 2;
        
        if (!isValid && name.length > 0) {
            showError('name', 'Имя должно содержать минимум 2 символа');
        } else {
            hideError('name');
        }
        
        return isValid;
    }
    
    function validatePhone() {
        const phone = phoneInput.value;
        const phoneRegex = /^\+7\s\d{3}\s\d{3}\s\d{2}\s\d{2}$/;
        const isValid = phoneRegex.test(phone);
        
        if (!isValid && phone.length > 0) {
            showError('phone', 'Формат: +7 XXX XXX XX XX');
        } else {
            hideError('phone');
        }
        
        return isValid;
    }
    
    function showError(field, message) {
        errors[field].textContent = message;
        errors[field].style.display = 'block';
        document.getElementById(field).style.borderColor = '#dc3545';
    }
    
    function hideError(field) {
        errors[field].style.display = 'none';
        document.getElementById(field).style.borderColor = '#ddd';
    }
    
    function updateSubmitButton() {
        const nameValid = validateName();
        const phoneValid = validatePhone();
        const allValid = nameValid && phoneValid;
        submitBtn.disabled = !allValid;
    }
    
    // Валидация при отправке
    form.addEventListener('submit', function(e) {
        const nameValid = validateName();
        const phoneValid = validatePhone();
        
        if (!nameValid || !phoneValid) {
            e.preventDefault();
            return;
        }
        
        // Показываем загрузку
        btnText.style.display = 'none';
        btnLoader.style.display = 'inline-block';
        submitBtn.disabled = true;
    });
    
    // Валидация при вводе
    document.getElementById('name').addEventListener('input', validateName);
    phoneInput.addEventListener('blur', validatePhone);
    
    // Инициализация валидации
    updateSubmitButton();
});
</script>

<style>
.profile-page {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
}

.profile-header {
    text-align: center;
    margin-bottom: 2rem;
}

.profile-header h1 {
    color: #2c3e50;
    font-size: 2rem;
    margin: 0 0 0.5rem 0;
}

.profile-header p {
    color: #7f8c8d;
    margin: 0;
    font-size: 1.1rem;
}

.profile-layout {
    display: grid;
    grid-template-columns: 250px 1fr;
    gap: 2rem;
    margin-top: 2rem;
}

.profile-sidebar {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    height: fit-content;
}

.profile-nav {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    text-decoration: none;
    color: #2c3e50;
    border-radius: 8px;
    transition: all 0.2s;
    font-weight: 500;
}

.nav-item:hover {
    background: #f8f9fa;
    color: #3498db;
}

.nav-item.active {
    background: #3498db;
    color: white;
}

.nav-icon {
    font-size: 1.25rem;
}

.profile-content {
    min-height: 500px;
}

.settings-card {
    background: white;
    border-radius: 12px;
    padding: 2rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.settings-form {
    max-width: 500px;
}

.form-section {
    margin-bottom: 2.5rem;
}

.section-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
    color: #2c3e50;
    font-size: 1.25rem;
    font-weight: 600;
}

.section-icon {
    font-size: 1.5rem;
}

.form-row {
    margin-bottom: 1.5rem;
}

.form-group {
    position: relative;
}

.form-label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #2c3e50;
    font-size: 0.9rem;
}

.form-input {
    width: 100%;
    padding: 0.875rem 1rem;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.2s;
    background: white;
}

.form-input:focus {
    outline: none;
    border-color: #3498db;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

.form-input.disabled {
    background: #f8f9fa;
    color: #6c757d;
    cursor: not-allowed;
}

.form-help {
    font-size: 0.75rem;
    color: #6c757d;
    margin-top: 0.25rem;
}

.form-error {
    display: none;
    font-size: 0.75rem;
    color: #e74c3c;
    margin-top: 0.25rem;
}

.alert {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 1rem 1.25rem;
    border-radius: 8px;
    margin-bottom: 1.5rem;
    font-size: 0.9rem;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.alert-icon {
    font-size: 1.125rem;
}

.form-actions {
    display: flex;
    gap: 1rem;
    margin-top: 2rem;
    padding-top: 1.5rem;
    border-top: 1px solid #e9ecef;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.2s;
    gap: 0.5rem;
}

.btn-primary {
    background: #3498db;
    color: white;
}

.btn-primary:hover:not(:disabled) {
    background: #2980b9;
    transform: translateY(-1px);
}

.btn-primary:disabled {
    background: #bdc3c7;
    cursor: not-allowed;
    transform: none;
}

.btn-secondary {
    background: #95a5a6;
    color: white;
}

.btn-secondary:hover {
    background: #7f8c8d;
}

.btn-loader {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* Адаптивность */
@media (max-width: 768px) {
    .profile-layout {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .profile-sidebar {
        order: 2;
    }
    
    .profile-content {
        order: 1;
    }
    
    .profile-nav {
        flex-direction: row;
        overflow-x: auto;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
    }
}
</style>