<?php
namespace app\models;

use Yii;
use yii\base\Model;
use yii\web\Session;

class OrderForm extends Model
{
    public $first_name;
    public $last_name;
    public $company_name;
    public $address;
    public $city;
    public $country;
    public $postcode;
    public $mobile;
    public $email;
    public $create_account = false;
    public $ship_different_address = false;
    public $notes;
    public $shipping;
    public $payment_method;

    public function rules()
    {
        return [
        [['first_name', 'last_name', 'address', 'city', 'country', 'postcode', 'mobile', 'email', 'payment_method'], 'required'],
        [['create_account', 'ship_different_address'], 'boolean'],
        [['notes'], 'string'],
        [['email'], 'email'],
        [['mobile'], 'match', 'pattern' => '/^\+?\d{10,15}$/', 'message' => 'Mobile number must be a valid phone number.'],
        [['payment_method'], 'in', 'range' => ['bank_transfer', 'check', 'cod', 'paypal']],
        [['company_name', 'shipping'], 'safe'], // Make shipping optional
    ];
    }

    public function saveOrder($cartItems)
    {
        if (!$this->validate()) {
            return false;
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            // Calculate total
            $subtotal = 0;
            foreach ($cartItems as $item) {
                $subtotal += $item->quantity * $item->product->price;
            }

            // Calculate shipping cost
            $shippingCost = $this->getShippingCost();
            $totalAmount = $subtotal + $shippingCost;

            // Create order
            $order = new Order();
            $order->attributes = $this->attributes;
            $order->create_account = (bool)$this->create_account;
            $order->ship_different_address = (bool)$this->ship_different_address;
            $order->total_amount = $totalAmount;

            if (!$order->save()) {
                throw new \Exception('Could not save order: ' . implode(', ', $order->getFirstErrors()));
            }

            // Create order items
            foreach ($cartItems as $cartItem) {
                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_id = $cartItem->product_id;
                $orderItem->quantity = $cartItem->quantity;
                $orderItem->price = $cartItem->product->price;

                if (!$orderItem->save()) {
                    throw new \Exception('Could not save order item: ' . implode(', ', $orderItem->getFirstErrors()));
                }
            }

            // Clear cart after successful order
            $this->clearCart();

            $transaction->commit();
            return $order;

        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Order saving error: ' . $e->getMessage());
            return false;
        }
    }

    private function getShippingCost()
    {
        $shippingCosts = [
            'free' => 0.00,
            'flat' => 15.00,
            'pickup' => 8.00,
        ];

        return $shippingCosts[$this->shipping] ?? 0.00;
    }

    private function clearCart()
    {
        // Assuming you have a Cart model with a clear method
        // Adjust this based on your cart implementation
        if (Yii::$app->user->isGuest) {
            $session = Yii::$app->session;
            $session->remove('cart');
        } else {
            Cart::deleteAll(['user_id' => Yii::$app->user->id]);
        }
    }
}