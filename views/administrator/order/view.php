<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $order app\models\Order */
/* @var $orderItems app\models\OrderItem[] */

$this->title = 'Order #' . $order->id;
$this->params['breadcrumbs'][] = ['label' => 'Orders', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="order-view">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><?= Html::encode($this->title) ?></h1>
        <div>
            <?= Html::a('<i class="mdi mdi-arrow-left"></i> Back', ['index'], ['class' => 'btn btn-secondary']) ?>
            <?= Html::a('<i class="mdi mdi-pencil"></i> Update Status', ['update-status', 'id' => $order->id], ['class' => 'btn btn-warning']) ?>
            <?= Html::a('<i class="mdi mdi-delete"></i> Delete', ['delete', 'id' => $order->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Are you sure you want to delete this order?',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="mdi mdi-cart-outline"></i> Order Items</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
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
                            <tfoot class="table-light">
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
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="mdi mdi-information-outline"></i> Order Information</h5>
                </div>
                <div class="card-body">
                    <?= DetailView::widget([
                        'model' => $order,
                        'attributes' => [
                            'id',
                            [
                                'attribute' => 'order_date',
                                'format' => 'datetime',
                            ],
                            [
                                'attribute' => 'status',
                                'format' => 'raw',
                                'value' => function($model) {
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'processing' => 'info',
                                        'shipped' => 'primary',
                                        'completed' => 'success',
                                        'cancelled' => 'danger',
                                    ];
                                    $color = $statusColors[$model->status] ?? 'secondary';
                                    return Html::tag('span', ucfirst($model->status), [
                                        'class' => "badge bg-{$color}"
                                    ]);
                                },
                            ],
                            [
                                'attribute' => 'payment_method',
                                'value' => function($model) {
                                    return ucwords(str_replace('_', ' ', $model->payment_method));
                                },
                            ],
                            [
                                'attribute' => 'total_amount',
                                'format' => 'currency',
                            ],
                        ],
                    ]) ?>
                </div>
            </div>

            <!-- Customer Information -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="mdi mdi-account-outline"></i> Customer Information</h5>
                </div>
                <div class="card-body">
                    <?= DetailView::widget([
                        'model' => $order,
                        'attributes' => [
                            [
                                'label' => 'Name',
                                'value' => $order->first_name . ' ' . $order->last_name,
                            ],
                            'email',
                            'mobile',
                            'company_name',
                        ],
                    ]) ?>
                </div>
            </div>

            <!-- Shipping Address -->
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="mdi mdi-truck-delivery-outline"></i> Shipping Address</h5>
                </div>
                <div class="card-body">
                    <address>
                        <?= Html::encode($order->first_name) ?> <?= Html::encode($order->last_name) ?><br>
                        <?php if ($order->company_name): ?>
                            <?= Html::encode($order->company_name) ?><br>
                        <?php endif; ?>
                        <?= Html::encode($order->address) ?><br>
                        <?= Html::encode($order->city) ?>, <?= Html::encode($order->country) ?><br>
                        <?= Html::encode($order->postcode) ?><br>
                        <i class="mdi mdi-phone"></i> <?= Html::encode($order->mobile) ?>
                    </address>
                </div>
            </div>
        </div>
    </div>

    <?php if ($order->notes): ?>
        <div class="card mt-4">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="mdi mdi-note-text-outline"></i> Order Notes</h5>
            </div>
            <div class="card-body">
                <p><?= nl2br(Html::encode($order->notes)) ?></p>
            </div>
        </div>
    <?php endif; ?>
</div>