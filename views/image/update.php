<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use app\models\Category;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\Image $model */

$this->title = 'Редактировать: ' . $model->title;
?>

<div class="image-page">

    <a href="<?= Url::to(['site/index']) ?>" class="image-page__back">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
            <path d="M12 5l-5 5 5 5" stroke="#286551" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        Назад в галерею
    </a>

    <h1 class="image-page__title"><?= Html::encode($model->title) ?></h1>
    <div class="image-page__meta">
        <span class="image-page__category"><?= $model->category ? Html::encode($model->category->name) : 'Без категории' ?></span>
        <span class="image-page__date">/ <?= date('d.m.Y', $model->created_at) ?></span>
    </div>

    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'],
        'action' => ['image/update', 'id' => $model->id],
        'method' => 'post',
    ]); ?>

    <div class="image-layout">

        <div class="image-preview">
            <img src="<?= Html::encode($model->getImageUrl()) ?>"
                 class="image-preview__img"
                 alt="<?= Html::encode($model->title) ?>"
                 style="display: block; width: 100%; height: auto; max-width: none;">
            <a href="<?= Html::encode($model->getImageUrl()) ?>" target="_blank" class="image-preview__expand" title="Открыть оригинал">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M12 3h5v5M8 17H3v-5M17 3l-6 6M3 17l6-6" stroke="#202D29" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>

            <div class="image-preview__info">
                <div>
                    <p class="image-preview__filename"><?= Html::encode($model->filename) ?></p>
                    <p class="image-preview__specs">
                        Загружено <?= date('d.m.Y', $model->created_at) ?>
                    </p>
                </div>
                <span class="image-preview__counter">Автор: <?= Html::encode($model->user->name ?: $model->user->username) ?></span>
            </div>
        </div>


        <div class="image-settings">
            


            <div class="form-field">
                <label class="form-field__label">Название</label>
                <?= $form->field($model, 'title', [
                    'template' => "{input}\n{error}",
                    'inputOptions' => ['class' => 'form-field__input', 'maxlength' => true],
                ])->textInput(['placeholder' => 'Введите название']); ?>
            </div>


            <div class="form-field">
                <label class="form-field__label">Категория</label>
                <?= $form->field($model, 'category_id', [
                    'template' => "{input}\n{error}",
                    'inputOptions' => ['class' => 'form-field__select'],
                ])->dropDownList(
                    ArrayHelper::map(
                        Category::find()
                            ->where(['or', ['user_id' => 1], ['user_id' => Yii::$app->user->id]])
                            ->orderBy(['name' => SORT_ASC])
                            ->all(),
                        'id',
                        'name'
                    ),
                    ['prompt' => 'Без категории']
                ); ?>
            </div>


            <?= Html::submitButton('Сохранить изменения', ['class' => 'btn-save']) ?>


            <div class="image-meta">
                <div class="image-meta__row">
                    <span class="image-meta__label">Дата загрузки</span>
                    <span class="image-meta__value"><?= date('d.m.Y', $model->created_at) ?></span>
                </div>
                <div class="image-meta__row">
                    <span class="image-meta__label">Владелец</span>
                    <span class="image-meta__value"><?= Html::encode($model->user->name ?: $model->user->username) ?></span>
                </div>
            </div>


            <button type="button" class="btn-delete" id="open-delete-modal">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" style="display:inline; vertical-align:middle; margin-right:8px;">
                    <path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" stroke="#B4493E" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Удалить изображение
            </button>

        </div>
    </div>

    <?php ActiveForm::end(); ?>


    <div class="privacy-note">
        <svg width="15" height="15" viewBox="0 0 18 18" fill="none">
            <rect x="4" y="8" width="10" height="7" rx="1" stroke="#75817A" stroke-width="1.7"/>
            <path d="M6 8V6a3 3 0 0 1 6 0v2" stroke="#75817A" stroke-width="1.7"/>
        </svg>
        Доступно только вам
    </div>


    <div class="modal-overlay" id="deleteModal">
        <div class="modal modal--sm modal-delete">
            <button type="button" class="modal__close" onclick="closeModal('deleteModal')">
                <svg viewBox="0 0 20 20" fill="none">
                    <path d="M5 5l10 10M15 5L5 15" stroke="#75817A" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
            </button>

            <div class="modal__body">
                <div class="delete-icon-bg">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" stroke="#B4493E" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3 class="modal__title">Удалить изображение?</h3>
                <p class="modal__subtitle">Изображение исчезнет из вашей галереи. Это действие нельзя отменить.</p>

                <div class="delete-preview">
                    <div class="delete-preview__img" style="background-image: url('<?= Html::encode($model->getImageUrl()) ?>');"></div>
                    <div>
                        <p class="delete-preview__title"><?= Html::encode($model->title) ?></p>
                        <p class="delete-preview__meta">
                            <?= $model->category ? Html::encode($model->category->name) : 'Без категории' ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="modal__footer">
                <button type="button" class="btn-modal btn-modal--cancel btn-modal--wide" onclick="closeModal('deleteModal')">Оставить</button>
                <?= Html::a('Удалить', ['image/delete', 'id' => $model->id], [
                    'class' => 'btn-modal btn-modal--danger btn-modal--wide',
                    'data' => ['method' => 'post'],
                ]) ?>
            </div>
        </div>
    </div>

</div>
