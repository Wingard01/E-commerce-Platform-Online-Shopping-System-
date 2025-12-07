<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap5\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\OrderForm */
/* @var $cartItems app\models\Cart[] */
/* @var $subtotal float */
/* @var $shipping float */
/* @var $total float */
?>

<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6">Checkout Page</h1>
    <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="<?= Url::to(['site/index']) ?>">Home</a></li>
        <li class="breadcrumb-item active text-white">Checkout</li>
    </ol>
</div>

<div class="container py-5">
    <?php $form = ActiveForm::begin([
        'id' => 'checkout-form',
        'options' => ['class' => 'row g-5'],
    ]); ?>

    <!-- Billing Details -->
    <div class="col-md-6">
        <h3>Billing Details</h3>
        
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'first_name')->textInput(['class' => 'form-control']) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'last_name')->textInput(['class' => 'form-control']) ?>
            </div>
        </div>
        
        <?= $form->field($model, 'company_name')->textInput(['class' => 'form-control']) ?>
        <?= $form->field($model, 'address')->textInput(['class' => 'form-control', 'placeholder' => 'House Number Street Name']) ?>
        
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($model, 'city')->textInput(['class' => 'form-control']) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'country')->textInput(['class' => 'form-control']) ?>
            </div>
        </div>
        
        <?= $form->field($model, 'postcode')->textInput(['class' => 'form-control']) ?>
        <?= $form->field($model, 'mobile')->textInput(['class' => 'form-control', 'type' => 'tel']) ?>
        <?= $form->field($model, 'email')->textInput(['class' => 'form-control', 'type' => 'email']) ?>
        
        <div class="form-check">
            <?= $form->field($model, 'create_account')->checkbox([
                'class' => 'form-check-input',
                'template' => "{input} {label}\n{error}"
            ]) ?>
        </div>
        
        <div class="form-check">
            <?= $form->field($model, 'ship_different_address')->checkbox([
                'class' => 'form-check-input',
                'template' => "{input} {label}\n{error}"
            ]) ?>
        </div>
        
        <?= $form->field($model, 'notes')->textarea([
            'rows' => 5, 
            'placeholder' => 'Order Notes (Optional)', 
            'class' => 'form-control'
        ]) ?>
    </div>

    <!-- Order Summary -->
    <div class="col-md-6">
        <h3>Your Order</h3>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cartItems as $item): ?>
                        <tr>
                            <td><?= Html::encode($item->product->name) ?></td>
                            <td>$<?= number_format($item->product->price, 2) ?></td>
                            <td><?= $item->quantity ?></td>
                            <td>$<?= number_format($item->quantity * $item->product->price, 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end"><strong>Subtotal</strong></td>
                        <td><strong>$<?= number_format($subtotal, 2) ?></strong></td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-end"><strong>Shipping</strong></td>
                        <td><strong>$<?= number_format($shipping, 2) ?></strong></td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-end"><strong>Total</strong></td>
                        <td><strong>$<?= number_format($total, 2) ?></strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Payment Method -->
        <h4>Payment Method</h4>
        <?= $form->field($model, 'payment_method')->radioList([
            'bank_transfer' => 'Direct Bank Transfer',
            'check' => 'Check Payments',
            'cod' => 'Cash On Delivery',
            'paypal' => 'Paypal',
        ], [
            'item' => function($index, $label, $name, $checked, $value) {
                $checked = $checked ? 'checked' : '';
                return "
                    <div class='form-check mb-2'>
                        <input type='radio' class='form-check-input' id='payment-{$index}' name='{$name}' value='{$value}' {$checked}>
                        <label class='form-check-label' for='payment-{$index}'>{$label}</label>
                    </div>
                ";
            }
        ]) ?>

        <div class="mt-4">
            <?= Html::submitButton('Place Order', ['class' => 'btn btn-primary btn-lg w-100']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>