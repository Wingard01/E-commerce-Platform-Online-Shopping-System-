<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use app\models\Order;
use app\models\OrderItem;

class TrackOrderController extends Controller
{
    public $layout = 'customer';

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'view'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Order tracking form and results
     */
    public function actionIndex()
    {
        Yii::info('TrackOrderController actionIndex called');
        
        // Check if form was submitted
        if (Yii::$app->request->isGet && (Yii::$app->request->get('order_id') || Yii::$app->request->get('email'))) {
            Yii::info('GET parameters received: ' . print_r(Yii::$app->request->get(), true));
            
            $orderId = Yii::$app->request->get('order_id');
            $email = Yii::$app->request->get('email');
            $order = null;
            $error = null;

            // If search parameters are provided
            if ($orderId && $email) {
                Yii::info("Searching for order ID: $orderId with email: $email");
                
                $order = Order::find()
                    ->where(['id' => $orderId, 'email' => $email])
                    ->one();

                if (!$order) {
                    $error = 'Order not found. Please check your Order ID and Email address.';
                    Yii::info("Order not found for ID: $orderId, Email: $email");
                } else {
                    Yii::info("Order found: ID {$order->id}, Status: {$order->status}");
                }
            } else {
                $error = 'Please provide both Order ID and Email address.';
            }

            return $this->render('index', [
                'order' => $order,
                'error' => $error,
                'orderId' => $orderId,
                'email' => $email,
            ]);
        }

        // Initial page load (no form submission)
        return $this->render('index', [
            'order' => null,
            'error' => null,
            'orderId' => null,
            'email' => null,
        ]);
    }

    /**
     * View order details (for logged-in customers)
     */
    public function actionView($id)
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['index']);
        }

        $userEmail = Yii::$app->user->identity->email;
        $order = Order::find()
            ->where(['id' => $id, 'email' => $userEmail])
            ->one();

        if (!$order) {
            Yii::$app->session->setFlash('error', 'Order not found or you are not authorized to view this order.');
            return $this->redirect(['index']);
        }

        $orderItems = OrderItem::find()
            ->where(['order_id' => $order->id])
            ->with('product')
            ->all();

        return $this->render('view', [
            'order' => $order,
            'orderItems' => $orderItems,
        ]);
    }

    /**
     * Public order tracking (no login required)
     */
    public function actionPublic($id, $token)
    {
        $order = Order::findOne($id);
        
        if (!$order || !$this->validateTrackingToken($order, $token)) {
            Yii::$app->session->setFlash('error', 'Invalid tracking link.');
            return $this->redirect(['index']);
        }

        $orderItems = OrderItem::find()
            ->where(['order_id' => $order->id])
            ->with('product')
            ->all();

        return $this->render('public', [
            'order' => $order,
            'orderItems' => $orderItems,
            'token' => $token,
        ]);
    }

    /**
     * Get status color for badges
     */
    public function getStatusColor($status)
    {
        $colors = [
            'pending' => 'warning',
            'processing' => 'info',
            'shipped' => 'primary',
            'delivered' => 'success',
            'completed' => 'success',
            'cancelled' => 'danger',
        ];
        
        return $colors[$status] ?? 'secondary';
    }

    /**
     * Generate tracking token for public sharing - MAKE THIS PUBLIC
     */
    public function generateTrackingToken($order)
    {
        $salt = Yii::$app->params['trackingSalt'] ?? 'default-salt-' . date('Ymd');
        return md5($order->id . $order->email . $salt);
    }

    /**
     * Validate tracking token - MAKE THIS PUBLIC
     */
    public function validateTrackingToken($order, $token)
    {
        $expectedToken = $this->generateTrackingToken($order);
        return $token === $expectedToken;
    }
}
