<?php

namespace app\models;

use Yii;
use yii\base\Model;

class SignupForm extends Model
{
    public $username;
    public $name;
    public $email;
    public $password;
    public $password_confirm;

    public function rules(): array
    {
        return [

            [['username', 'name', 'email', 'password', 'password_confirm'], 'required'],


            [['username'], 'trim'],
            [['username'], 'string', 'min' => 3, 'max' => 32],
            [['username'], 'match', 'pattern' => '/^[a-zA-Z0-9_]+$/',
                'message' => 'Только буквы, цифры и подчёркивание.'],
            [['username'], 'unique', 'targetClass' => User::class,
                'message' => 'Это имя уже занято.'],


            [['name'], 'trim'],
            [['name'], 'string', 'min' => 2, 'max' => 64],


            [['email'], 'trim'],
            [['email'], 'email'],
            [['email'], 'string', 'max' => 255],
            [['email'], 'unique', 'targetClass' => User::class,
                'message' => 'Этот email уже зарегистрирован.'],


            [['password'], 'string', 'min' => 8, 'max' => 72],


            [['password_confirm'], 'compare', 'compareAttribute' => 'password',
                'message' => 'Пароли не совпадают.'],
        ];
    }

    public function signup(): ?User
    {
        if (!$this->validate()) {
            return null;
        }

        $user = new User();
        $user->username = $this->username;
        $user->name = $this->name;
        $user->email = $this->email;
        $user->created_at = time();
        $user->is_admin = false;
        $user->setPassword($this->password);

        return $user->save() ? $user : null;
    }

    public function attributeLabels()
    {
        return [
            'username' => 'Логин',
            'name' => 'Имя',
            'email' => 'Email',
            'password' => 'Пароль',
            'password_confirm' => 'Подтверждение пароля',
        ];
    }
}
