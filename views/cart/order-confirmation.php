<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $order app\models\Order */
/* @var $orderItems app\models\OrderItem[] */
?>

<div class="container py-5">
    <div class="text-center">
        <div class="mb-4">
            <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
        </div>
        <h1 class="text-success">Order Confirmed!</h1>
        <p class="lead">Thank you for your order. Your order has been placed successfully.</p>
        
        <div class="card mt-4">
            <div class="card-body">
                <h5 class="card-title">Order Details</h5>
                <p><strong>Order ID:</strong> #<?= $order->id ?></p>
                <p><strong>Order Date:</strong> <?= Yii::$app->formatter->asDatetime($order->order_date) ?></p>
                <p><strong>Total Amount:</strong> $<?= number_format($order->total_amount, 2) ?></p>
                <p><strong>Status:</strong> <span class="badge bg-warning"><?= ucfirst($order->status) ?></span></p>
            </div>
        </div>

        <div class="mt-4">
            <a href="<?= Url::to(['site/index']) ?>" class="btn btn-primary">
                <i class="fas fa-shopping-cart"></i> Continue Shopping
            </a>
            <a href="<?= Url::to(['cart/my-orders']) ?>" class="btn btn-outline-secondary">
                <i class="fas fa-shopping-bag"></i> View My Orders
            </a>
            <a href="<?= Url::to(['cart/order-details', 'id' => $order->id]) ?>" class="btn btn-outline-primary">
                <i class="fas fa-eye"></i> View Order Details
            </a>
        </div>
    </div>
</div>