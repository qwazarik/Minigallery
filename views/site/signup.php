<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->params['heroTitle'] = "Каждому моменту —<br>своё место.";
$this->title = 'Регистрация — mini gallery';
?>

<h1 class="auth-title auth-title--multiline">Начните свою<br>коллекцию</h1>
<p class="auth-subtitle">Создайте аккаунт — и сохраните первый кадр.</p>

<?php $form = ActiveForm::begin([
    'id' => 'signup-form',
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
        ->textInput(['placeholder' => 'anna_smirnova', 'autocomplete' => 'username']) ?>
</div>


<div class="auth-field">
    <?= $form->field($model, 'name')
        ->textInput(['placeholder' => 'Анна Смирнова', 'autocomplete' => 'name']) ?>
</div>

<div class="auth-field">
    <?= $form->field($model, 'email')
        ->input('email', ['placeholder' => 'anna@example.com', 'autocomplete' => 'email']) ?>
</div>

<div class="auth-field">
    <?= $form->field($model, 'password')
        ->passwordInput(['placeholder' => '••••••••••••', 'autocomplete' => 'new-password']) ?>
    <button type="button" class="auth-eye" aria-label="Показать пароль">
        <svg class="icon" viewBox="0 0 18 18" fill="none">
            <path d="M1.5 9S4 4 9 4s7.5 5 7.5 5-2.5 5-7.5 5S1.5 9 1.5 9Z"
                  stroke="#75817A" stroke-width="1.7"/>
            <circle cx="9" cy="9" r="2" stroke="#75817A" stroke-width="1.7"/>
        </svg>
    </button>
    <div class="auth-hint">Не менее 8 символов</div>
</div>

<div class="auth-field">
    <?= $form->field($model, 'password_confirm')
        ->passwordInput(['placeholder' => '••••••••••••', 'autocomplete' => 'new-password']) ?>
</div>

<button type="submit" class="auth-submit">
    <span>Создать аккаунт</span>
    <svg class="icon" viewBox="0 0 20 20" fill="none">
        <path d="M4 10h12M11 5l5 5-5 5" stroke="#fff" stroke-width="1.7"
              stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</button>

<?php ActiveForm::end(); ?>

<p class="auth-switch">
    Уже есть аккаунт?
    <a href="<?= \yii\helpers\Url::to(['site/login']) ?>">Войти</a>
</p>

<p class="auth-privacy">
    Ваши изображения и категории доступны только вам.
</p>
