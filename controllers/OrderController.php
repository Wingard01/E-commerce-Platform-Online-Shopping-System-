<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\Order;

class OrderController extends Controller
{
    public function actionConfirmation($id)
    {
        $order = Order::findOne($id);
        
        if (!$order) {
            throw new \yii\web\NotFoundHttpException('Order not found.');
        }

        return $this->render('confirmation', [
            'order' => $order,
        ]);
    }
}