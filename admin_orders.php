<?php
// ЗАЩИТА ОТ ДУБЛИРОВАНИЯ
if (!isset($orders) || !is_array($orders)) {
    $orders = [];
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Управление заказами</h4>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Клиент</th>
                        <th>Телефон</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?= $order['id'] ?></td>
                        <td><?= htmlspecialchars($order['customer_name']) ?></td>
                        <td><?= htmlspecialchars($order['customer_phone']) ?></td>
                        <td><?= number_format($order['total_amount'], 2) ?> ₽</td>
                        <td>
                            <?php
                            $status_display = [
                                'pending' => ['text' => 'Новый', 'class' => 'primary'],
                                'confirmed' => ['text' => 'Подтвержден', 'class' => 'warning'],
                                'shipped' => ['text' => 'Отправлен', 'class' => 'info'],
                                'delivered' => ['text' => 'Доставлен', 'class' => 'success'],
                                'cancelled' => ['text' => 'Отменен', 'class' => 'danger']
                            ];
                            
                            $current_status = $order['status'] ?? 'pending';
                            $display_info = $status_display[$current_status] ?? ['text' => 'Неизвестно', 'class' => 'secondary'];
                            ?>
                            <span class="badge bg-<?= $display_info['class'] ?>">
                                <?= $display_info['text'] ?>
                            </span>
                        </td>
                        <td>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="action" value="update_order_status">
                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="width: auto; display: inline-block;">
                                    <?php $current_status = $order['status'] ?? 'pending'; ?>
                                    <option value="new" <?= $current_status === 'pending' ? 'selected' : '' ?>>Новый</option>
                                    <option value="pending" <?= $current_status === 'pending' ? 'selected' : '' ?>>Ожидание</option>
                                    <option value="processing" <?= $current_status === 'confirmed' ? 'selected' : '' ?>>Подтвержден</option>
                                    <option value="completed" <?= $current_status === 'delivered' ? 'selected' : '' ?>>Доставлен</option>
                                    <option value="cancelled" <?= $current_status === 'cancelled' ? 'selected' : '' ?>>Отменен</option>
                                </select>
                            </form>
                        </td>
                        <td><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-primary" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#orderDetailsModal"
                                        data-order='<?= json_encode($order) ?>'>
                                    <i class="fas fa-eye"></i>
                                </button>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="delete_order">
                                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                    <button type="submit" class="btn btn-outline-danger" 
                                            onclick="return confirm('Удалить заказ #<?= $order['id'] ?>?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <?php if (empty($orders)): ?>
            <div class="text-center py-4">
                <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                <p class="text-muted">Заказы не найдены</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Модальное окно -->
<div class="modal fade" id="orderDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Детали заказа #<span id="orderId"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Информация о клиенте</h6>
                        <p><strong>Имя:</strong> <span id="customerName"></span></p>
                        <p><strong>Телефон:</strong> <span id="customerPhone"></span></p>
                        <p><strong>Email:</strong> <span id="customerEmail"></span></p>
                    </div>
                    <div class="col-md-6">
                        <h6>Информация о заказе</h6>
                        <p><strong>Дата:</strong> <span id="orderDate"></span></p>
                        <p><strong>Статус:</strong> <span id="orderStatus" class="badge"></span></p>
                        <p><strong>Способ оплаты:</strong> <span id="paymentMethod"></span></p>
                        <p><strong>Адрес доставки:</strong> <span id="deliveryAddress"></span></p>
                    </div>
                </div>
                
                <h6>Состав заказа</h6>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Товар</th>
                                <th>Цена</th>
                                <th>Количество</th>
                                <th>Сумма</th>
                            </tr>
                        </thead>
                        <tbody id="orderItems"></tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Итого:</strong></td>
                                <td><strong id="orderTotal"></strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const orderModal = document.getElementById('orderDetailsModal');
    
    orderModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const order = JSON.parse(button.getAttribute('data-order'));
        
        // Заполняем данные
        document.getElementById('orderId').textContent = order.id;
        document.getElementById('customerName').textContent = order.customer_name || 'Не указано';
        document.getElementById('customerPhone').textContent = order.customer_phone || 'Не указан';
        document.getElementById('customerEmail').textContent = order.customer_email || 'Не указан';
        document.getElementById('orderDate').textContent = new Date(order.created_at).toLocaleString('ru-RU');
        document.getElementById('orderTotal').textContent = parseFloat(order.total_amount).toFixed(2) + ' ₽';
        document.getElementById('paymentMethod').textContent = order.payment_method === 'card' ? 'Карта' : 'Наличные';
        document.getElementById('deliveryAddress').textContent = order.delivery_address || 'Не указан';
        
        // Статус
        const statusMap = {
            'pending': ['Новый', 'primary'],
            'confirmed': ['Подтвержден', 'warning'],
            'shipped': ['Отправлен', 'info'],
            'delivered': ['Доставлен', 'success'],
            'cancelled': ['Отменен', 'danger']
        };
        
        const statusInfo = statusMap[order.status] || ['Неизвестно', 'secondary'];
        const statusBadge = document.getElementById('orderStatus');
        statusBadge.textContent = statusInfo[0];
        statusBadge.className = 'badge bg-' + statusInfo[1];
        
        // Товары
        const itemsContainer = document.getElementById('orderItems');
        itemsContainer.innerHTML = '';
        
        if (order.items && order.items.length > 0) {
            order.items.forEach(item => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${item.product_name || 'Товар'}</td>
                    <td>${parseFloat(item.price || 0).toFixed(2)} ₽</td>
                    <td>${item.quantity || 1}</td>
                    <td>${(parseFloat(item.price || 0) * parseInt(item.quantity || 1)).toFixed(2)} ₽</td>
                `;
                itemsContainer.appendChild(row);
            });
        } else {
            itemsContainer.innerHTML = '<tr><td colspan="4" class="text-center">Товары не найдены</td></tr>';
        }
    });
});
</script>