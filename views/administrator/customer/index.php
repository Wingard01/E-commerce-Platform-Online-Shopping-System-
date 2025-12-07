<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'All Customers';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="customer-index">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><?= Html::encode($this->title) ?></h1>
        <?= Html::a('<i class="fas fa-user-plus"></i> Add Customer', ['create'], ['class' => 'btn btn-success']) ?>
    </div>

    <?php Pjax::begin(); ?>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'tableOptions' => ['class' => 'table table-striped table-bordered'],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'attribute' => 'id',
                'header' => 'ID',
            ],
            [
                'attribute' => 'username',
                'format' => 'raw',
                'value' => function($model) {
                    return Html::a(Html::encode($model->username), ['view', 'id' => $model->id], [
                        'class' => 'text-primary'
                    ]);
                },
            ],
            'email:email',
            [
                'attribute' => 'fullName',
                'label' => 'Name',
                'value' => function($model) {
                    return Html::encode($model->getFullName());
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
            [
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view} {update} {toggle-status} {delete}',
                'buttons' => [
                    'view' => function ($url, $model, $key) {
                        return Html::a('<i class="fas fa-eye"></i>', $url, [
                            'class' => 'btn btn-sm btn-outline-primary',
                            'title' => 'View Details',
                        ]);
                    },
                    'update' => function ($url, $model, $key) {
                        return Html::a('<i class="fas fa-edit"></i>', $url, [
                            'class' => 'btn btn-sm btn-outline-warning',
                            'title' => 'Edit Customer',
                        ]);
                    },
                    'toggle-status' => function ($url, $model, $key) {
                        $icon = $model->status ? 'fa-toggle-on' : 'fa-toggle-off';
                        $color = $model->status ? 'success' : 'secondary';
                        return Html::a('<i class="fas ' . $icon . '"></i>', 
                            ['toggle-status', 'id' => $model->id], 
                            [
                                'class' => 'btn btn-sm btn-outline-' . $color,
                                'title' => $model->status ? 'Deactivate' : 'Activate',
                                'data' => [
                                    'confirm' => 'Are you sure you want to ' . ($model->status ? 'deactivate' : 'activate') . ' this customer?',
                                    'method' => 'post',
                                ],
                            ]
                        );
                    },
                    'delete' => function ($url, $model, $key) {
                        return Html::a('<i class="fas fa-trash"></i>', $url, [
                            'class' => 'btn btn-sm btn-outline-danger',
                            'title' => 'Delete',
                            'data' => [
                                'confirm' => 'Are you sure you want to delete this customer?',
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