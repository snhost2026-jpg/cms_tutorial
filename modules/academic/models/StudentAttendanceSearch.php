<?php

namespace app\modules\academic\models;

use app\modules\course\models\Section;
use app\modules\course\models\Subject;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\db\Expression;
use yii\db\Query;

/**
 * Search model for aggregated StudentAttendance session history.
 */
class StudentAttendanceSearch extends Model
{
    public $section_id;
    public $subject_id;
    public $date_from;
    public $date_to;

    public function formName()
    {
        return '';
    }

    public function rules()
    {
        return [
            [['section_id', 'subject_id', 'date_from', 'date_to'], 'trim'],
            [['section_id', 'subject_id'], 'integer', 'min' => 1],
            [['date_from', 'date_to'], 'date', 'format' => 'php:Y-m-d'],
            [['date_to'], 'validateDateRange'],
        ];
    }

    public function validateDateRange($attribute)
    {
        if ($this->date_from && $this->date_to && $this->date_from > $this->date_to) {
            $this->addError($attribute, 'The start date must not be later than the end date.');
        }
    }

    public function searchSessions(array $params, int $pageSize = 25): ActiveDataProvider
    {
        $sessionsQuery = (new Query())
            ->select([
                'section_id' => 'attendance.section_id',
                'section_name' => 'section.name',
                'subject_id' => 'attendance.subject_id',
                'subject_name' => 'subject.name',
                'attendance_date' => 'attendance.attendance_date',
                'total_count' => new Expression('COUNT(*)'),
                'present_count' => new Expression(
                    'SUM(CASE WHEN attendance.status = :present THEN 1 ELSE 0 END)',
                    [':present' => StudentAttendance::STATUS_PRESENT]
                ),
                'absent_count' => new Expression(
                    'SUM(CASE WHEN attendance.status = :absent THEN 1 ELSE 0 END)',
                    [':absent' => StudentAttendance::STATUS_ABSENT]
                ),
                'late_count' => new Expression(
                    'SUM(CASE WHEN attendance.status = :late THEN 1 ELSE 0 END)',
                    [':late' => StudentAttendance::STATUS_LATE]
                ),
                'excused_count' => new Expression(
                    'SUM(CASE WHEN attendance.status = :excused THEN 1 ELSE 0 END)',
                    [':excused' => StudentAttendance::STATUS_EXCUSED]
                ),
            ])
            ->from(['attendance' => StudentAttendance::tableName()])
            ->innerJoin(['section' => Section::tableName()], 'section.id = attendance.section_id')
            ->innerJoin(['subject' => Subject::tableName()], 'subject.id = attendance.subject_id')
            ->groupBy([
                'attendance.section_id',
                'section.name',
                'attendance.subject_id',
                'subject.name',
                'attendance.attendance_date',
            ]);

        $this->load($params);
        if (!$this->validate()) {
            $sessionsQuery->where('0=1');
        } else {
            if ($this->section_id !== null && $this->section_id !== '') {
                $sessionsQuery->andWhere(['attendance.section_id' => (int) $this->section_id]);
            }
            if ($this->subject_id !== null && $this->subject_id !== '') {
                $sessionsQuery->andWhere(['attendance.subject_id' => (int) $this->subject_id]);
            }
            if ($this->date_from !== null && $this->date_from !== '') {
                $sessionsQuery->andWhere(['>=', 'attendance.attendance_date', $this->date_from]);
            }
            if ($this->date_to !== null && $this->date_to !== '') {
                $sessionsQuery->andWhere(['<=', 'attendance.attendance_date', $this->date_to]);
            }
        }

        $query = (new Query())
            ->select('*')
            ->from(['session_summary' => $sessionsQuery])
            ->orderBy([
                'attendance_date' => SORT_DESC,
                'section_name' => SORT_ASC,
                'subject_name' => SORT_ASC,
            ]);

        return new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => $pageSize],
            'sort' => false,
        ]);
    }
}
