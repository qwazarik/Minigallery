<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * @property int    $id
 * @property string $username
 * @property string $name
 * @property string $password_hash
 * @property string $email
 * @property int    $created_at
 * @property bool   $is_admin
 */
class User extends ActiveRecord implements IdentityInterface
{
    public static function tableName(): string
    {
        return '{{%user}}';
    }

    public function rules(): array
    {
        return [
            [['username', 'name', 'password_hash', 'email', 'created_at'], 'required'],
            [['username'], 'string', 'min' => 3, 'max' => 32],
            [['username'], 'match', 'pattern' => '/^[a-zA-Z0-9_]+$/'],
            [['username', 'email'], 'unique'],
            [['name'], 'string', 'min' => 2, 'max' => 64],
            [['email'], 'email'],
            [['email'], 'string', 'max' => 255],
            [['is_admin'], 'boolean'],
            [['created_at'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'username' => 'Логин',
            'name' => 'Имя',
            'password_hash' => 'Пароль',
            'email' => 'Email',
            'created_at' => 'Дата регистрации',
            'is_admin' => 'Администратор',
        ];
    }



    public static function findIdentity($id)
    {
        return static::findOne($id);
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
        return '';
    }

    public function validateAuthKey($authKey): bool
    {
        return true;
    }



    public function setPassword(string $password): void
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    public function validatePassword(string $password): bool
    {
        if (empty($this->password_hash)) {
            return false;
        }
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    public static function findByUsername(string $username): ?self
    {
        return static::findOne(['username' => $username]);
    }

    public function getImages()
    {
        return $this->hasMany(Image::class, ['user_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCategories()
    {
        return $this->hasMany(Category::class, ['user_id' => 'id']);
    }
}
