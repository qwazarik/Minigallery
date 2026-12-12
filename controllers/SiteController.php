<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use app\models\ContactForm;
use app\models\LoginForm;
use yii\captcha\CaptchaAction;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\base\Security;
use yii\mail\MailerInterface;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;
use app\models\SignupForm;

class SiteController extends Controller
{

    public function actionSignup()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['site/index']);
        }

        $this->layout = 'auth';
        $model = new SignupForm();

        if ($model->load(Yii::$app->request->post()) && ($user = $model->signup())) {
            Yii::$app->user->login($user);
            return $this->redirect(['site/index']);
        }

        return $this->render('signup', ['model' => $model]);
    }


    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
            'captcha' => [
                'class' => CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
                'transparent' => true,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        $request = Yii::$app->request;
        $categoryId = $request->get('category');
        $q = trim((string)$request->get('q', ''));
        $sort = $request->get('sort', 'new');

        $query = \app\models\Image::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->orderBy(['created_at' => SORT_DESC]);

        
        if ($categoryId !== null && $categoryId !== '') {
            $query->andWhere(['category_id' => (int)$categoryId]);
        }

        
        if ($q !== '') {
            $query->andWhere(['like', 'title', $q]);
        }

        
        if ($sort === 'old') {
            $query->orderBy(['created_at' => SORT_ASC]);
        } else {
            $query->orderBy(['created_at' => SORT_DESC]);
        }

        $images = $query->all();

        
        $activeCategoryName = null;
        if ($categoryId !== null && $categoryId !== '') {
            $cat = \app\models\Category::findOne((int)$categoryId);
            if ($cat) $activeCategoryName = $cat->name;
        }

        return $this->render('index', [
            'images' => $images,
            'activeCategoryName' => $activeCategoryName,
            'q' => $q,
            'sort' => $sort,
        ]);
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['site/index']);
        }

        $this->layout = 'auth';
        $model = new LoginForm();

        if ($model->load(Yii::$app->request->post())) {
            if ($model->login()) {
                return $this->redirect(['site/index']);
            }
            // сюда попадаем, если логин не удался — форма перерисуется с ошибками
            Yii::error('LOGIN: не удался, ошибки=' . print_r($model->getErrors(), true), 'auth');
        }

        return $this->render('login', ['model' => $model]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->redirect(['site/login']);
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact(): Response|string
    {
        $model = new ContactForm();

        $contact = $model->load($this->request->post()) && $model->contact(
            $this->mailer,
            Yii::$app->params['adminEmail'],
            Yii::$app->params['senderEmail'],
            Yii::$app->params['senderName'],
        );

        if ($contact) {
            Yii::$app->session->setFlash(
                'success',
                'Thank you for contacting us. We will respond to you as soon as possible.',
            );

            return $this->refresh();
        }

        return $this->render('contact', ['model' => $model]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout(): string
    {
        return $this->render('about');
    }

    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        if (!Yii::$app->user->isGuest) {
            $userId = Yii::$app->user->id;

            
            $categories = \app\models\Category::find()
                ->where(['or', ['user_id' => 1], ['user_id' => $userId]])
                ->orderBy(['name' => SORT_ASC])
                ->all();

            
            $counts = (new \yii\db\Query())
                ->select(['category_id', 'cnt' => 'COUNT(*)'])
                ->from('image')
                ->where(['user_id' => $userId])
                ->groupBy('category_id')
                ->indexBy('category_id')
                ->all();

            $totalCount = \app\models\Image::find()->where(['user_id' => $userId])->count();

           
            $sidebarCategories = [];
            foreach ($categories as $cat) {
                $sidebarCategories[] = [
                    'id' => $cat->id,
                    'name' => $cat->name,
                    'count' => $counts[$cat->id]['cnt'] ?? 0,
                ];
            }

            $this->view->params['sidebarCategories'] = $sidebarCategories;
            $this->view->params['sidebarTotal'] = $totalCount;
            $this->view->params['activeCategory'] = Yii::$app->request->get('category');
        }

        return true;
    }
}
