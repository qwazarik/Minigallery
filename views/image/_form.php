<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use app\models\Category;
use yii\helpers\ArrayHelper;

/** @var yii\web\View $this */
/** @var app\models\Image $model */
/** @var yii\widgets\ActiveForm $form */
?>

<?php $form = ActiveForm::begin([
    'options' => ['enctype' => 'multipart/form-data', 'id' => 'upload-form'],
    'fieldConfig' => [
        'template' => "{label}\n{input}\n{error}",
        'labelOptions' => ['class' => 'form-field__label'],
        'inputOptions' => ['class' => 'form-field__input'],
        'errorOptions' => ['class' => 'auth-error'],
    ],
]); ?>


    <label class="drop-zone" id="drop-zone" style="margin-bottom: 24px; display: flex;">
        <input type="file" name="Image[file]" id="image-file-input" accept="image/jpeg,image/png,image/webp,image/gif">
        <div class="drop-zone__icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M12 16V4M12 4l-4 4M12 4l4 4M4 16v4a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-4" stroke="#286551" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <p class="drop-zone__title">Перетащите изображение сюда</p>
        <p class="drop-zone__link">или выберите файл</p>
        <p class="drop-zone__hint">JPG, PNG или GIF · до 10 МБ</p>
    </label>


    <div class="selected-file" id="selected-file" style="display: none;">
        <div class="selected-file__preview" id="selected-file-preview"></div>
        <div class="selected-file__info">
            <p class="selected-file__name" id="selected-file-name"></p>
            <p class="selected-file__size" id="selected-file-size">Готово к загрузке</p>
        </div>
        <svg class="selected-file__check" viewBox="0 0 20 20" fill="none">
            <path d="M4 10l4 4 8-8" stroke="#286551" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>

    <div class="modal__body" style="padding: 24px 0 0;">
        <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'placeholder' => 'Например: Тишина у озера']) ?>

        <?= $form->field($model, 'category_id')->dropDownList(
            ArrayHelper::map(
                    Category::find()
                        ->where(['or', ['user_id' => 1], ['user_id' => Yii::$app->user->id]])
                        ->orderBy(['name' => SORT_ASC])
                        ->all(),
                'id', 'name'
            ),
            ['prompt' => 'Без категории', 'class' => 'form-field__select']
        ) ?>

    </div>

    <div class="modal__footer" style="padding: 24px 0 0; border-top: 1px solid #E5E9E3; margin-top: 24px; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 8px; font-size: 11px; color: #75817A;">
            <svg width="15" height="15" viewBox="0 0 18 18" fill="none">
                <rect x="4" y="8" width="10" height="7" rx="1" stroke="#75817A" stroke-width="1.7"/>
                <path d="M6 8V6a3 3 0 0 1 6 0v2" stroke="#75817A" stroke-width="1.7"/>
            </svg>
            Видно только вам
        </div>
        <div style="display: flex; gap: 12px;">
            <button type="button" class="btn-modal btn-modal--cancel" onclick="window.location.href='<?= \yii\helpers\Url::to(['site/index']) ?>'">Отмена</button>
            <?= Html::submitButton('Загрузить', ['class' => 'btn-modal btn-modal--primary']) ?>
        </div>
    </div>

<?php ActiveForm::end(); ?>
