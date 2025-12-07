<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\helpers\Url;
use yii\helpers\Html;
use app\models\Products;
use app\models\OrderForm;
use app\models\Cart;
use app\models\Order;
use app\models\OrderItem;
use yii\web\Response;

class CartController extends Controller
{
    public $layout = 'customer';

    /**
     * Add a product to the cart.
     */
    public function actionAdd($id)
    {
        if (Yii::$app->user->isGuest) {
            Yii::$app->session->setFlash('error', 'You need to login first.');
            return $this->redirect(['site/login']);
        }

        $userId = Yii::$app->user->id;
        $product = Products::findOne($id);

        if (!$product) {
            Yii::$app->session->setFlash('error', 'Product not found.');
            return $this->redirect(Yii::$app->request->referrer ?: ['site/index']);
        }

        // Check if item already in cart
        $cartItem = Cart::find()->where([
            'user_id' => $userId,
            'product_id' => $product->id
        ])->one();

        if ($cartItem) {
            $cartItem->quantity += 1; // increment quantity
            $cartItem->save();
        } else {
            $cartItem = new Cart();
            $cartItem->user_id = $userId;
            $cartItem->product_id = $product->id;
            $cartItem->quantity = 1;
            $cartItem->price = $product->discount_price && $product->discount_price < $product->price
                ? $product->discount_price
                : $product->price;
            $cartItem->save();
        }

        Yii::$app->session->setFlash('success', 'Product "' . Html::encode($product->name) . '" added to cart.');
        return $this->redirect(Yii::$app->request->referrer ?: ['site/index']);
    }

    /**
     * Display the cart page.
     */
    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {
            Yii::$app->session->setFlash('error', 'Please log in to view your cart.');
            return $this->redirect(['site/login']);
        }

        $cartItems = Cart::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->with('product') // load related product
            ->all();

        $subtotal = 0;
        foreach ($cartItems as $item) {
            $subtotal += $item->quantity * $item->product->price;
        }

        $shipping = 3.00;
        $total = $subtotal + $shipping;

        return $this->render('index', [
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total' => $total,
        ]);
    }

    /**
     * Remove item from cart.
     */
    public function actionRemove($id)
    {
        // Find the cart item for the current user
        $cartItem = Cart::findOne(['id' => $id, 'user_id' => Yii::$app->user->id]);

        if ($cartItem) {
            $cartItem->delete();  // remove from database
            Yii::$app->session->setFlash('success', 'Product removed from cart.');
        } else {
            Yii::$app->session->setFlash('error', 'Product not found in your cart.');
        }

        return $this->redirect(['index']); // back to cart page
    }

    /**
     * Display the checkout page.
     */
  public function actionCheckout()
{
    if (Yii::$app->user->isGuest) {
        Yii::$app->session->setFlash('error', 'Please log in to checkout.');
        return $this->redirect(['site/login']);
    }

    // Fetch cart items from DB
    $cartItems = Cart::find()
        ->where(['user_id' => Yii::$app->user->id])
        ->with('product')
        ->all();

    if (empty($cartItems)) {
        Yii::$app->session->setFlash('error', 'Your cart is empty.');
        return $this->redirect(['index']);
    }

    $model = new OrderForm();

    // Handle form submission
    if (Yii::$app->request->isPost) {
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            // Save order to database
            $order = $this->saveOrder($model, $cartItems);
            
            if ($order) {
                // Clear the cart
                Cart::deleteAll(['user_id' => Yii::$app->user->id]);
                
                // Store order ID in session for confirmation page access
                Yii::$app->session->set('recent_order_id', $order->id);
                
                Yii::$app->session->setFlash('success', 'Your order has been placed successfully! Order ID: #' . $order->id);
                return $this->redirect(['order-confirmation', 'id' => $order->id]);
            } else {
                Yii::$app->session->setFlash('error', 'There was an error placing your order. Please try again.');
            }
        } else {
            Yii::$app->session->setFlash('error', 'Please check your information and try again.');
        }
    }

    // Calculate totals for display
    $subtotal = 0;
    foreach ($cartItems as $item) {
        $subtotal += $item->quantity * $item->product->price;
    }

    $shipping = 3.00;
    $total = $subtotal + $shipping;

    return $this->render('checkout', [
        'model' => $model,
        'cartItems' => $cartItems,
        'subtotal' => $subtotal,
        'shipping' => $shipping,
        'total' => $total,
    ]);
}
    /**
     * Save order to database
     */
