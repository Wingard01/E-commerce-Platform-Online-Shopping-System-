<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $first_name
 * @property string $last_name
 * @property string|null $company_name
 * @property string $address
 * @property string $city
 * @property string $country
 * @property string $postcode
 * @property string $mobile
 * @property string $email
 * @property bool $create_account
 * @property bool $ship_different_address
 * @property string|null $notes
 * @property string $shipping
 * @property string $payment_method
 * @property string $order_date
 * @property string $status
 * @property float $total_amount
 */
class Order extends ActiveRecord
{
    public static function tableName()
    {
        return 'orders';
    }

    public function rules()
    {
      
{
    return [
        [['first_name', 'last_name', 'address', 'city', 'country', 'postcode', 'mobile', 'email', 'payment_method', 'total_amount'], 'required'],
        [['create_account', 'ship_different_address'], 'boolean'],
        [['notes'], 'string'],
        [['total_amount'], 'number'],
        [['email'], 'email'],
        [['mobile'], 'match', 'pattern' => '/^\+?\d{10,15}$/', 'message' => 'Mobile number must be a valid phone number.'],
        [['shipping'], 'in', 'range' => ['free', 'flat', 'pickup']],
        [['payment_method'], 'in', 'range' => ['bank_transfer', 'check', 'cod', 'paypal']],
        
        // Update this line to include 'delivered'
        [['status'], 'in', 'range' => ['pending', 'processing', 'shipped', 'delivered', 'completed', 'cancelled']],
        
        [['first_name', 'last_name', 'company_name'], 'string', 'max' => 100],
        [['city', 'country'], 'string', 'max' => 100],
        [['postcode'], 'string', 'max' => 20],
        [['mobile'], 'string', 'max' => 20],
        [['email'], 'string', 'max' => 150],
        [['status'], 'string', 'max' => 50],
        [['company_name', 'notes', 'shipping'], 'safe'],
    ];
}
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'first_name' => 'First Name',
            'last_name' => 'Last Name',
            'company_name' => 'Company Name',
            'address' => 'Address',
            'city' => 'City',
            'country' => 'Country',
            'postcode' => 'Postcode',
            'mobile' => 'Mobile',
            'email' => 'Email',
            'create_account' => 'Create Account',
            'ship_different_address' => 'Ship to Different Address',
            'notes' => 'Notes',
            'shipping' => 'Shipping Method',
            'payment_method' => 'Payment Method',
            'order_date' => 'Order Date',
            'status' => 'Status',
            'total_amount' => 'Total Amount',
        ];
    }

    public function getOrderItems()
    {
        return $this->hasMany(OrderItem::class, ['order_id' => 'id']);
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                $this->order_date = date('Y-m-d H:i:s');
                $this->status = 'pending';
            }
            return true;
        }
        return false;
    }
}