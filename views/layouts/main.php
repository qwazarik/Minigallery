<?php
use yii\helpers\Html;
use yii\helpers\Url;

$this->beginPage();
?>
    <!DOCTYPE html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= Html::encode($this->title) ?></title>
        <?= Html::csrfMetaTags() ?>

        <!-- Стили -->
        <?= Html::cssFile('@web/css/main.css') ?>
        <?= Html::cssFile('@web/css/crud.css') ?>
        <?= Html::cssFile('@web/css/image-page.css') ?>
        <?= Html::cssFile('@web/css/modal.css') ?>
        <?= Html::cssFile('@web/css/sort.css') ?>
        <?= Html::cssFile('@web/css/dropdown.css') ?>
        <?= Html::cssFile('@web/css/forms.css') ?>

        <?php $this->head() ?>
    </head>
    <body>
    <?php $this->beginBody() ?>

    <header class="app-header">
        <div class="app-header__brand">
            <a href="/" class="logo">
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
            <span class="app-header__tagline">Личное пространство для ваших кадров</span>
        </div>

        <div class="app-header__user">
            <?php if (Yii::$app->user->isGuest): ?>
                <a href="<?= Url::to(['site/login']) ?>" class="user__login">Войти</a>
                <a href="<?= Url::to(['site/signup']) ?>" class="user__signup">Зарегистрироваться</a>
            <?php else: ?>
                <?php $user = Yii::$app->user->identity; ?>
                <span class="user__name"><?= Html::encode($user->name ?: $user->username) ?></span>
                <?= Html::beginForm(['/site/logout'], 'post', ['class' => 'logout-form']) ?>
                <button type="submit" class="user__logout">
                    <svg class="icon icon--logout" viewBox="0 0 18 18" fill="none">
                        <path d="M7 3H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h3M11 12l3-3-3-3M14 9H7"
                              stroke="#75817A" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Выйти</span>
                </button>
                <?= Html::endForm() ?>
            <?php endif; ?>
        </div>
    </header>

    <div class="app-body">

        <aside class="sidebar">
            <div class="sidebar__section sidebar__section--library">
                <div class="sidebar__label">БИБЛИОТЕКА</div>
                <?php $activeCategory = $this->params['activeCategory'] ?? null; ?>
                <a href="<?= Url::to(['site/index']) ?>"
                   class="sidebar__item <?= $activeCategory === null ? 'sidebar__item--active' : '' ?>">
                    <svg class="icon" viewBox="0 0 20 20" fill="none">
                        <rect x="2" y="2" width="6" height="6" stroke="<?= $activeCategory === null ? '#286551' : '#75817A' ?>" stroke-width="1.7"/>
                        <rect x="12" y="2" width="6" height="6" stroke="<?= $activeCategory === null ? '#286551' : '#75817A' ?>" stroke-width="1.7"/>
                        <rect x="2" y="12" width="6" height="6" stroke="<?= $activeCategory === null ? '#286551' : '#75817A' ?>" stroke-width="1.7"/>
                        <rect x="12" y="12" width="6" height="6" stroke="<?= $activeCategory === null ? '#286551' : '#75817A' ?>" stroke-width="1.7"/>
                    </svg>
                    <span class="sidebar__item-text">Все изображения</span>
                    <span class="sidebar__item-count"><?= $this->params['sidebarTotal'] ?? 0 ?></span>
                </a>
            </div>

            <div class="sidebar__section sidebar__section--categories">
                <div class="sidebar__label-row">
                    <span class="sidebar__label">КАТЕГОРИИ</span>
                </div>

                <?php if (!empty($this->params['sidebarCategories'])): ?>
                    <?php foreach ($this->params['sidebarCategories'] as $cat): ?>
                        <?php
                        $isActive = (string)$activeCategory === (string)$cat['id'];
                        $strokeColor = $isActive ? '#286551' : '#75817A';
                        ?>
                        <a href="<?= Url::to(['site/index', 'category' => $cat['id']]) ?>"
                           class="sidebar__item <?= $isActive ? 'sidebar__item--active' : '' ?>">
                            <svg class="icon" viewBox="0 0 20 20" fill="none">
                                <path d="M2 5a1 1 0 0 1 1-1h4l2 2h8a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V5Z"
                                      stroke="<?= $strokeColor ?>" stroke-width="1.7"/>
                            </svg>
                            <span class="sidebar__item-text"><?= Html::encode($cat['name']) ?></span>
                            <span class="sidebar__item-count"><?= $cat['count'] ?></span>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="font-size: 12px; color: #75817A; padding: 0 12px;">Категорий пока нет</p>
                <?php endif; ?>

                <button type="button" class="sidebar__new-category" onclick="openCategoryModal()">
                    <svg class="icon" viewBox="0 0 18 18" fill="none">
                        <path d="M9 3v12M3 9h12" stroke="#286551" stroke-width="1.7" stroke-linecap="round"/>
                    </svg>
                    <span>Новая категория</span>
                </button>
            </div>

            <div class="sidebar__notice">
                <div class="sidebar__notice-head">
                    <svg class="icon" viewBox="0 0 18 18" fill="none">
                        <rect x="4" y="8" width="10" height="7" rx="1" stroke="#286551" stroke-width="1.7"/>
                        <path d="M6 8V6a3 3 0 0 1 6 0v2" stroke="#286551" stroke-width="1.7"/>
                    </svg>
                    <span>Только для вас</span>
                </div>
                <p>Изображения и категории видны только вам.</p>
            </div>

            <div class="sidebar__footer">Mini Gallery © 2026</div>
        </aside>


        <main class="app-main">

            <?php if (Yii::$app->session->hasFlash('success')): ?>
                <div class="alert alert-success" style="background: #EAF1EB; color: #286551; padding: 12px 20px; border-radius: 8px; margin: 20px 44px 0;">
                    <?= Yii::$app->session->getFlash('success') ?>
                </div>
            <?php endif; ?>
            <?php if (Yii::$app->session->hasFlash('error')): ?>
                <div class="alert alert-error" style="background: #FAEDE9; color: #B4493E; padding: 12px 20px; border-radius: 8px; margin: 20px 44px 0;">
                    <?= Yii::$app->session->getFlash('error') ?>
                </div>
            <?php endif; ?>

            <?= $content ?>
        </main>
    </div>

    <footer class="app-footer">
        <span>Все ваши моменты — в одном месте.</span>
        <span class="app-footer__note">
        <svg class="icon" viewBox="0 0 15 15" fill="none">
            <rect x="3" y="7" width="9" height="6" rx="1" stroke="#75817A" stroke-width="1.7"/>
            <path d="M5 7V5a2.5 2.5 0 0 1 5 0v2" stroke="#75817A" stroke-width="1.7"/>
        </svg>
        Личная галерея
    </span>
    </footer>


    <div class="modal-overlay" id="categoryModal">
        <div class="modal modal--sm">
            <button type="button" class="modal__close" onclick="closeModal('categoryModal')">
                <svg viewBox="0 0 20 20" fill="none">
                    <path d="M5 5l10 10M15 5L5 15" stroke="#75817A" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
            </button>

            <div class="modal__header">
                <h2 class="modal__title">Новая категория</h2>
                <p class="modal__subtitle">Организуйте изображения по-своему.</p>
            </div>


            <form action="<?= Url::to(['category/create']) ?>" method="post" id="category-form">
                <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->csrfToken) ?>

                <div class="modal__body">
                    <div class="form-field">
                        <label class="form-field__label">Название категории</label>
                        <input type="text" name="name" id="new-category-name" class="form-field__input" placeholder="Например: Путешествия" maxlength="40" required>
                        <p class="form-field__hint">До 40 символов. Название должно быть уникальным.</p>
                    </div>
                </div>

                <div class="modal__footer">
                    <button type="button" class="btn-modal btn-modal--cancel" onclick="closeModal('categoryModal')">Отмена</button>
                    <button type="submit" class="btn-modal btn-modal--primary">Создать категорию</button>
                </div>
            </form>
        </div>
    </div>


    <?= Html::jsFile('@web/js/modal.js') ?>


    <script>
        function openCategoryModal() {
            const modal = document.getElementById('categoryModal');
            if (modal) {
                modal.classList.add('active');
                const input = document.getElementById('new-category-name');
                if (input) {
                    input.value = '';
                    setTimeout(() => input.focus(), 100);
                }
            }
        }
    </script>

    <?php $this->endBody() ?>
    </body>
    </html>
<?php $this->endPage() ?>
