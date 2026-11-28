<?php

namespace app\modules\fees;

use Yii;
use app\modules\course\models\Batch;
use app\modules\course\models\Course;
use app\modules\fees\models\FeeHead;
use app\modules\fees\models\FeeStructure;
use app\modules\student\models\StuMaster;
use yii\db\Query;

class Module extends \yii\base\Module
{
    public $controllerNamespace = 'app\modules\fees\controllers';
    public $defaultRoute = 'default/index';

    /** @var string Prefix used when issuing confirmed payment receipts, e.g. SNX/2026-27/000001 */
    public $receiptPrefix = 'SNX';

    /** @var int Pagination page size */
    public $pageSize = 25;

    /**
     * Optional custom lookup lists or callables returning [id => label]
     * Keys: academic_session, branch, course, batch, student
     * @var array<string, array|callable>
     */
    public $lists = [];

    public function resolveLists(): array
    {
        return [
            'academic_session' => $this->resolveCustomOrTableList(
                'academic_session',
                ['academic_sessions', 'academic_session', 'coaching_academic_sessions', 'sessions'],
                ['id', 'academic_session_id', 'session_id'],
                ['name', 'session_name', 'title', 'academic_year', 'year', 'code']
            ),
            'branch' => $this->resolveCustomOrTableList(
                'branch',
                ['branches', 'branch', 'coaching_branches', 'centres'],
                ['id', 'branch_id'],
                ['name', 'branch_name', 'title', 'code']
            ),
            'course' => $this->resolveConfigured('course') ?? $this->defaultCourses(),
            'batch' => $this->resolveConfigured('batch') ?? $this->defaultBatches(),
            'student' => $this->resolveConfigured('student') ?? $this->defaultStudents(),
            'fee_head' => $this->defaultFeeHeads(),
            'fee_structure' => $this->defaultFeeStructures(),
        ];
    }

    public function resolvePlacementMeta(): array
    {
        $batchByCourse = [];
        $studentPlacement = [];
        $structureMeta = [];

        try {
            if (class_exists(Batch::class)) {
                foreach (Batch::find()->select(['id', 'course_id'])->asArray()->all() as $b) {
                    $batchByCourse[(int) $b['id']] = (int) $b['course_id'];
                }
            }
            if (class_exists(StuMaster::class)) {
                foreach (StuMaster::find()->with('info')->where(['is_status' => StuMaster::STATUS_ACTIVE])->all() as $stu) {
                    $studentPlacement[(int) $stu->stu_master_id] = [
                        'course_id' => $stu->stu_master_course_id ? (int) $stu->stu_master_course_id : null,
                        'batch_id' => $stu->stu_master_batch_id ? (int) $stu->stu_master_batch_id : null,
                    ];
                }
            }
            foreach (FeeStructure::find()->with(['activeItems.feeHead', 'activeTemplates'])->where(['status' => 1])->all() as $fs) {
                $structureMeta[(int) $fs->id] = [
                    'course_id' => (int) $fs->course_id,
                    'batch_id' => $fs->batch_id ? (int) $fs->batch_id : null,
                    'branch_id' => $fs->branch_id ? (int) $fs->branch_id : null,
                    'academic_session_id' => (int) $fs->academic_session_id,
                    'fee_model' => $fs->fee_model,
                    'one_time_total' => $fs->getOneTimeTotal(),
                    'monthly_total' => $fs->getMonthlyTotal(),
                    'template_total' => $fs->getTemplateTotal(),
                    'template_count' => count($fs->activeTemplates),
                ];
            }
        } catch (\Throwable $e) {
            // Gracefully degrade if tables are not yet migrated
        }

        return [
            'batchByCourse' => $batchByCourse,
            'studentPlacement' => $studentPlacement,
            'structureMeta' => $structureMeta,
        ];
    }

    private function resolveConfigured(string $key): ?array
    {
        if (!array_key_exists($key, $this->lists)) {
            return null;
        }
        $val = $this->lists[$key];
        $res = is_callable($val) ? call_user_func($val) : $val;
        return is_array($res) ? $res : [];
    }

