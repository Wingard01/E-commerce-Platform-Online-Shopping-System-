<?php
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $order app\models\Order */
/* @var $orderItems app\models\OrderItem[] */
/* @var $token string */
?>

<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6">Order #<?= $order->id ?> Tracking</h1>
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

            <!-- Order Summary -->
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-receipt"></i> Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Order ID:</strong> #<?= $order->id ?></p>
                            <p><strong>Order Date:</strong> <?= Yii::$app->formatter->asDatetime($order->order_date) ?></p>
                            <p><strong>Total Amount:</strong> $<?= number_format($order->total_amount, 2) ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Payment Method:</strong> <?= ucwords(str_replace('_', ' ', $order->payment_method)) ?></p>
                            <p><strong>Shipping Method:</strong> <?= ucfirst($order->shipping) ?></p>
                            <p><strong>Current Status:</strong> 
                                <span class="badge bg-<?= $this->context->getStatusColor($order->status) ?>">
                                    <?= ucfirst($order->status) ?>
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Tracking Information -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Tracking Information</h5>
                </div>
                <div class="card-body">
                    <p><strong>Order ID:</strong> #<?= $order->id ?></p>
                    <p><strong>Order Date:</strong> <?= Yii::$app->formatter->asDatetime($order->order_date) ?></p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-<?= $this->context->getStatusColor($order->status) ?>">
                            <?= ucfirst($order->status) ?>
                        </span>
                    </p>
                </div>
            </div>

            <!-- Actions -->
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-cog"></i> Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <?= Html::a('<i class="fas fa-print"></i> Print Summary', 
                            'javascript:void(0)', 
                            [
                                'class' => 'btn btn-outline-primary',
                                'onclick' => 'window.print()'
                            ]
                        ) ?>
                        <?= Html::a('<i class="fas fa-arrow-left"></i> Back to Tracking', 
                            ['index'], 
                            ['class' => 'btn btn-outline-primary']
                        ) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>