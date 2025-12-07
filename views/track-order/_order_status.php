<?php
/* @var $this yii\web\View */
/* @var $order app\models\Order */
?>

<div class="order-timeline">
    <?php
    $steps = [
        'pending' => ['icon' => 'fas fa-clock', 'label' => 'Order Placed', 'description' => 'Your order has been received'],
        'processing' => ['icon' => 'fas fa-cog', 'label' => 'Processing', 'description' => 'We are preparing your order'],
        'shipped' => ['icon' => 'fas fa-shipping-fast', 'label' => 'Shipped', 'description' => 'Your order is on the way'],
        'delivered' => ['icon' => 'fas fa-box-open', 'label' => 'Delivered', 'description' => 'Order delivered to you'], // Updated this
        'completed' => ['icon' => 'fas fa-check-circle', 'label' => 'Completed', 'description' => 'Order fulfilled and closed'],
    ];
    
    $currentStep = array_search($order->status, array_keys($steps));
    if ($currentStep === false) $currentStep = -1;
    ?>

    <div class="steps">
        <?php $i = 0; ?>
        <?php foreach ($steps as $status => $step): ?>
            <div class="step <?= $i <= $currentStep ? 'completed' : '' ?> <?= $i == $currentStep ? 'current' : '' ?>">
                <div class="step-icon">
                    <i class="<?= $step['icon'] ?>"></i>
                </div>
                <div class="step-label">
                    <strong><?= $step['label'] ?></strong>
                    <small><?= $step['description'] ?></small>
                </div>
                <?php if ($i < count($steps) - 1): ?>
                    <div class="step-connector"></div>
                <?php endif; ?>
            </div>
            <?php $i++; ?>
        <?php endforeach; ?>
    </div>

    <?php if ($order->status === 'cancelled'): ?>
        <div class="alert alert-danger mt-3">
            <i class="fas fa-times-circle"></i> 
            <strong>Order Cancelled:</strong> This order has been cancelled.
        </div>
    <?php endif; ?>
</div>

<style>
.steps {
    display: flex;
    justify-content: space-between;
    position: relative;
}
.step {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex: 1;
    position: relative;
}
.step-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 10px;
    background: #e9ecef;
    color: #6c757d;
    z-index: 2;
}
.step.completed .step-icon {
    background: #28a745;
    color: white;
}
.step.current .step-icon {
    background: #007bff;
    color: white;
    animation: pulse 2s infinite;
}
.step-label {
    text-align: center;
}
.step-connector {
    position: absolute;
    top: 25px;
    left: 75%;
    width: 50%;
    height: 2px;
    background: #e9ecef;
    z-index: 1;
}
.step.completed .step-connector {
    background: #28a745;
}
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}
</style>