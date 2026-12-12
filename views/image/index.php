<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\ImageSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = Yii::t('app', 'Мои изображения');
?>
<div class="image-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Загрузить новое'), ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <div class="image-grid">
        <?php foreach ($dataProvider->getModels() as $model): ?>
            <article class="image-card">
                <a href="<?= Url::to(['image/view', 'id' => $model->id]) ?>">
                    <img src="<?= Html::encode($model->getImageUrl()) ?>"
                         alt="<?= Html::encode($model->title) ?>"
                         style="width: 100%; height: 200px; object-fit: cover; border-radius: 9px; display: block;">
                </a>
                <div style="padding: 10px 6px 4px;">
                    <h3 style="margin: 0 0 6px; font-size: 16px; font-weight: 500; color: #202D29;">
                        <?= Html::a(Html::encode($model->title), ['image/view', 'id' => $model->id], ['style' => 'color: inherit; text-decoration: none;']) ?>
                    </h3>
                    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 12px; color: #75817A;">
                        <span><?= $model->category ? Html::encode($model->category->name) : 'Без категории' ?></span>
                        <span><?= $model->is_public ? '🌍 Публичное' : '🔒 Личное' ?></span>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <?php if (empty($dataProvider->getModels())): ?>
        <p style="color:#75817A;">У вас пока нет изображений. <a href="<?= Url::to(['image/create']) ?>">Загрузите первое</a>.</p>
    <?php endif; ?>

</div>
