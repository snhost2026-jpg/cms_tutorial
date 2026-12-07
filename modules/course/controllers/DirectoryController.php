<?php

namespace app\modules\course\controllers;

use Yii;
use app\components\AccessHelper;
use app\modules\course\models\CourseRecord;
use app\modules\course\models\Batch;
use app\modules\course\models\Course;
use app\modules\course\models\CourseDirectorySearch;
use app\modules\course\models\Section;
use app\modules\course\models\Subject;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\data\ActiveDataProvider;
use yii\data\ArrayDataProvider;

class DirectoryController extends Controller
{
    private $_entities = [
        'courses' => [
            'label' => 'Courses',
            'singular' => 'Course',
            'class' => Course::class,
            'fields' => [
                'name' => ['type' => 'text'],
                'code' => ['type' => 'text'],
                'description' => ['type' => 'textarea'],
                'fee_amount' => ['type' => 'number'],
                'active' => ['type' => 'checkbox'],
            ],
        ],
        'batches' => [
            'label' => 'Batches',
            'singular' => 'Batch',
            'class' => Batch::class,
            'fields' => [
                'course_id' => ['type' => 'select', 'relation' => 'course', 'label' => 'Course', 'model' => Course::class],
                'name' => ['type' => 'text'],
                'start_date' => ['type' => 'date'],
                'end_date' => ['type' => 'date'],
                'capacity' => ['type' => 'number'],
            ],
        ],
        'sections' => [
            'label' => 'Sections',
            'singular' => 'Section',
            'class' => Section::class,
            'fields' => [
                'course_id' => ['type' => 'select', 'relation' => 'course', 'label' => 'Course', 'model' => Course::class],
                'batch_id' => [
                    'type' => 'select',
                    'relation' => 'batch',
                    'label' => 'Batch',
                    'model' => Batch::class,
                    'optionData' => ['data-course-id' => 'course_id'],
                ],
                'name' => ['type' => 'text'],
            ],
        ],
        'subjects' => [
            'label' => 'Subjects',
            'singular' => 'Subject',
            'class' => Subject::class,
            'fields' => [
                'course_id' => ['type' => 'select', 'relation' => 'course', 'label' => 'Course', 'model' => Course::class],
                'name' => ['type' => 'text'],
                'code' => ['type' => 'text'],
            ],
        ],
    ];

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'records', 'view', 'create', 'update', 'delete'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function beforeAction($action)
    {
        if (
            !Yii::$app->user->isGuest
            && !Yii::$app->user->can('SuperAdmin')
            && !Yii::$app->user->can('admin')
            && !Yii::$app->user->can('manageCourse')
            && !Yii::$app->user->can('manageAcademic')
            && !Yii::$app->user->can('manageRbac')
            && !AccessHelper::checkRoute('/' . $action->getUniqueId())
            && !AccessHelper::checkRoute('/course/*')
            && !AccessHelper::checkRoute('/course/directory/*')
            && !AccessHelper::checkRoute('/academic/directory/*')
        ) {
            throw new ForbiddenHttpException('You are not allowed to access course management.');
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        $rows = [];
        foreach ($this->_entities as $key => $definition) {
            $modelClass = $definition['class'];
            $count = 0;
            try {
                $count = (int) $modelClass::find()->count();
            } catch (\Throwable $e) {
                $count = 0;
            }

            $rows[] = [
                'key' => $key,
                'label' => $definition['label'],
                'singular' => $definition['singular'],
                'description' => 'Browse and manage ' . strtolower($definition['label']) . '.',
                'count' => $count,
            ];
        }

        $dataProvider = new ArrayDataProvider([
            'allModels' => $rows,
            'key' => 'key',
            'pagination' => false,
        ]);

        return $this->render('index', [
            'entities' => $this->_entities,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionRecords($entity)
    {
        $definition = $this->getEntity($entity);
        $searchModel = new CourseDirectorySearch();
        $dataProvider = $searchModel->search($entity, $definition, Yii::$app->request->queryParams, 20);

        $filterLists = [
            'course' => isset($definition['fields']['course_id'])
                ? ArrayHelper::map(Course::find()->orderBy(['name' => SORT_ASC])->all(), 'id', 'name')
                : [],
            'batch' => isset($definition['fields']['batch_id'])
                ? ArrayHelper::map(Batch::find()->orderBy(['name' => SORT_ASC])->all(), 'id', 'name')
                : [],
        ];

        return $this->render('records', [
            'entity' => $entity,
            'definition' => $definition,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'filterLists' => $filterLists,
        ]);
    }

    public function actionView($entity, $id)
    {
        $definition = $this->getEntity($entity);
        $model = $this->findRecord($definition['class'], $id);

        return $this->render('view', [
            'entity' => $entity,
            'definition' => $definition,
            'model' => $model,
        ]);
    }

    public function actionCreate($entity)
    {
        $definition = $this->getEntity($entity);
        $modelClass = $definition['class'];
        $model = new $modelClass();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', $definition['singular'] . ' created successfully.');
            return $this->redirect(['records', 'entity' => $entity]);
        }

        return $this->render('form', [
            'entity' => $entity,
            'definition' => $definition,
            'model' => $model,
            'fieldOptions' => $this->fieldOptions($definition),
        ]);
    }

    public function actionUpdate($entity, $id)
    {
        $definition = $this->getEntity($entity);
        $model = $this->findRecord($definition['class'], $id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', $definition['singular'] . ' updated successfully.');
            return $this->redirect(['records', 'entity' => $entity]);
        }

        return $this->render('form', [
            'entity' => $entity,
            'definition' => $definition,
            'model' => $model,
            'fieldOptions' => $this->fieldOptions($definition),
        ]);
    }

    public function actionDelete($entity, $id)
    {
        $definition = $this->getEntity($entity);
        $this->findRecord($definition['class'], $id)->delete();
        Yii::$app->session->setFlash('success', $definition['singular'] . ' deleted successfully.');

        return $this->redirect(['records', 'entity' => $entity]);
    }

    private function getEntity($entity)
    {
        if (!isset($this->_entities[$entity])) {
            throw new NotFoundHttpException('Course section not found.');
        }

        return $this->_entities[$entity];
    }

    /**
     * @param class-string<CourseRecord> $modelClass
     * @param int|string $id
     */
    private function findRecord($modelClass, $id)
    {
        $model = $modelClass::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Academic record not found.');
        }

        return $model;
    }

    private function fieldOptions(array $definition)
    {
        $options = [];
        $optionAttributes = [];

        foreach ($definition['fields'] as $attribute => $field) {
            if ($field['type'] !== 'select') {
                continue;
            }

            $relatedClass = $field['model'];
            $columns = ['id', 'name'];
            foreach ($field['optionData'] ?? [] as $column) {
                $columns[] = $column;
            }
            $items = $relatedClass::find()
                ->select($columns)
                ->orderBy(['name' => SORT_ASC])
                ->asArray()
                ->all();

            foreach ($items as $item) {
                $options[$attribute][$item['id']] = $item['name'];
                foreach ($field['optionData'] ?? [] as $htmlAttribute => $column) {
                    $optionAttributes[$attribute][$item['id']][$htmlAttribute] = $item[$column];
                }
            }
        }

        return [
            'options' => $options,
            'optionAttributes' => $optionAttributes,
        ];
    }
}
