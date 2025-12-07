<?php
namespace app\controllers\administrator;

use Yii;
use yii\web\Controller;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;
use app\models\User;
use app\models\Order;

class CustomerController extends Controller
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
     * Display all customers
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => User::find()->where(['role' => 'customer']),
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => [
                'defaultOrder' => ['created_at' => SORT_DESC],
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * View customer details
     */
    public function actionView($id)
    {
        $customer = $this->findModel($id);
        
        // Get customer's orders
        $ordersDataProvider = new ActiveDataProvider([
            'query' => Order::find()->where(['email' => $customer->email]),
            'pagination' => [
                'pageSize' => 10,
            ],
            'sort' => [
                'defaultOrder' => ['order_date' => SORT_DESC],
            ],
        ]);

        // Get order statistics
        $totalOrders = Order::find()->where(['email' => $customer->email])->count();
        $totalSpent = Order::find()->where(['email' => $customer->email, 'status' => 'completed'])->sum('total_amount') ?? 0;

        return $this->render('view', [
            'customer' => $customer,
            'ordersDataProvider' => $ordersDataProvider,
            'totalOrders' => $totalOrders,
            'totalSpent' => $totalSpent,
        ]);
    }

    /**
     * Create new customer
     */
    public function actionCreate()
    {
        $model = new User(['scenario' => 'adminCreate']);
        $model->role = 'customer';
        $model->status = 1;

        if ($model->load(Yii::$app->request->post())) {
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Customer created successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                Yii::error('Customer creation errors: ' . print_r($model->errors, true));
                Yii::$app->session->setFlash('error', 'There was an error creating the customer. Please check the form.');
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Update customer
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->scenario = 'adminUpdate';

        if ($model->load(Yii::$app->request->post())) {
            // Handle password update only if new_password is provided
            if (!empty($model->new_password)) {
                $model->setPassword($model->new_password);
            }
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Customer updated successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                Yii::$app->session->setFlash('error', 'There was an error updating the customer.');
            }
        }

        // Clear password fields for security
        $model->new_password = '';

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Delete customer
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
        // Check if customer has orders before deleting
        $orderCount = Order::find()->where(['email' => $model->email])->count();
        
        if ($orderCount > 0) {
            Yii::$app->session->setFlash('error', 'Cannot delete customer with existing orders. Please deactivate instead.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        if ($model->delete()) {
            Yii::$app->session->setFlash('success', 'Customer deleted successfully.');
        } else {
            Yii::$app->session->setFlash('error', 'Failed to delete customer.');
        }

        return $this->redirect(['index']);
    }

    /**
     * Toggle customer status (activate/deactivate)
     */
    public function actionToggleStatus($id)
    {
        $model = $this->findModel($id);
        $model->status = $model->status ? 0 : 1;
        
        if ($model->save()) {
            $status = $model->status ? 'activated' : 'deactivated';
            Yii::$app->session->setFlash('success', "Customer {$status} successfully.");
        } else {
            Yii::$app->session->setFlash('error', 'Failed to update customer status.');
        }

        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Find customer model
     */
    protected function findModel($id)
    {
        if (($model = User::findOne($id)) !== null) {
            if ($model->role === 'customer') {
                return $model;
            }
        }

        throw new NotFoundHttpException('The requested customer does not exist.');
    }
}