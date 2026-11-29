<?php

namespace app\modules\admission;

use app\modules\course\models\Batch;
use app\modules\course\models\Course;
use app\modules\course\models\Section;
use yii\helpers\ArrayHelper;

class Module extends \yii\base\Module
{
    public $controllerNamespace = 'app\modules\admission\controllers';
    public $defaultRoute = 'application/index';

    /** @var int Rows per page in enquiry/application listings */
    public $pageSize = 20;

    /**
     * Resolves Course, Batch, and Section dropdown options from the course module.
     *
     * @return array<string, array<int, string>>
     */
    public function resolveAcademicLists(): array
    {
        $lists = [
            'course' => [],
            'batch' => [],
            'section' => [],
        ];

        try {
            if (class_exists(Course::class)) {
                $lists['course'] = ArrayHelper::map(
                    Course::find()->orderBy(['name' => SORT_ASC])->all(),
                    'id',
                    'name'
                );
            }
            if (class_exists(Batch::class)) {
                $lists['batch'] = ArrayHelper::map(
                    Batch::find()->orderBy(['name' => SORT_ASC])->all(),
                    'id',
                    'name'
                );
            }
            if (class_exists(Section::class)) {
                $lists['section'] = ArrayHelper::map(
                    Section::find()->orderBy(['name' => SORT_ASC])->all(),
                    'id',
                    'name'
                );
            }
        } catch (\Throwable $e) {
            // Fall back cleanly if course tables are not yet migrated
        }

        return $lists;
    }
}
