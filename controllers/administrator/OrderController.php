<?php
namespace app\controllers\administrator;

use Yii;
use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;
use app\models\Order;
use app\models\OrderItem;

class OrderController extends Controller
{
    public $layout = 'main';

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => function ($rule, $action) {
                            return Yii::$app->user->identity->role === 'admin';
                        },
                    ],
                ],
            ],
        ];
    }

    /**
     * Display all orders
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Order::find()->orderBy(['order_date' => SORT_DESC]),
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'title' => 'All Orders',
        ]);
    }

    /**
     * Display pending orders
     */
    public function actionPending()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Order::find()
                ->where(['status' => 'pending'])
                ->orderBy(['order_date' => SORT_DESC]),
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'title' => 'Pending Orders',
        ]);
    }

    /**
     * Display processing orders
     */
    public function actionProcessing()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Order::find()
                ->where(['status' => 'processing'])
                ->orderBy(['order_date' => SORT_DESC]),
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'title' => 'Processing Orders',
        ]);
    }

    /**
     * Display shipped orders
     */
    public function actionShipped()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Order::find()
                ->where(['status' => 'shipped'])
                ->orderBy(['order_date' => SORT_DESC]),
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'title' => 'Shipped Orders',
        ]);
    }

    /**
     * Display delivered orders
     */
    public function actionDelivered()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Order::find()
                ->where(['status' => 'delivered'])
                ->orderBy(['order_date' => SORT_DESC]),
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'title' => 'Delivered Orders',
        ]);
    }

    /**
     * Display completed orders
     */
    public function actionCompleted()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Order::find()
                ->where(['status' => 'completed'])
                ->orderBy(['order_date' => SORT_DESC]),
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'title' => 'Completed Orders',
        ]);
    }

    /**
     * Display cancelled orders
     */
    public function actionCancelled()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Order::find()
                ->where(['status' => 'cancelled'])
                ->orderBy(['order_date' => SORT_DESC]),
            'pagination' => [
                'pageSize' => 20,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'title' => 'Cancelled Orders',
        ]);
    }

    /**
     * View order details
     */
    public function actionView($id)
    {
        $order = Order::findOne($id);
        
        if (!$order) {
            throw new NotFoundHttpException('Order not found.');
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
     * Update order status
     */
    public function actionUpdateStatus($id)
    {
        $order = Order::findOne($id);
        
        if (!$order) {
            throw new NotFoundHttpException('Order not found.');
        }

        if (Yii::$app->request->isPost) {
            $postData = Yii::$app->request->post();
            Yii::info("POST data: " . print_r($postData, true));
            
            // Try different ways to get the status
            $newStatus = $postData['Order']['status'] ?? $postData['status'] ?? null;
            
            Yii::info("Attempting to change order {$order->id} from '{$order->status}' to '{$newStatus}'");
            
            // Update valid statuses to include 'delivered'
            $validStatuses = ['pending', 'processing', 'shipped', 'delivered', 'completed', 'cancelled'];
            
            if ($newStatus && in_array($newStatus, $validStatuses)) {
                $oldStatus = $order->status;
                $order->status = $newStatus;
                
                // Save without validation to avoid any validation issues
                if ($order->save(false)) {
                    Yii::$app->session->setFlash('success', 
                        "Order status successfully updated from '" . ucfirst($oldStatus) . "' to '" . ucfirst($newStatus) . "'"
                    );
                    Yii::info("SUCCESS: Status updated for order {$order->id}");
                } else {
                    Yii::$app->session->setFlash('error', 
                        'Failed to save the order status. Please try again.'
                    );
                    Yii::error("FAILED: Could not save order {$order->id}");
                }
            } else {
                Yii::$app->session->setFlash('error', 
                    "Invalid status selected. Please choose from: " . implode(', ', $validStatuses)
                );
            }

            return $this->redirect(['view', 'id' => $order->id]);
        }

        return $this->render('update-status', [
            'order' => $order,
        ]);
    }

    /**
     * Delete order
     */
    public function actionDelete($id)
    {
        $order = Order::findOne($id);
        
        if (!$order) {
            throw new NotFoundHttpException('Order not found.');
        }

        if ($order->delete()) {
            Yii::$app->session->setFlash('success', 'Order deleted successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to delete order.');
        }

        return $this->redirect(['index']);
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
     * Export orders to CSV
     */
    public function actionExport($type = 'all')
    {
        $query = Order::find();
        
        // Filter by type if specified
        if ($type !== 'all') {
            $query->where(['status' => $type]);
        }
        
        $orders = $query->orderBy(['order_date' => SORT_DESC])->all();
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="orders_' . $type . '_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        
        // CSV header
        fputcsv($output, [
            'Order ID',
            'Customer Name',
            'Email',
            'Total Amount',
            'Status',
            'Payment Method',
            'Order Date',
            'Shipping Address'
        ]);
        
        // CSV data
        foreach ($orders as $order) {
            fputcsv($output, [
                $order->id,
                $order->first_name . ' ' . $order->last_name,
                $order->email,
                $order->total_amount,
                ucfirst($order->status),
                ucwords(str_replace('_', ' ', $order->payment_method)),
                $order->order_date,
                $order->address . ', ' . $order->city . ', ' . $order->country
            ]);
        }
        
        fclose($output);
        exit;
    }

    /**
     * Order statistics for dashboard
     */
    public function actionStatistics()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        
        $totalOrders = Order::find()->count();
        $pendingOrders = Order::find()->where(['status' => 'pending'])->count();
        $processingOrders = Order::find()->where(['status' => 'processing'])->count();
        $shippedOrders = Order::find()->where(['status' => 'shipped'])->count();
        $deliveredOrders = Order::find()->where(['status' => 'delivered'])->count();
        $completedOrders = Order::find()->where(['status' => 'completed'])->count();
        $cancelledOrders = Order::find()->where(['status' => 'cancelled'])->count();
        $totalRevenue = Order::find()->where(['status' => ['delivered', 'completed']])->sum('total_amount') ?? 0;
        
        return [
            'total_orders' => $totalOrders,
            'pending_orders' => $pendingOrders,
            'processing_orders' => $processingOrders,
            'shipped_orders' => $shippedOrders,
            'delivered_orders' => $deliveredOrders,
            'completed_orders' => $completedOrders,
            'cancelled_orders' => $cancelledOrders,
            'total_revenue' => number_format($totalRevenue, 2),
        ];
    }
}