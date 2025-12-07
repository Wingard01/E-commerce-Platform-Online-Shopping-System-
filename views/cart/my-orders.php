<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ListView;
use yii\data\ActiveDataProvider;

/* @var $this yii\web\View */
/* @var $orders app\models\Order[] */
?>

<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6">My Orders</h1>
    <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="<?= Url::to(['site/index']) ?>">Home</a></li>
        <li class="breadcrumb-item active text-white">My Orders</li>
    </ol>
</div>

<div class="container py-5">
    <?php if (empty($orders)): ?>
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="fas fa-shopping-bag fa-4x text-muted"></i>
            </div>
            <h3 class="text-muted">No Orders Found</h3>
            <p class="text-muted">You haven't placed any orders yet.</p>
            <a href="<?= Url::to(['site/index']) ?>" class="btn btn-primary">Start Shopping</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Items</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Payment Method</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <?php
                        // Get order items count
                        $itemCount = \app\models\OrderItem::find()
                            ->where(['order_id' => $order->id])
                            ->sum('quantity');
                        ?>
                        <tr>
                            <td>#<?= $order->id ?></td>
                            <td><?= Yii::$app->formatter->asDate($order->order_date, 'php:M d, Y') ?></td>
                            <td><?= $itemCount ?> item(s)</td>
                            <td>$<?= number_format($order->total_amount, 2) ?></td>
                            <td>
                                <span class="badge 
                                    <?= $order->status == 'completed' ? 'bg-success' : '' ?>
                                    <?= $order->status == 'pending' ? 'bg-warning' : '' ?>
                                    <?= $order->status == 'cancelled' ? 'bg-danger' : '' ?>
                                    <?= $order->status == 'processing' ? 'bg-info' : '' ?>
                                ">
                                    <?= ucfirst($order->status) ?>
                                </span>
                            </td>
                            <td>
                                <?= ucwords(str_replace('_', ' ', $order->payment_method)) ?>
                            </td>
                            <td>
                                <a href="<?= Url::to(['cart/order-details', 'id' => $order->id]) ?>" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> View Details
                                </a>
                                <?php if ($order->status == 'pending'): ?>
                                    <a href="<?= Url::to(['cart/cancel-order', 'id' => $order->id]) ?>" 
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Are you sure you want to cancel this order?')">
                                        <i class="fas fa-times"></i> Cancel
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>