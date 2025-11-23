<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Всего заказов</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $stats['total_orders'] ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Товаров</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $stats['total_products'] ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-box fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Пользователей</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $stats['total_users'] ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Выручка</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($stats['revenue'], 2) ?> ₽</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-ruble-sign fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="card-title mb-0">Последние заказы</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Клиент</th>
                                <th>Сумма</th>
                                <th>Статус</th>
                                <th>Дата</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_orders as $order): ?>
                            <tr>
                                <td>#<?= $order['id'] ?></td>
                                <td><?= htmlspecialchars($order['user_name'] ?? $order['customer_name'] ?? 'Неизвестно') ?></td>
                                <td><?= number_format($order['total_amount'], 2) ?> ₽</td>
                                <td>
                                    <?php
                                    // Преобразуем статусы из базы в понятные названия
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
                                <td><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>