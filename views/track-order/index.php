<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $order app\models\Order */
/* @var $error string */
/* @var $orderId string */
/* @var $email string */
?>

<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6">Track Your Order</h1>
    <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="<?= Url::to(['site/index']) ?>">Home</a></li>
        <li class="breadcrumb-item active text-white">Track Order</li>
    </ol>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-search-location"></i> Track Your Order Status</h4>
                </div>
                <div class="card-body">
                    <?php if (Yii::$app->user->isGuest): ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> 
                            Enter your Order ID and Email address to track your order status.
                        </div>
                    <?php else: ?>
                        <div class="alert alert-success">
                            <i class="fas fa-user-check"></i> 
                            You are logged in as <strong><?= Yii::$app->user->identity->email ?></strong>. 
                            You can also <?= Html::a('view your order history', ['cart/my-orders'], ['class' => 'alert-link']) ?>.
                        </div>
                    <?php endif; ?>

                    <!-- Simple HTML form with GET method -->
                    <form method="get" action="<?= Url::to(['track-order/index']) ?>" id="track-order-form">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="order_id" class="form-label">Order ID *</label>
                                    <input type="text" 
                                           name="order_id" 
                                           id="order_id" 
                                           class="form-control form-control-lg" 
                                           placeholder="e.g., 12345" 
                                           value="<?= Html::encode($orderId) ?>"
                                           required>
                                    <div class="form-text">You can find your Order ID in your order confirmation email.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" 
                                           name="email" 
                                           id="email" 
                                           class="form-control form-control-lg" 
                                           placeholder="your@email.com" 
                                           value="<?= Yii::$app->user->isGuest ? Html::encode($email) : Yii::$app->user->identity->email ?>"
                                           required>
                                    <div class="form-text">The email address used when placing the order.</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-search"></i> Track Order
                            </button>
                        </div>
                    </form>

                    <?php if ($error): ?>
                        <div class="alert alert-danger mt-4">
                            <i class="fas fa-exclamation-triangle"></i> <?= $error ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($order): ?>
                        <hr class="my-4">
                        <?= $this->render('_order_status', ['order' => $order]) ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quick View for Logged-in Users -->
            <?php if (!Yii::$app->user->isGuest): ?>
                <?php
                // Get recent orders for the logged-in user
                $recentOrders = \app\models\Order::find()
                    ->where(['email' => Yii::$app->user->identity->email])
                    ->orderBy(['order_date' => SORT_DESC])
                    ->limit(5)
                    ->all();
                ?>
                
                <?php if (!empty($recentOrders)): ?>
                    <div class="card mt-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-history"></i> Your Recent Orders</h5>
                        </div>
                        <div class="card-body">
                            <p class="text-muted">Quick access to your recent orders:</p>
                            <div class="list-group">
                                <?php foreach ($recentOrders as $recentOrder): ?>
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <strong>Order #<?= $recentOrder->id ?></strong>
                                            <br>
                                            <small class="text-muted">
                                                <?= Yii::$app->formatter->asDate($recentOrder->order_date) ?> | 
                                                $<?= number_format($recentOrder->total_amount, 2) ?>
                                            </small>
                                        </div>
                                        <div>
                                            <span class="badge bg-<?= Yii::$app->controller->getStatusColor($recentOrder->status) ?> me-2">
                                                <?= ucfirst($recentOrder->status) ?>
                                            </span>
                                            <?= Html::a(
                                                '<i class="fas fa-eye"></i> View', 
                                                ['view', 'id' => $recentOrder->id], 
                                                ['class' => 'btn btn-sm btn-outline-primary']
                                            ) ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="mt-3 text-center">
                                <?= Html::a(
                                    '<i class="fas fa-list"></i> View All Orders', 
                                    ['cart/my-orders'], 
                                    ['class' => 'btn btn-outline-primary']
                                ) ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <!-- Help Section -->
            <div class="card mt-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-question-circle"></i> Need Help?</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="fas fa-envelope text-primary"></i> Can't find your Order ID?</h6>
                            <p class="small">Check your email inbox for the order confirmation message sent after your purchase.</p>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="fas fa-phone text-success"></i> Need assistance?</h6>
                            <p class="small">Contact our customer support team for help with your order.</p>
                            <?= Html::a('Contact Support', ['site/contact'], ['class' => 'btn btn-outline-primary btn-sm']) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Add some client-side validation
document.getElementById('track-order-form').addEventListener('submit', function(e) {
    const orderId = document.getElementById('order_id').value.trim();
    const email = document.getElementById('email').value.trim();
    
    if (!orderId || !email) {
        e.preventDefault();
        alert('Please fill in both Order ID and Email address.');
        return false;
    }
    
    // Basic email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        e.preventDefault();
        alert('Please enter a valid email address.');
        return false;
    }
    
    console.log('Form submitted with Order ID:', orderId, 'Email:', email);
});
</script>