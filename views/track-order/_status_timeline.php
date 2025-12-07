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
        'delivered' => ['icon' => 'fas fa-box-open', 'label' => 'Delivered', 'description' => 'Order delivered to you'],
        'completed' => ['icon' => 'fas fa-check-circle', 'label' => 'Completed', 'description' => 'Order fulfilled and closed'],
    ];
    
    // Define the order of status progression
    $statusOrder = ['pending', 'processing', 'shipped', 'delivered', 'completed'];
    
    // Find the current step index
    $currentStepIndex = array_search($order->status, $statusOrder);
    if ($currentStepIndex === false) {
        // If status is not in progression (e.g., cancelled), show all steps as not completed
        $currentStepIndex = -1;
    }
    ?>

    <div class="steps">
        <?php $i = 0; ?>
        <?php foreach ($statusOrder as $status): ?>
            <?php if (isset($steps[$status])): ?>
                <?php $step = $steps[$status]; ?>
                <div class="step <?= $i <= $currentStepIndex ? 'completed' : '' ?> <?= $i == $currentStepIndex ? 'current' : '' ?>">
                    <div class="step-icon">
                        <i class="<?= $step['icon'] ?>"></i>
                    </div>
                    <div class="step-label">
                        <strong><?= $step['label'] ?></strong>
                        <small><?= $step['description'] ?></small>
                    </div>
                    <?php if ($i < count($statusOrder) - 1): ?>
                        <div class="step-connector"></div>
                    <?php endif; ?>
                </div>
                <?php $i++; ?>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>

    <?php if ($order->status === 'cancelled'): ?>
        <div class="alert alert-danger mt-3">
            <i class="fas fa-times-circle"></i> 
            <strong>Order Cancelled:</strong> This order has been cancelled. Please contact support if you have any questions.
        </div>
    <?php endif; ?>
</div>

<style>
.steps {
    display: flex;
    justify-content: space-between;
    position: relative;
    margin: 20px 0;
}
.step {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex: 1;
    position: relative;
    text-align: center;
}
.step-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 10px;
    background: #e9ecef;
    color: #6c757d;
    border: 3px solid #fff;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    z-index: 2;
    font-size: 1.2rem;
}
.step.completed .step-icon {
    background: #28a745;
    color: white;
    border-color: #28a745;
}
.step.current .step-icon {
    background: #007bff;
    color: white;
    border-color: #007bff;
    animation: pulse 2s infinite;
}
.step-label {
    text-align: center;
    max-width: 120px;
}
.step-label strong {
    display: block;
    font-size: 0.9rem;
    margin-bottom: 4px;
}
.step-label small {
    font-size: 0.8rem;
    color: #6c757d;
    line-height: 1.2;
}
.step-connector {
    position: absolute;
    top: 30px;
    left: 60px;
    right: -60px;
    height: 3px;
    background: #e9ecef;
    z-index: 1;
}
.step.completed .step-connector {
    background: #28a745;
}
.step:last-child .step-connector {
    display: none;
}
@keyframes pulse {
    0% { 
        transform: scale(1); 
        box-shadow: 0 0 0 0 rgba(0, 123, 255, 0.7);
    }
    50% { 
        transform: scale(1.05); 
        box-shadow: 0 0 0 10px rgba(0, 123, 255, 0);
    }
    100% { 
        transform: scale(1); 
        box-shadow: 0 0 0 0 rgba(0, 123, 255, 0);
    }
}

/* Responsive design */
@media (max-width: 768px) {
    .steps {
        flex-direction: column;
        align-items: flex-start;
    }
    .step {
        flex-direction: row;
        width: 100%;
        margin-bottom: 15px;
        text-align: left;
    }
    .step-icon {
        margin-right: 15px;
        margin-bottom: 0;
        flex-shrink: 0;
    }
    .step-label {
        text-align: left;
        max-width: none;
    }
    .step-connector {
        display: none;
    }
}
</style>