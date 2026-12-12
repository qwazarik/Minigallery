<?php

use yii\helpers\Html;

$this->title = 'Моя галерея — mini gallery';
?>

<section class="gallery">
    <div class="gallery__head">
        <div class="gallery__intro">
            <div class="gallery__eyebrow">ВАША ЛИЧНАЯ КОЛЛЕКЦИЯ</div>
            <h1 class="gallery__title">Моя галерея</h1>
            <p class="gallery__subtitle">Сохраняйте то, что вдохновляет.</p>
        </div>

        <a href="<?= \yii\helpers\Url::to(['image/create']) ?>" class="btn btn--primary gallery__upload">
            <svg class="icon" viewBox="0 0 20 20" fill="none">
                <path d="M10 4v12M4 10h12" stroke="#fff" stroke-width="1.7" stroke-linecap="round"/>
            </svg>
            <span>Загрузить изображение</span>
        </a>
    </div>


    <div class="gallery__toolbar">

        <form method="get" action="<?= \yii\helpers\Url::to(['site/index']) ?>" class="field field--search">
            <?php if (!empty(Yii::$app->request->get('category'))): ?>
                <input type="hidden" name="category" value="<?= \yii\helpers\Html::encode(Yii::$app->request->get('category')) ?>">
            <?php endif; ?>
            <?php if (!empty($sort) && $sort !== 'new'): ?>
                <input type="hidden" name="sort" value="<?= \yii\helpers\Html::encode($sort) ?>">
            <?php endif; ?>
            <svg class="field__icon" viewBox="0 0 20 20" fill="none">
                <circle cx="9" cy="9" r="6" stroke="#75817A" stroke-width="1.7"/>
                <path d="M14 14l3 3" stroke="#75817A" stroke-width="1.7" stroke-linecap="round"/>
            </svg>
            <input type="text" name="q" class="field__input" placeholder="Поиск по названию" value="<?= \yii\helpers\Html::encode($q) ?>">
        </form>


        <form method="get" action="<?= \yii\helpers\Url::to(['site/index']) ?>" style="display: contents;">
            <?php if (!empty(Yii::$app->request->get('category'))): ?>
                <input type="hidden" name="category" value="<?= \yii\helpers\Html::encode(Yii::$app->request->get('category')) ?>">
            <?php endif; ?>
            <?php if (!empty($q)): ?>
                <input type="hidden" name="q" value="<?= \yii\helpers\Html::encode($q) ?>">
            <?php endif; ?>

            <select name="sort" onchange="this.form.submit()" class="sort-select">
                <option value="new" <?= $sort === 'new' ? 'selected' : '' ?>>Сначала новые</option>
                <option value="old" <?= $sort === 'old' ? 'selected' : '' ?>>Сначала старые</option>
            </select>
        </form>

    </div>

    <?php
    $n = count($images);
    $n10 = $n % 10;
    $n100 = $n % 100;
    if ($n10 === 1 && $n100 !== 11) $word = 'изображение';
    elseif ($n10 >= 2 && $n10 <= 4 && ($n100 < 10 || $n100 >= 20)) $word = 'изображения';
    else $word = 'изображений';
    ?>
    <div class="gallery__count"><?= $n ?> <?= $word ?></div>


    <div class="cards">
        <?php if (empty($images)): ?>
            <p style="color: #75817A; grid-column: 1 / -1;">У вас пока нет изображений. Нажмите «Загрузить изображение», чтобы добавить первое!</p>
        <?php else: ?>
            <?php foreach ($images as $i => $image): ?>
                <article class="card">
                    <a href="<?= \yii\helpers\Url::to(['image/view', 'id' => $image->id]) ?>" style="display:block;">
                        <div class="card__photo" style="background-image: url('<?= Html::encode($image->getImageUrl()) ?>');"></div>
                    </a>
                    <div class="card__body">

                        <div class="card__row">
                            <h3 class="card__title"><?= Html::encode($image->title) ?></h3>

                            <div class="card__menu-wrapper">
                                <button type="button" class="card__menu" onclick="toggleMenu(event)">
                                    <svg class="icon" viewBox="0 0 22 22" fill="none">
                                        <circle cx="5" cy="11" r="1.5" fill="#202D29"/>
                                        <circle cx="11" cy="11" r="1.5" fill="#202D29"/>
                                        <circle cx="17" cy="11" r="1.5" fill="#202D29"/>
                                    </svg>
                                </button>

                                <div class="card-dropdown">
                                    <a href="<?= \yii\helpers\Url::to(['image/update', 'id' => $image->id]) ?>" class="card-dropdown__item">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                            <path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke="#75817A" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        Редактировать
                                    </a>

                                    <?= Html::beginForm(['image/delete', 'id' => $image->id], 'post', ['style' => 'display:contents;']) ?>
                                    <button type="submit" class="card-dropdown__item card-dropdown__item--danger" onclick="return confirm('Удалить это изображение?');">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                            <path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" stroke="#B4493E" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        Удалить
                                    </button>
                                    <?= Html::endForm() ?>
                                </div>
                            </div>
                        </div>


                        <div class="card__meta">
                            <span class="badge"><?= $image->category ? Html::encode($image->category->name) : 'Без категории' ?></span>

                            <span class="card__date-center">
                <?= date('d.m.Y', $image->created_at) ?>
            </span>

                            <span class="card__author">
                👤 <?= Html::encode($image->user->name ?: $image->user->username) ?>
            </span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>



