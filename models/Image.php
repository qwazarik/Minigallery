<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "image".
 *
 * @property int $id
 * @property int $user_id
 * @property int|null $category_id
 * @property string $title
 * @property string $filename
 * @property int $is_public
 * @property int $created_at
 *
 * @property Category $category
 * @property User $user
 *
 *
 */
class Image extends \yii\db\ActiveRecord
{
    public $file;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'image';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'title', 'created_at'], 'required'],
            [['user_id', 'category_id', 'created_at'], 'integer'],
            [['title', 'filename'], 'string', 'max' => 255],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => Category::class, 'targetAttribute' => ['category_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],


            [['file'], 'file', 'skipOnEmpty' => false, 'extensions' => 'png, jpg, jpeg, webp, gif', 'maxSize' => 10 * 1024 * 1024, 'checkExtensionByMimeType' => false],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'Пользователь',
            'category_id' => 'Категория',
            'title' => 'Название',
            'filename' => 'Имя файла',
            'created_at' => 'Дата загрузки',
            'file' => 'Изображение',
        ];
    }

    /**
     * Gets query for [[Category]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function upload()
    {
        if ($this->file) {

            $filename = \Yii::$app->security->generateRandomString(16) . '.' . $this->file->extension;
            $path = \Yii::getAlias('@webroot/uploads/') . $filename;


            if (!is_dir(dirname($path))) {
                mkdir(dirname($path), 0777, true);
            }

            if ($this->file->saveAs($path)) {
                $this->filename = $filename;
                return true;
            }
        }
        return false;
    }

    public function getImageUrl()
    {
        return \Yii::getAlias('@web/uploads/') . $this->filename;
    }

}
