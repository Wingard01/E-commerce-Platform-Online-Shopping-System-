<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $customer app\models\User */
/* @var $ordersDataProvider yii\data\ActiveDataProvider */
/* @var $totalOrders integer */
/* @var $totalSpent float */

$this->title = $customer->getFullName() ?: $customer->username;
$this->params['breadcrumbs'][] = ['label' => 'Customers', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="customer-view">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><?= Html::encode($this->title) ?></h1>
        <div>
            <?= Html::a('<i class="fas fa-arrow-left"></i> Back', ['index'], ['class' => 'btn btn-secondary']) ?>
            <?= Html::a('<i class="fas fa-edit"></i> Edit', ['update', 'id' => $customer->id], ['class' => 'btn btn-warning']) ?>
            <?= Html::a($customer->status ? '<i class="fas fa-toggle-on"></i> Deactivate' : '<i class="fas fa-toggle-off"></i> Activate', 
                ['toggle-status', 'id' => $customer->id], 
                [
                    'class' => 'btn ' . ($customer->status ? 'btn-outline-danger' : 'btn-outline-success'),
                    'data' => [
                        'confirm' => 'Are you sure you want to ' . ($customer->status ? 'deactivate' : 'activate') . ' this customer?',
                        'method' => 'post',
                    ],
                ]
            ) ?>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <!-- Customer Information -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-user"></i> Customer Information</h5>
                </div>
                <div class="card-body">
                    <?= DetailView::widget([
                        'model' => $customer,
                        'attributes' => [
                            'id',
                            'username',
                            'email:email',
                            [
                                'attribute' => 'fullName',
                                'label' => 'Full Name',
                                'value' => function($model) {
                                    return $model->getFullName() ?: 'Not set';
                                },
                            ],
                            [
                                'attribute' => 'status',
                                'format' => 'raw',
                                'value' => function($model) {
                                    return $model->status 
                                        ? Html::tag('span', 'Active', ['class' => 'badge bg-success'])
                                        : Html::tag('span', 'Inactive', ['class' => 'badge bg-danger']);
                                },
                            ],
                            [
                                'attribute' => 'created_at',
                                'format' => 'datetime',
                            ],
                            [
                                'attribute' => 'last_login',
                                'format' => 'datetime',
                            ],
                        ],
                    ]) ?>
                </div>
            </div>

            <!-- Customer Statistics -->
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Customer Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="text-center">
                        <div class="mb-3">
                            <h3 class="text-primary"><?= $totalOrders ?></h3>
                            <p class="text-muted">Total Orders</p>
                        </div>
                        <div class="mb-3">
                            <h3 class="text-success">$<?= number_format($totalSpent, 2) ?></h3>
                            <p class="text-muted">Total Spent</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <!-- Customer Orders -->
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-shopping-cart"></i> Order History</h5>
                </div>
                <div class="card-body">
                    <?= GridView::widget([
                        'dataProvider' => $ordersDataProvider,
                        'tableOptions' => ['class' => 'table table-striped'],
                        'columns' => [
                            [
                                'attribute' => 'id',
                                'header' => 'Order ID',
                                'format' => 'raw',
                                'value' => function($model) {
                                    return Html::a('#' . $model->id, 
                                        ['/administrator/order/view', 'id' => $model->id], 
                                        ['class' => 'text-primary']
                                    );
                                },
                            ],
                            [
                                'attribute' => 'order_date',
                                'format' => 'datetime',
                            ],
                            [
                                'attribute' => 'total_amount',
                                'format' => 'currency',
                                'contentOptions' => ['class' => 'text-end'],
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
                        ],
                    ]); ?>
                </div>
            </div>
        </div>
    </div>
</div>