    private function resolveCustomOrTableList(
        string $key,
        array $tables,
        array $pkCols,
        array $labelCols
    ): array {
        $configured = $this->resolveConfigured($key);
        if ($configured !== null) {
            return $configured;
        }

        try {
            $schema = Yii::$app->db->schema;
            foreach ($tables as $table) {
                $ts = $schema->getTableSchema($table);
                if ($ts === null) {
                    continue;
                }
                $pk = $ts->primaryKey[0] ?? null;
                if (!$pk) {
                    foreach ($pkCols as $c) {
                        if ($ts->getColumn($c) !== null) {
                            $pk = $c;
                            break;
                        }
                    }
                }
                if (!$pk) {
                    continue;
                }
                $lbl = null;
                foreach ($labelCols as $c) {
                    if ($ts->getColumn($c) !== null) {
                        $lbl = $c;
                        break;
                    }
                }
                $rows = (new Query())
                    ->select($lbl ? [$pk, $lbl] : [$pk])
                    ->from($table)
                    ->orderBy([$lbl ?: $pk => SORT_ASC])
                    ->all(Yii::$app->db);
                $out = [];
                foreach ($rows as $r) {
                    $out[$r[$pk]] = ($lbl && !empty($r[$lbl])) ? (string) $r[$lbl] : (ucfirst($key) . ' #' . $r[$pk]);
                }
                return $out;
            }
        } catch (\Throwable $e) {
        }

        return [];
    }

    private function defaultCourses(): array
    {
        if (!class_exists(Course::class)) {
            return [];
        }
        try {
            $out = [];
            foreach (Course::find()->orderBy(['name' => SORT_ASC])->all() as $c) {
                $out[(int) $c->id] = $c->name . ($c->code ? " ({$c->code})" : '');
            }
            return $out;
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function defaultBatches(): array
    {
        if (!class_exists(Batch::class)) {
            return [];
        }
        try {
            $out = [];
            foreach (Batch::find()->with('course')->orderBy(['name' => SORT_ASC])->all() as $b) {
                $out[(int) $b->id] = $b->name . ($b->course ? " ({$b->course->name})" : '');
            }
            return $out;
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function defaultStudents(): array
    {
        if (!class_exists(StuMaster::class)) {
            return [];
        }
        try {
            $out = [];
            $students = StuMaster::find()
                ->joinWith('info')
                ->where(['stu_master.is_status' => StuMaster::STATUS_ACTIVE])
                ->orderBy(['stu_info.stu_first_name' => SORT_ASC, 'stu_master.stu_master_id' => SORT_ASC])
                ->all();
            foreach ($students as $s) {
                $name = $s->info ? $s->info->fullName : ('Student #' . $s->stu_master_id);
                $reg = ($s->info && $s->info->stu_unique_id) ? $s->info->stu_unique_id : ('ID:' . $s->stu_master_id);
                $out[(int) $s->stu_master_id] = "{$name} ({$reg})";
            }
            return $out;
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function defaultFeeHeads(): array
    {
        try {
            $out = [];
            foreach (FeeHead::find()->where(['status' => 1])->orderBy(['fee_head_name' => SORT_ASC])->all() as $h) {
                $out[(int) $h->id] = "{$h->fee_head_name} ({$h->fee_head_code})";
            }
            return $out;
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function defaultFeeStructures(): array
    {
        try {
            $out = [];
            foreach (FeeStructure::find()->with('course')->where(['status' => 1])->orderBy(['id' => SORT_DESC])->all() as $fs) {
                $courseLabel = $fs->course ? $fs->course->name : ('Course #' . $fs->course_id);
                $out[(int) $fs->id] = "{$fs->structure_name} — {$courseLabel} [{$fs->fee_model}]";
            }
            return $out;
        } catch (\Throwable $e) {
            return [];
        }
    }
}
