<?php
use yii\helpers\Html;
$this->title = 'Новое изображение';
?>
<div class="image-page" style="display: flex; justify-content: center; align-items: flex-start; padding-top: 40px; min-height: 100vh; background: #F7F8F6;">
    <div class="modal" style="position: relative; transform: none; box-shadow: 0 20px 60px rgba(13,31,23,0.16);">
        <button type="button" class="modal__close" onclick="window.location.href='<?= \yii\helpers\Url::to(['site/index']) ?>'">
            <svg viewBox="0 0 20 20" fill="none">
                <path d="M5 5l10 10M15 5L5 15" stroke="#75817A" stroke-width="1.7" stroke-linecap="round"/>
            </svg>
        </button>

        <div class="modal__header">
            <h2 class="modal__title">Новое изображение</h2>
            <p class="modal__subtitle">Добавьте новый кадр в свою коллекцию.</p>
        </div>

        <div class="modal__body" style="padding-top: 0;">
            <?= $this->render('_form', ['model' => $model]) ?>
        </div>
    </div>
</div>
