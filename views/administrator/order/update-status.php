<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $order app\models\Order */
?>

<div class="order-update-status">
    <div class="card">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0"><i class="fas fa-edit"></i> Update Order Status - Order #<?= $order->id ?></h5>
        </div>
        <div class="card-body">
            <!-- Display current status -->
            <div class="alert alert-info">
                <strong>Current Status:</strong> 
                <span class="badge bg-<?= $this->context->getStatusColor($order->status) ?>"><?= ucfirst($order->status) ?></span>
            </div>
            
            <?php $form = ActiveForm::begin([
                'id' => 'status-form',
            ]); ?>
            
            <div class="mb-3">
                <label class="form-label"><strong>Select New Status:</strong></label>
                <?= $form->field($order, 'status')->dropDownList([
                    'pending' => '🟡 Pending',
                    'processing' => '🔵 Processing', 
                    'shipped' => '🚚 Shipped',
                    'delivered' => '📦 Delivered',
                    'completed' => '✅ Completed',
                    'cancelled' => '❌ Cancelled',
                ], [
                    'class' => 'form-select form-select-lg',
                    'prompt' => '-- Select New Status --'
                ])->label(false) ?>
            </div>

            <div class="mt-4">
                <?= Html::submitButton('<i class="fas fa-save"></i> Update Status', [
                    'class' => 'btn btn-warning btn-lg',
                    'onclick' => 'return confirm("Are you sure you want to update the status?")'
                ]) ?>
                <?= Html::a('<i class="fas fa-times"></i> Cancel', ['view', 'id' => $order->id], [
                    'class' => 'btn btn-secondary btn-lg'
                ]) ?>
            </div>

            <?php ActiveForm::end(); ?>
            
            <!-- Status Guide -->
            <div class="mt-4 p-3 bg-light rounded">
                <h6><i class="fas fa-info-circle"></i> Status Guide:</h6>
                <ul class="mb-0 small">
                    <li><strong>Pending:</strong> Order received, awaiting processing</li>
                    <li><strong>Processing:</strong> Order is being prepared for shipment</li>
                    <li><strong>Shipped:</strong> Order has been dispatched</li>
                    <li><strong>Delivered:</strong> Order delivered to customer</li>
                    <li><strong>Completed:</strong> Order fulfilled and closed</li>
                    <li><strong>Cancelled:</strong> Order has been cancelled</li>
                </ul>
            </div>
        </div>
    </div>
</div>