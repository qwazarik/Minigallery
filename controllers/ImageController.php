<?php

namespace app\controllers;

use app\models\Image;
use app\models\ImageSearch;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use yii\web\ForbiddenHttpException;

/**
 * ImageController implements the CRUD actions for Image model.
 */
class ImageController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Image models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new ImageSearch();
        $searchModel->user_id = Yii::$app->user->id; // только свои
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Image model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);

    
        if ($model->user_id !== Yii::$app->user->id) {
            throw new ForbiddenHttpException('Это изображение принадлежит другому пользователю.');
        }

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Creates a new Image model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Image();

        if ($model->load(Yii::$app->request->post())) {
            $model->file = UploadedFile::getInstance($model, 'file');
            $model->user_id = Yii::$app->user->id;
            $model->created_at = time();
            

            
            if ($model->validate()) {
                if ($model->upload()) {
                    $model->file = null;
                    if ($model->save(false)) {
                        return $this->redirect(['view', 'id' => $model->id]);
                    }
                }
            } else {
                
                Yii::error('Ошибка загрузки: ' . print_r($model->getErrors(), true), 'image');
            }   

        }

        return $this->render('create', ['model' => $model]);
    }

    /**
     * Updates an existing Image model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        
        if ($model->load(Yii::$app->request->post())) {
            $newFile = UploadedFile::getInstance($model, 'file');
            if ($newFile) {
                $model->file = $newFile;
                
                if ($model->validate()) {
                    $model->upload();
                    $model->file = null; 
                }
            }

            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Image model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        
    
        if ($model->user_id !== Yii::$app->user->id) {
            throw new ForbiddenHttpException('Это изображение принадлежит другому пользователю.');
        }

        $model->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Image model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Image the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        $model = Image::findOne($id);

        if ($model === null) {
            throw new NotFoundHttpException('Изображение не найдено.');
        }

    
        if ($model->user_id !== Yii::$app->user->id) {
            throw new ForbiddenHttpException('Это изображение принадлежит другому пользователю.');
        }

        return $model;
    }

}