private function saveOrder($model, $cartItems)
{
    $transaction = Yii::$app->db->beginTransaction();
    
    try {
        // Calculate total
        $subtotal = 0;
        foreach ($cartItems as $item) {
            $subtotal += $item->quantity * $item->product->price;
        }
        
        $shippingCost = 3.00;
        $totalAmount = $subtotal + $shippingCost;

        // Create order
        $order = new Order(); // or new Oders()
        $order->first_name = $model->first_name;
        $order->last_name = $model->last_name;
        $order->company_name = $model->company_name;
        $order->address = $model->address;
        $order->city = $model->city;
        $order->country = $model->country;
        $order->postcode = $model->postcode;
        $order->mobile = $model->mobile;
        $order->email = $model->email ?: Yii::$app->user->identity->email; // Use form email or user's email
        $order->create_account = (bool)$model->create_account;
        $order->ship_different_address = (bool)$model->ship_different_address;
        $order->notes = $model->notes;
        $order->payment_method = $model->payment_method;
        $order->total_amount = $totalAmount;
        $order->status = 'pending';
        $order->order_date = date('Y-m-d H:i:s');
        $order->shipping = 'flat';

        if (!$order->save()) {
            Yii::error('Order save errors: ' . print_r($order->errors, true));
            throw new \Exception('Failed to save order: ' . implode(', ', $order->getFirstErrors()));
        }

        // Create order items
        foreach ($cartItems as $cartItem) {
            $orderItem = new OrderItem();
            $orderItem->order_id = $order->id;
            $orderItem->product_id = $cartItem->product_id;
            $orderItem->quantity = $cartItem->quantity;
            $orderItem->price = $cartItem->product->price;
            $orderItem->total = $cartItem->quantity * $cartItem->product->price;

            if (!$orderItem->save()) {
                Yii::error('OrderItem save errors: ' . print_r($orderItem->errors, true));
                throw new \Exception('Failed to save order item: ' . implode(', ', $orderItem->getFirstErrors()));
            }
        }

        $transaction->commit();
        return $order;

    } catch (\Exception $e) {
        $transaction->rollBack();
        Yii::error('Order saving error: ' . $e->getMessage());
        return false;
    }
}
    /**
     * Order confirmation page
     */
  public function actionOrderConfirmation($id)
{
    $order = Order::findOne($id); // or Oders::findOne($id)
    
    if (!$order) {
        throw new \yii\web\NotFoundHttpException('Order not found.');
    }

    $orderItems = OrderItem::find()
        ->where(['order_id' => $order->id])
        ->with('product')
        ->all();

    return $this->render('order-confirmation', [
        'order' => $order,
        'orderItems' => $orderItems,
    ]);
}

    /**
     * Update quantity of a product in the cart.
     */
    public function actionUpdateQuantity()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $productId = Yii::$app->request->post('productId');
        $quantity = Yii::$app->request->post('quantity');

        if (!$productId || !$quantity) {
            return ['success' => false, 'message' => 'Invalid request.'];
        }

        $cartItem = Cart::findOne(['id' => $productId, 'user_id' => Yii::$app->user->id]);
        if ($cartItem) {
            $cartItem->quantity = (int)$quantity;
            $cartItem->save();
            return ['success' => true, 'message' => 'Quantity updated.'];
        }

        return ['success' => false, 'message' => 'Item not found in cart.'];
    }

    /**
 * Display user's orders
 */
public function actionMyOrders()
{
    if (Yii::$app->user->isGuest) {
        Yii::$app->session->setFlash('error', 'Please log in to view your orders.');
        return $this->redirect(['site/login']);
    }

    // Get current user's email
    $userEmail = Yii::$app->user->identity->email;

    // Find all orders for this user (by email)
    $orders = Order::find() // or Oders::find() if that's your model name
        ->where(['email' => $userEmail])
        ->orderBy(['order_date' => SORT_DESC])
        ->all();

    return $this->render('my-orders', [
        'orders' => $orders,
    ]);
}
/**
 * Display order details
 */
public function actionOrderDetails($id)
{
    if (Yii::$app->user->isGuest) {
        Yii::$app->session->setFlash('error', 'Please log in to view order details.');
        return $this->redirect(['site/login']);
    }

    $userEmail = Yii::$app->user->identity->email;
    $order = Order::findOne(['id' => $id, 'email' => $userEmail]);

    if (!$order) {
        throw new \yii\web\NotFoundHttpException('Order not found or you are not authorized to view it.');
    }

    $orderItems = OrderItem::find()
        ->where(['order_id' => $order->id])
        ->with('product')
        ->all();

    return $this->render('order-details', [
        'order' => $order,
        'orderItems' => $orderItems,
    ]);
}
/**
 * Cancel order
 */
public function actionCancelOrder($id)
{
    if (Yii::$app->user->isGuest) {
        Yii::$app->session->setFlash('error', 'Please log in to cancel orders.');
        return $this->redirect(['site/login']);
    }

    $userEmail = Yii::$app->user->identity->email;
    $order = Order::findOne(['id' => $id, 'email' => $userEmail]);

    if (!$order) {
        throw new \yii\web\NotFoundHttpException('Order not found.');
    }

    if ($order->status !== 'pending') {
        Yii::$app->session->setFlash('error', 'Only pending orders can be cancelled.');
        return $this->redirect(['order-details', 'id' => $order->id]);
    }

    $order->status = 'cancelled';
    if ($order->save()) {
        Yii::$app->session->setFlash('success', 'Order has been cancelled successfully.');
    } else {
        Yii::$app->session->setFlash('error', 'Failed to cancel order. Please try again.');
    }

    return $this->redirect(['order-details', 'id' => $order->id]);
}
}