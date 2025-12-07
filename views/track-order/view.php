<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $order app\models\Order */
/* @var $orderItems app\models\OrderItem[] */
?>

<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6">Order #<?= $order->id ?> Details</h1>
    <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="<?= Url::to(['site/index']) ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="<?= Url::to(['track-order/index']) ?>">Track Order</a></li>
        <li class="breadcrumb-item active text-white">Order #<?= $order->id ?></li>
    </ol>
</div>

<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            <!-- Order Status Timeline -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-truck-loading"></i> Order Status</h5>
                </div>
                <div class="card-body">
                    <?= $this->render('_status_timeline', ['order' => $order]) ?>
                </div>
            </div>

            <!-- Order Items -->
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-shopping-cart"></i> Order Items</h5>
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

        <div class="col-md-4">
            <!-- Order Information -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Order Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Order ID:</strong> #<?= $order->id ?></p>
                    <p><strong>Order Date:</strong> <?= Yii::$app->formatter->asDatetime($order->order_date) ?></p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-<?= $this->context->getStatusColor($order->status) ?>">
                            <?= ucfirst($order->status) ?>
                        </span>
                    </p>
                    <p><strong>Payment Method:</strong> <?= ucwords(str_replace('_', ' ', $order->payment_method)) ?></p>
                </div>
            </div>

            <!-- Shipping Address -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-dark">
                    <h5 class="mb-0"><i class="fas fa-shipping-fast"></i> Shipping Address</h5>
                </div>
                <div class="card-body">
                    <address class="mb-0">
                        <?= Html::encode($order->first_name) ?> <?= Html::encode($order->last_name) ?><br>
                        <?php if ($order->company_name): ?>
                            <?= Html::encode($order->company_name) ?><br>
                        <?php endif; ?>
                        <?= Html::encode($order->address) ?><br>
                        <?= Html::encode($order->city) ?>, <?= Html::encode($order->country) ?><br>
                        <?= Html::encode($order->postcode) ?><br>
                        <i class="fas fa-phone"></i> <?= Html::encode($order->mobile) ?>
                    </address>
                </div>
            </div>

            <!-- Actions -->
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-cog"></i> Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <?= Html::a('<i class="fas fa-print"></i> Print Invoice', 
                            'javascript:void(0)', 
                            [
                                'class' => 'btn btn-outline-primary',
                                'onclick' => 'window.print()'
                            ]
                        ) ?>
                        <?= Html::a('<i class="fas fa-share-alt"></i> Share Tracking', 
                            ['public', 'id' => $order->id, 'token' => $this->context->generateTrackingToken($order)], 
                            ['class' => 'btn btn-outline-info']
                        ) ?>
                        <?= Html::a('<i class="fas fa-arrow-left"></i> Back to Tracking', 
                            ['index'], 
                            ['class' => 'btn btn-outline-secondary']
                        ) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>