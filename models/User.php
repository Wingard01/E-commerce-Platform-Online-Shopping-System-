<?php
namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    public $password;
    public $new_password;
    public $confirm_password;

    public static function tableName()
    {
        return 'user';
    }

    public function rules()
    {
        return [
            // Registration scenario
            [['username', 'email', 'password'], 'required', 'on' => 'register'],
            [['username', 'email', 'password'], 'required', 'on' => 'adminCreate'],
            
            // Login scenario
            [['username', 'password'], 'required', 'on' => 'login'],
            
            // Update scenario
            [['username', 'email'], 'required', 'on' => 'adminUpdate'],
            
            // Common validations
            [['username'], 'string', 'max' => 50],
            [['email'], 'email'],
            [['email'], 'string', 'max' => 255],
            [['username', 'email'], 'unique'],
            [['password', 'new_password'], 'string', 'min' => 6],
            
            // Database fields
            [['password_hash'], 'string', 'max' => 255],
            [['auth_key'], 'string', 'max' => 32],
            [['role'], 'string', 'max' => 20],
            [['first_name', 'last_name'], 'string', 'max' => 100],
            [['phone'], 'string', 'max' => 20],
            
            // Default values
            [['role'], 'default', 'value' => 'customer'],
            [['status'], 'default', 'value' => 1],
            [['created_at', 'last_login'], 'safe'],
            
            // Safe fields for scenarios
            [['first_name', 'last_name', 'phone', 'new_password'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'username' => 'Username',
            'email' => 'Email',
            'password' => 'Password',
            'new_password' => 'New Password',
            'confirm_password' => 'Confirm Password',
            'password_hash' => 'Password Hash',
            'auth_key' => 'Auth Key',
            'role' => 'Role',
            'status' => 'Status',
            'first_name' => 'First Name',
            'last_name' => 'Last Name',
            'phone' => 'Phone',
            'created_at' => 'Created At',
            'last_login' => 'Last Login',
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['register'] = ['username', 'email', 'password', 'first_name', 'last_name', 'phone'];
        $scenarios['adminCreate'] = ['username', 'email', 'password', 'first_name', 'last_name', 'phone', 'role', 'status'];
        $scenarios['adminUpdate'] = ['username', 'email', 'new_password', 'first_name', 'last_name', 'phone', 'status'];
        $scenarios['login'] = ['username', 'password'];
        return $scenarios;
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            // Hash password if it's provided in any scenario
            if (!empty($this->password)) {
                $this->password_hash = Yii::$app->security->generatePasswordHash($this->password);
            }
            
            // Hash new_password if provided during update
            if (!empty($this->new_password)) {
                $this->password_hash = Yii::$app->security->generatePasswordHash($this->new_password);
            }
            
            // Generate auth_key for new records
            if ($insert) {
                $this->auth_key = Yii::$app->security->generateRandomString();
                $this->created_at = date('Y-m-d H:i:s');
            }
            
            return true;
        }
        return false;
    }

    // IdentityInterface implementation
    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id, 'status' => 1]);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey)
    {
        return $this->auth_key === $authKey;
    }

    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username, 'status' => 1]);
    }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    public function getFullName()
    {
        return trim($this->first_name . ' ' . $this->last_name) ?: $this->username;
    }

    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }
}