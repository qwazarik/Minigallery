<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Вход — mini gallery';
?>

<h1 class="auth-title">С возвращением</h1>
<p class="auth-subtitle">Войдите, чтобы увидеть свои изображения.</p>

<?php $form = ActiveForm::begin([
    'id' => 'login-form',
    'options' => ['class' => 'auth-form'],
    'fieldConfig' => [
        'template' => "{label}\n{input}\n{error}",
        'labelOptions' => ['class' => 'auth-label'],
        'inputOptions' => ['class' => 'auth-input'],
        'errorOptions' => ['class' => 'auth-error'],
    ],
]); ?>

<div class="auth-field">
    <?= $form->field($model, 'username')
        ->textInput(['placeholder' => 'user', 'autocomplete' => 'username']) ?>
</div>

<div class="auth-field">
    <?= $form->field($model, 'password')
        ->passwordInput(['placeholder' => '••••••••••••', 'autocomplete' => 'current-password']) ?>
    <button type="button" class="auth-eye" aria-label="Показать пароль">
        <svg class="icon" viewBox="0 0 18 18" fill="none">
            <path d="M1.5 9S4 4 9 4s7.5 5 7.5 5-2.5 5-7.5 5S1.5 9 1.5 9Z"
                  stroke="#75817A" stroke-width="1.7"/>
            <circle cx="9" cy="9" r="2" stroke="#75817A" stroke-width="1.7"/>
        </svg>
    </button>
</div>

<button type="submit" class="auth-submit">
    <span>Войти</span>
    <svg class="icon" viewBox="0 0 20 20" fill="none">
        <path d="M4 10h12M11 5l5 5-5 5" stroke="#fff" stroke-width="1.7"
              stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</button>

<?php ActiveForm::end(); ?>

<p class="auth-switch">
    Ещё нет аккаунта?
    <a href="<?= \yii\helpers\Url::to(['site/signup']) ?>">Зарегистрироваться</a>
</p>
