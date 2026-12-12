<?php
use yii\helpers\Html;
$this->beginPage();
$heroTitle = $this->params['heroTitle'] ?? "Для кадров,<br>которые хочется<br>сохранить.";
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Html::encode($this->title) ?></title>
    <?= Html::cssFile('@web/css/main.css') ?>
    <?= Html::cssFile('@web/css/auth.css') ?>
    <?php $this->head() ?>
</head>
<body class="auth-body">
<?php $this->beginBody() ?>

<div class="auth-page">

    <div class="auth-left">
        <a href="/" class="logo auth-logo">
            <span class="logo__mark">
                <svg class="logo__grid" viewBox="0 0 20 20" fill="none">
                    <rect x="2" y="2" width="6" height="6" stroke="#fff" stroke-width="1.7"/>
                    <rect x="12" y="2" width="6" height="6" stroke="#fff" stroke-width="1.7"/>
                    <rect x="2" y="12" width="6" height="6" stroke="#fff" stroke-width="1.7"/>
                    <rect x="12" y="12" width="6" height="6" stroke="#fff" stroke-width="1.7"/>
                </svg>
            </span>
            <span class="logo__title">mini gallery</span>
        </a>

        <div class="auth-form-wrap">
            <?= $content ?>
        </div>
    </div>


    <aside class="auth-hero">
        <div class="auth-hero__label">
            <svg class="icon" viewBox="0 0 16 16" fill="none">
                <rect x="3" y="7" width="10" height="7" rx="1" stroke="#fff" stroke-width="1.7"/>
                <path d="M5 7V5a3 3 0 0 1 6 0v2" stroke="#fff" stroke-width="1.7"/>
            </svg>
            <span>ВАШЕ ЛИЧНОЕ ПРОСТРАНСТВО</span>
        </div>

        <div class="auth-hero__content">
            <h2 class="auth-hero__title"><?= $heroTitle ?></h2>
            <p class="auth-hero__text">
                Собирайте любимое. Раскладывайте по категориям.<br>
                Возвращайтесь к тому, что вдохновляет.
            </p>
        </div>

        <div class="auth-hero__footer">
            <span>MINI GALLERY</span>
            <span>01 / ВАША ИСТОРИЯ В КАДРАХ</span>
        </div>
    </aside>
</div>

<footer class="auth-footer">
    <svg class="icon" viewBox="0 0 15 15" fill="none">
        <rect x="3" y="7" width="9" height="6" rx="1" stroke="#75817A" stroke-width="1.7"/>
        <path d="M5 7V5a2.5 2.5 0 0 1 5 0v2" stroke="#75817A" stroke-width="1.7"/>
    </svg>
    <span>Личная галерея. Только ваши изображения.</span>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
