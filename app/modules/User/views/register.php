<div class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1>Регистрация</h1>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>
            
            <form method="POST" class="auth-form" id="register-form">
                <div class="form-group">
                    <label for="name">Имя *</label>
                    <input type="text" id="name" name="name" 
                           value="<?= htmlspecialchars($formData['name'] ?? '') ?>" 
                           required class="form-input"
                           placeholder="Ваше имя">
                    <div class="form-error" id="name-error"></div>
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" 
                           value="<?= htmlspecialchars($formData['email'] ?? '') ?>" 
                           required class="form-input"
                           placeholder="example@mail.ru">
                    <div class="form-error" id="email-error"></div>
                </div>
                
                <div class="form-group">
                    <label for="phone">Телефон *</label>
                    <input type="tel" id="phone" name="phone" 
                           value="<?= htmlspecialchars($formData['phone'] ?? '') ?>" 
                           required class="form-input"
                           placeholder="+7 XXX XXX XX XX">
                    <div class="form-help">Формат: +7 XXX XXX XX XX</div>
                    <div class="form-error" id="phone-error"></div>
                </div>
                
                <div class="form-group">
                    <label for="password">Пароль *</label>
                    <input type="password" id="password" name="password" 
                           required class="form-input"
                           placeholder="Не менее 6 символов">
                    <div class="form-error" id="password-error"></div>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Подтвердите пароль *</label>
                    <input type="password" id="confirm_password" name="confirm_password" 
                           required class="form-input"
                           placeholder="Повторите пароль">
                    <div class="form-error" id="confirm-error"></div>
                </div>
                
                <button type="submit" class="btn btn-primary" id="submit-btn">
                    Зарегистрироваться
                </button>
            </form>
            
            <div class="auth-links">
                <a href="/login">Уже есть аккаунт? Войти</a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('register-form');
    const phoneInput = document.getElementById('phone');
    
    // Элементы для ошибок
    const errors = {
        name: document.getElementById('name-error'),
        email: document.getElementById('email-error'),
        phone: document.getElementById('phone-error'),
        password: document.getElementById('password-error'),
        confirm: document.getElementById('confirm-error')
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
    });
    
    // Валидация
    function validateName() {
        const name = document.getElementById('name').value.trim();
        const isValid = name.length >= 2;
        if (!isValid && name.length > 0) {
            showError('name', 'Минимум 2 символа');
        } else hideError('name');
        return isValid;
    }
    
    function validateEmail() {
        const email = document.getElementById('email').value;
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const isValid = emailRegex.test(email);
        if (!isValid && email.length > 0) {
            showError('email', 'Некорректный email');
        } else hideError('email');
        return isValid;
    }
    
    function validatePhone() {
        const phone = phoneInput.value;
        const phoneRegex = /^\+7\s\d{3}\s\d{3}\s\d{2}\s\d{2}$/;
        const isValid = phoneRegex.test(phone);
        if (!isValid && phone.length > 0) {
            showError('phone', 'Формат: +7 XXX XXX XX XX');
        } else hideError('phone');
        return isValid;
    }
    
    function validatePassword() {
        const password = document.getElementById('password').value;
        const isValid = password.length >= 6;
        if (!isValid && password.length > 0) {
            showError('password', 'Минимум 6 символов');
        } else hideError('password');
        validateConfirm();
        return isValid;
    }
    
    function validateConfirm() {
        const password = document.getElementById('password').value;
        const confirm = document.getElementById('confirm_password').value;
        const isValid = password === confirm;
        if (!isValid && confirm.length > 0) {
            showError('confirm', 'Пароли не совпадают');
        } else hideError('confirm');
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
    
    // Валидация при отправке
    form.addEventListener('submit', function(e) {
        if (!validateName() || !validateEmail() || !validatePhone() || !validatePassword() || !validateConfirm()) {
            e.preventDefault();
        }
    });
    
    // Валидация при вводе
    document.getElementById('name').addEventListener('input', validateName);
    document.getElementById('email').addEventListener('input', validateEmail);
    document.getElementById('password').addEventListener('input', validatePassword);
    document.getElementById('confirm_password').addEventListener('input', validateConfirm);
    phoneInput.addEventListener('blur', validatePhone);
});
</script>

<style>
.auth-page {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 20px;
    background: #f8f9fa;
}

.auth-container {
    width: 100%;
    max-width: 400px;
}

.auth-card {
    background: white;
    padding: 2rem;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.auth-header {
    text-align: center;
    margin-bottom: 1.5rem;
}

.auth-header h1 {
    margin: 0 0 0.5rem 0;
    color: #333;
    font-size: 1.5rem;
}

.form-group {
    margin-bottom: 1rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 600;
    color: #333;
    font-size: 0.9rem;
}

.form-input {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 1rem;
    box-sizing: border-box;
}

.form-input:focus {
    outline: none;
    border-color: #007bff;
}

.form-help {
    font-size: 0.75rem;
    color: #666;
    margin-top: 0.25rem;
}

.form-error {
    display: none;
    font-size: 0.75rem;
    color: #dc3545;
    margin-top: 0.25rem;
}

.alert {
    padding: 0.75rem;
    border-radius: 4px;
    margin-bottom: 1rem;
    font-size: 0.9rem;
}

.alert-error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.btn {
    width: 100%;
    padding: 0.75rem;
    background: #007bff;
    color: white;
    border: none;
    border-radius: 4px;
    font-size: 1rem;
    cursor: pointer;
    margin-top: 0.5rem;
}

.btn:hover {
    background: #0056b3;
}

.auth-links {
    text-align: center;
    margin-top: 1.5rem;
    padding-top: 1rem;
    border-top: 1px solid #eee;
}

.auth-links a {
    color: #007bff;
    text-decoration: none;
}

.auth-links a:hover {
    text-decoration: underline;
}
</style>