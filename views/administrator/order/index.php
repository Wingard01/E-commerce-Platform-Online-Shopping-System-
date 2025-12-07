<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $title string */

$this->title = $title ?? 'All Orders';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="order-index">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><?= Html::encode($this->title) ?></h1>
        <div>
            <?= Html::a('<i class="mdi mdi-refresh"></i> Refresh', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
            <?= Html::a('<i class="mdi mdi-download"></i> Export', ['export'], ['class' => 'btn btn-outline-primary']) ?>
        </div>
    </div>

    <?php Pjax::begin(); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'tableOptions' => ['class' => 'table table-striped table-bordered'],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'id',
                'header' => 'Order ID',
                'format' => 'raw',
                'value' => function($model) {
                    return Html::a('#' . $model->id, ['view', 'id' => $model->id], [
                        'class' => 'text-primary fw-bold'
                    ]);
                },
            ],
            [
                'attribute' => 'customer',
                'value' => function($model) {
                    return $model->first_name . ' ' . $model->last_name;
                },
            ],
            'email',
            [
                'attribute' => 'total_amount',
                'format' => 'currency',
                'contentOptions' => ['class' => 'text-end fw-bold'],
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
                'attribute' => 'order_date',
                'format' => 'datetime',
            ],
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view} {update} {delete}',
                'buttons' => [
                    'view' => function ($url, $model, $key) {
                        return Html::a('<i class="mdi mdi-eye"></i>', $url, [
                            'class' => 'btn btn-sm btn-outline-primary',
                            'title' => 'View Details',
                        ]);
                    },
                    'update' => function ($url, $model, $key) {
                        return Html::a('<i class="mdi mdi-pencil"></i>', ['update-status', 'id' => $model->id], [
                            'class' => 'btn btn-sm btn-outline-warning',
                            'title' => 'Update Status',
                        ]);
                    },
                    'delete' => function ($url, $model, $key) {
                        return Html::a('<i class="mdi mdi-delete"></i>', $url, [
                            'class' => 'btn btn-sm btn-outline-danger',
                            'title' => 'Delete',
                            'data' => [
                                'confirm' => 'Are you sure you want to delete this order?',
                                'method' => 'post',
                            ],
                        ]);
                    },
                ],
            ],
        ],
    ]); ?>
    <?php Pjax::end(); ?>
</div>