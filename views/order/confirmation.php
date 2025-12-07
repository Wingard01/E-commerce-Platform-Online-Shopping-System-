<div class="container py-5">
    <div class="text-center">
        <h1 class="text-success">Order Confirmed!</h1>
        <p class="lead">Thank you for your order. Your order has been placed successfully.</p>
        <p><strong>Order ID:</strong> #<?= $order->id ?></p>
        <p><strong>Total Amount:</strong> $<?= number_format($order->total_amount, 2) ?></p>
        <a href="<?= Yii::$app->homeUrl ?>" class="btn btn-primary">Continue Shopping</a>
    </div>
</div>