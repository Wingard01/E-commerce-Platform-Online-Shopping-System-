<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $order app\models\Order */
/* @var $orderItems app\models\OrderItem[] */
?>

<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6">Order Details</h1>
    <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="<?= Url::to(['site/index']) ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="<?= Url::to(['cart/my-orders']) ?>">My Orders</a></li>
        <li class="breadcrumb-item active text-white">Order #<?= $order->id ?></li>
    </ol>
</div>

<div class="container py-5">
    <div class="row">
        <!-- Order Summary -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Order Items</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orderItems as $item): ?>
                                    <tr>
                                        <td>
                                            <strong><?= Html::encode($item->product->name) ?></strong><br>
                                            <small class="text-muted">Model: <?= Html::encode($item->product->model) ?></small>
                                        </td>
                                        <td>$<?= number_format($item->price, 2) ?></td>
                                        <td><?= $item->quantity ?></td>
                                        <td>$<?= number_format($item->total, 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Subtotal:</strong></td>
                                    <td><strong>$<?= number_format($order->total_amount - 3.00, 2) ?></strong></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Shipping:</strong></td>
                                    <td><strong>$3.00</strong></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td><strong>$<?= number_format($order->total_amount, 2) ?></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Information -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Order Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Order ID:</strong> #<?= $order->id ?></p>
                    <p><strong>Order Date:</strong> <?= Yii::$app->formatter->asDatetime($order->order_date) ?></p>
                    <p><strong>Status:</strong> 
                        <span class="badge 
                            <?= $order->status == 'completed' ? 'bg-success' : '' ?>
                            <?= $order->status == 'pending' ? 'bg-warning' : '' ?>
                            <?= $order->status == 'cancelled' ? 'bg-danger' : '' ?>
                            <?= $order->status == 'processing' ? 'bg-info' : '' ?>
                        ">
                            <?= ucfirst($order->status) ?>
                        </span>
                    </p>
                    <p><strong>Payment Method:</strong> <?= ucwords(str_replace('_', ' ', $order->payment_method)) ?></p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Billing Address</h5>
                </div>
                <div class="card-body">
                    <p>
                        <?= Html::encode($order->first_name) ?> <?= Html::encode($order->last_name) ?><br>
                        <?php if ($order->company_name): ?>
                            <?= Html::encode($order->company_name) ?><br>
                        <?php endif; ?>
                        <?= Html::encode($order->address) ?><br>
                        <?= Html::encode($order->city) ?>, <?= Html::encode($order->country) ?><br>
                        <?= Html::encode($order->postcode) ?><br>
                        Phone: <?= Html::encode($order->mobile) ?><br>
                        Email: <?= Html::encode($order->email) ?>
                    </p>
                </div>
            </div>

            <?php if ($order->notes): ?>
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Order Notes</h5>
                    </div>
                    <div class="card-body">
                        <p><?= nl2br(Html::encode($order->notes)) ?></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="mt-4">
        <a href="<?= Url::to(['cart/my-orders']) ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Orders
        </a>
        
        <?php if ($order->status == 'pending'): ?>
            <a href="<?= Url::to(['cart/cancel-order', 'id' => $order->id]) ?>" 
               class="btn btn-danger float-end"
               onclick="return confirm('Are you sure you want to cancel this order? This action cannot be undone.')">
                <i class="fas fa-times"></i> Cancel Order
            </a>
        <?php endif; ?>
    </div>
</div>