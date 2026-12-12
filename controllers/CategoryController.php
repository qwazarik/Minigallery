<?php

namespace app\controllers;

use Yii;
use app\models\Category;
use yii\web\Controller;

class CategoryController extends Controller
{
    public function actionCreate()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        if (Yii::$app->request->isPost) {
            $name = trim(Yii::$app->request->post('name'));

            if (empty($name) || mb_strlen($name) > 40) {
                Yii::$app->session->setFlash('error', 'Название должно быть от 1 до 40 символов.');
                return $this->redirect(Yii::$app->request->referrer ?: ['site/index']);
            }

            $exists = Category::find()
                ->where(['name' => $name])
                ->andWhere(['or', ['user_id' => 1], ['user_id' => Yii::$app->user->id]])
                ->exists();

            if ($exists) {
                Yii::$app->session->setFlash('error', 'Такая категория уже существует.');
                return $this->redirect(Yii::$app->request->referrer ?: ['site/index']);
            }

            $model = new Category();
            $model->name = $name;
            $model->user_id = Yii::$app->user->id;
            $model->created_at = time();

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Категория успешно создана!');
            } else {
                Yii::$app->session->setFlash('error', 'Ошибка при сохранении.');
            }
        }

        return $this->redirect(Yii::$app->request->referrer ?: ['site/index']);
    }
}
