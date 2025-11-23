<?php
$page_title = "Управление заказами";
?>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Клиент</th>
                        <th>Телефон</th>
                        <th>Email</th>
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
                        <td><?= htmlspecialchars($order['user_name']) ?></td>
                        <td><?= htmlspecialchars($order['customer_phone']) ?></td>
                        <td><?= htmlspecialchars($order['customer_email']) ?></td>
                        <td><?= number_format($order['total_amount'], 2) ?> ₽</td>
                        <td>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="width: auto; display: inline-block;">
                                    <option value="new" <?= $order['status'] === 'new' ? 'selected' : '' ?>>Новый</option>
                                    <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>В обработке</option>
                                    <option value="completed" <?= $order['status'] === 'completed' ? 'selected' : '' ?>>Завершен</option>
                                    <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Отменен</option>
                                </select>
                            </form>
                        </td>
                        <td><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-primary" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#orderDetailsModal"
                                    data-order='<?= json_encode($order) ?>'>
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Модальное окно деталей заказа -->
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
                        <tbody id="orderItems">
                        </tbody>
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
        
        document.getElementById('orderId').textContent = order.id;
        document.getElementById('customerName').textContent = order.customer_name;
        document.getElementById('customerPhone').textContent = order.customer_phone;
        document.getElementById('customerEmail').textContent = order.customer_email;
        document.getElementById('orderDate').textContent = new Date(order.created_at).toLocaleString('ru-RU');
        document.getElementById('orderTotal').textContent = order.total_amount + ' ₽';
        document.getElementById('paymentMethod').textContent = order.payment_method === 'card' ? 'Карта' : 'Наличные';
        
        const statusBadge = document.getElementById('orderStatus');
        statusBadge.textContent = order.status;
        statusBadge.className = 'badge bg-' + (
            order.status === 'new' ? 'primary' :
            order.status === 'processing' ? 'warning' :
            order.status === 'completed' ? 'success' : 'danger'
        );
        
        const itemsContainer = document.getElementById('orderItems');
        itemsContainer.innerHTML = '';
        
        order.items.forEach(item => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${item.product_name}</td>
                <td>${item.price} ₽</td>
                <td>${item.quantity}</td>
                <td>${(item.price * item.quantity).toFixed(2)} ₽</td>
            `;
            itemsContainer.appendChild(row);
        });
    });
});
</script>