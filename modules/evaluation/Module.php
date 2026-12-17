<?php

declare(strict_types=1);

namespace app\modules\evaluation;

use app\modules\course\models\Batch;
use app\modules\course\models\Course;
use app\modules\course\models\Section;
use app\modules\course\models\Subject;
use app\modules\employee\models\Employee;
use app\modules\employee\models\EmployeeInfo;
use yii\helpers\ArrayHelper;

class Module extends \yii\base\Module
{
    public $controllerNamespace = 'app\modules\evaluation\controllers';
    public $defaultRoute = 'paper/index';

    /** @var int Default pagination size */
    public $pageSize = 20;

    /**
     * Resolves Course, Batch, Section, and Subject lists plus metadata for dependent dropdowns.
     *
     * @return array<string, mixed>
     */
    public function resolveAcademicLists(): array
    {
        $lists = [
            'course' => [],
            'batch' => [],
            'section' => [],
            'subject' => [],
            'batchCourseMap' => [],
            'subjectCourseMap' => [],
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
                $batches = Batch::find()->orderBy(['name' => SORT_ASC])->all();
                $lists['batch'] = ArrayHelper::map($batches, 'id', 'name');
                foreach ($batches as $b) {
                    $lists['batchCourseMap'][(int) $b->id] = (int) $b->course_id;
                }
            }
            if (class_exists(Section::class)) {
                $lists['section'] = ArrayHelper::map(
                    Section::find()->orderBy(['name' => SORT_ASC])->all(),
                    'id',
                    'name'
                );
            }
            if (class_exists(Subject::class)) {
                $subjects = Subject::find()->orderBy(['name' => SORT_ASC])->all();
                foreach ($subjects as $s) {
                    $lists['subject'][(int) $s->id] = $s->code ? ($s->name . ' (' . $s->code . ')') : $s->name;
                    $lists['subjectCourseMap'][(int) $s->id] = (int) $s->course_id;
                }
            }
        } catch (\Throwable $e) {
            // Gracefully fall back if tables are not yet available
        }

        return $lists;
    }

    /**
     * Returns active teaching-staff user IDs mapped to display labels: [user_id => "Name (EMP_CODE)"].
     *
     * @return array<int, string>
     */
    public function resolveTeachingStaffList(): array
    {
        $out = [];
        try {
            $employees = Employee::find()
                ->alias('e')
                ->innerJoinWith('info i')
                ->where([
                    'e.is_status' => Employee::STATUS_ACTIVE,
                    'i.employee_type' => EmployeeInfo::TYPE_TEACHING,
                ])
                ->andWhere(['not', ['e.emp_master_user_id' => null]])
                ->orderBy(['i.emp_first_name' => SORT_ASC, 'i.emp_last_name' => SORT_ASC])
                ->all();

            foreach ($employees as $emp) {
                $uid = (int) $emp->emp_master_user_id;
                if ($uid <= 0) {
                    continue;
                }
                $info = $emp->info;
                $name = $info ? trim($info->fullName) : ('Employee #' . $emp->emp_master_id);
                if ($info && !empty($info->employee_code)) {
                    $name .= ' (' . $info->employee_code . ')';
                }
                $out[$uid] = $name;
            }
        } catch (\Throwable $e) {
            // Gracefully fall back
        }

        return $out;
    }
}
