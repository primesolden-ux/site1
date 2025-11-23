// Основной JavaScript файл
document.addEventListener('DOMContentLoaded', function() {
    initCart();
    initSearch();
    initProductActions();
});

// Работа с корзиной
function initCart() {
    updateCartCount();
    
    // Обработчики для кнопок добавления в корзину
    document.querySelectorAll('.btn-add-cart, .btn-add-offer').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const productId = this.dataset.productId;
            const offerId = this.dataset.offerId;
            const price = this.dataset.price;
            
            addToCart(productId, offerId, price);
        });
    });
}

function addToCart(productId, offerId = null, price = null) {
    const formData = new FormData();
    formData.append('product_id', productId);
    formData.append('quantity', 1);
    
    if (offerId) {
        formData.append('supplier_offer_id', offerId);
    }
    
    fetch('/cart/add', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateCartCount();
            showNotification('Товар добавлен в корзину', 'success');
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Ошибка при добавлении в корзину', 'error');
    });
}

function updateCartCount() {
    fetch('/cart')
        .then(response => response.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const cartItems = doc.querySelectorAll('.cart-item');
            
            const count = cartItems.length;
            const cartCount = document.querySelector('.cart-count');
            
            if (cartCount) {
                cartCount.textContent = count;
                cartCount.style.display = count > 0 ? 'inline' : 'none';
            }
        })
        .catch(error => console.error('Error updating cart count:', error));
}

// Поиск с автодополнением
function initSearch() {
    const searchInput = document.querySelector('.search-form input[name="q"]');
    
    if (searchInput) {
        let timeoutId;
        
        searchInput.addEventListener('input', function() {
            clearTimeout(timeoutId);
            
            if (this.value.length > 2) {
                timeoutId = setTimeout(() => {
                    searchAutocomplete(this.value);
                }, 300);
            }
        });
    }
}

function searchAutocomplete(query) {
    fetch(`/api/spare-parts/search?q=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(results => {
            showAutocomplete(results);
        })
        .catch(error => console.error('Search error:', error));
}

function showAutocomplete(results) {
    // Реализация выпадающего списка автодополнения
    console.log('Search results:', results);
}

// Действия с товарами
function initProductActions() {
    // Обработчики для фильтров запчастей
    document.querySelectorAll('.filter-original, .filter-analog, .sort-offers').forEach(element => {
        element.addEventListener('change', filterOffers);
    });
}

function filterOffers() {
    const showOriginal = document.querySelector('.filter-original').checked;
    const showAnalog = document.querySelector('.filter-analog').checked;
    const sortBy = document.querySelector('.sort-offers').value;
    
    const offers = document.querySelectorAll('.offer-card');
    
    offers.forEach(offer => {
        const isOriginal = offer.classList.contains('original');
        
        if ((isOriginal && !showOriginal) || (!isOriginal && !showAnalog)) {
            offer.style.display = 'none';
        } else {
            offer.style.display = 'grid';
        }
    });
    
    sortOffers(sortBy);
}

function sortOffers(sortBy) {
    const container = document.querySelector('.offers-list');
    const offers = Array.from(container.querySelectorAll('.offer-card'));
    
    offers.sort((a, b) => {
        const priceA = parseFloat(a.querySelector('.price').textContent.replace(/[^\d]/g, ''));
        const priceB = parseFloat(b.querySelector('.price').textContent.replace(/[^\d]/g, ''));
        const deliveryA = parseInt(a.querySelector('.delivery-days').textContent);
        const deliveryB = parseInt(b.querySelector('.delivery-days').textContent);
        
        switch (sortBy) {
            case 'price_asc':
                return priceA - priceB;
            case 'price_desc':
                return priceB - priceA;
            case 'delivery_asc':
                return deliveryA - deliveryB;
            default:
                return 0;
        }
    });
    
    // Переставляем элементы в DOM
    offers.forEach(offer => container.appendChild(offer));
}

// Уведомления
function showNotification(message, type = 'info') {
    // Удаляем предыдущие уведомления
    document.querySelectorAll('.notification').forEach(notification => {
        notification.remove();
    });
    
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background: ${type === 'success' ? '#27ae60' : type === 'error' ? '#e74c3c' : '#3498db'};
        color: white;
        border-radius: 5px;
        z-index: 10000;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        font-family: Arial, sans-serif;
        font-size: 14px;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Обновление количества в корзине
function updateQuantity(input) {
    const form = input.closest('form');
    form.submit();
}
function updateCartCounter() {
    fetch('/cart')
        .then(response => response.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const cartItems = doc.querySelectorAll('.cart-item');
            
            const count = cartItems.length;
            const cartCountElements = document.querySelectorAll('.cart-count');
            
            cartCountElements.forEach(element => {
                element.textContent = count;
            });
            
            // Сохраняем в sessionStorage для быстрого доступа
            sessionStorage.setItem('cartCount', count);
        })
        .catch(error => console.error('Error updating cart count:', error));
}

// Обновляем счетчик при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    // Восстанавливаем из sessionStorage
    const savedCount = sessionStorage.getItem('cartCount');
    if (savedCount) {
        document.querySelectorAll('.cart-count').forEach(el => {
            el.textContent = savedCount;
        });
    }
    
    // Обновляем актуальными данными
    updateCartCounter();
});