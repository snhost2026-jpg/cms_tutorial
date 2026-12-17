<?php

namespace app\modules\academic\models;

use app\models\User;
use DateInterval;
use DatePeriod;
use DateTimeImmutable;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * Academic holiday record stored in `holidays`.
 *
 * @property int $id
 * @property string $title
 * @property string $holiday_date
 * @property string|null $end_date
 * @property string $holiday_type
 * @property int $is_active
 * @property string|null $description
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int $created_at
 * @property int $updated_at
 *
 * @property User|null $creator
 * @property User|null $updater
 */
class Holiday extends ActiveRecord
{
    public const TYPE_PUBLIC = 'public';
    public const TYPE_ACADEMIC = 'academic';
    public const TYPE_FESTIVAL = 'festival';
    public const TYPE_RESTRICTED = 'restricted';
    public const TYPE_OTHER = 'other';

    public static function tableName(): string
    {
        return '{{%holidays}}';
    }

    public function behaviors(): array
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules(): array
    {
        return [
            [['title', 'description', 'holiday_type'], 'trim'],
            [['end_date', 'description'], 'default', 'value' => null],
            [['holiday_type'], 'default', 'value' => self::TYPE_PUBLIC],
            [['is_active'], 'default', 'value' => 1],
            [['title', 'holiday_date'], 'required'],
            [['title'], 'string', 'max' => 150],
            [['description'], 'string', 'max' => 255],
            [['holiday_date', 'end_date'], 'date', 'format' => 'php:Y-m-d'],
            [['end_date'], 'validateDateRange'],
            [['holiday_type'], 'in', 'range' => array_keys(self::typeOptions())],
            [['is_active'], 'in', 'range' => [0, 1]],
            [['created_by', 'updated_by'], 'integer'],
            [
                ['title'],
                'unique',
                'targetAttribute' => ['holiday_date', 'title'],
                'message' => 'A holiday with this title already exists on the selected date.',
            ],
        ];
    }

    public function validateDateRange(): void
    {
        if ($this->end_date !== null && $this->end_date !== '' && $this->holiday_date !== null && $this->holiday_date !== '') {
            if ($this->end_date < $this->holiday_date) {
                $this->addError('end_date', 'End date must be on or after the holiday date.');
            }
        }
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'title' => 'Holiday Title',
            'holiday_date' => 'Holiday Date',
            'end_date' => 'End Date (Optional)',
            'holiday_type' => 'Category',
            'is_active' => 'Active',
            'description' => 'Notes / Description',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        if (Yii::$app->has('user') && !Yii::$app->user->isGuest) {
            $uid = (int) Yii::$app->user->id;
            if ($insert && $this->created_by === null) {
                $this->created_by = $uid;
            }
            $this->updated_by = $uid;
        }
        return true;
    }

    /**
     * @return array<string, string>
     */
    public static function typeOptions(): array
    {
        return [
            self::TYPE_PUBLIC => 'Public Holiday',
            self::TYPE_ACADEMIC => 'Academic Break',
            self::TYPE_FESTIVAL => 'Festival',
            self::TYPE_RESTRICTED => 'Restricted Holiday',
            self::TYPE_OTHER => 'Other',
        ];
    }

    public function typeLabel(): string
    {
        return self::typeOptions()[$this->holiday_type] ?? ucfirst((string) $this->holiday_type);
    }

    public function typeTone(): string
    {
        return match ($this->holiday_type) {
            self::TYPE_PUBLIC => 'brand',
            self::TYPE_ACADEMIC => 'info',
            self::TYPE_FESTIVAL => 'ok',
            self::TYPE_RESTRICTED => 'warn',
            default => 'neutral',
        };
    }

    public function typeIcon(): string
    {
        return match ($this->holiday_type) {
            self::TYPE_PUBLIC => 'fa-landmark',
            self::TYPE_ACADEMIC => 'fa-graduation-cap',
            self::TYPE_FESTIVAL => 'fa-sparkles',
            self::TYPE_RESTRICTED => 'fa-calendar-minus',
            default => 'fa-calendar-day',
        };
    }

    public function getCreator(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    public function getUpdater(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'updated_by']);
    }

    /**
     * Fetches holidays overlapping the given calendar year.
     *
     * When `$expandMultiDay` is true, multi-day holidays are expanded into one entry per calendar
     * day inside `$year` with `'date'` and `'name'` keys suitable for calendars and dashboards.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function fetchForYear(?int $year = null, bool $onlyActive = true, bool $expandMultiDay = true): array
    {
        $year = $year ?? (int) date('Y');
        $fromDate = sprintf('%04d-01-01', $year);
        $toDate = sprintf('%04d-12-31', $year);

        return self::fetchRange($fromDate, $toDate, $onlyActive, $expandMultiDay);
    }

    /**
     * Fetches holidays overlapping the inclusive date range `[$fromDate, $toDate]`.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function fetchRange(string $fromDate, string $toDate, bool $onlyActive = true, bool $expandMultiDay = false): array
    {
        if ($fromDate > $toDate) {
            return [];
        }

        $query = self::find()
            ->where(['<=', 'holiday_date', $toDate])
            ->andWhere('COALESCE(end_date, holiday_date) >= :fromDate', [':fromDate' => $fromDate])
            ->orderBy(['holiday_date' => SORT_ASC, 'id' => SORT_ASC]);

        if ($onlyActive) {
            $query->andWhere(['is_active' => 1]);
        }

        $records = $query->all();
        if (empty($records)) {
            return [];
        }

        $items = [];
        foreach ($records as $h) {
            $start = $h->holiday_date;
            $end = $h->end_date ?: $h->holiday_date;

            if (!$expandMultiDay) {
                $items[] = [
                    'id' => (int) $h->id,
                    'date' => $start,
                    'name' => $h->title,
                    'title' => $h->title,
                    'holiday_date' => $start,
                    'end_date' => $h->end_date,
                    'holiday_type' => $h->holiday_type,
                    'type_label' => $h->typeLabel(),
                    'description' => $h->description,
                    'is_active' => (int) $h->is_active,
                ];
                continue;
            }

            $clampStart = $start > $fromDate ? $start : $fromDate;
            $clampEnd = $end < $toDate ? $end : $toDate;

            $period = new DatePeriod(
                new DateTimeImmutable($clampStart),
                new DateInterval('P1D'),
                (new DateTimeImmutable($clampEnd))->modify('+1 day')
            );

            foreach ($period as $dt) {
                $dStr = $dt->format('Y-m-d');
                $items[] = [
                    'id' => (int) $h->id,
                    'date' => $dStr,
                    'name' => $h->title,
                    'title' => $h->title,
                    'holiday_date' => $start,
                    'end_date' => $h->end_date,
                    'holiday_type' => $h->holiday_type,
                    'type_label' => $h->typeLabel(),
                    'description' => $h->description,
                    'is_active' => (int) $h->is_active,
                ];
            }
        }

        usort($items, static function (array $a, array $b): int {
            $cmp = strcmp((string) $a['date'], (string) $b['date']);
            return $cmp !== 0 ? $cmp : ((int) $a['id'] <=> (int) $b['id']);
        });

        return $items;
    }

    /**
     * Fetches active holidays whose end date (or holiday_date) is on or after `$fromDate`.
     *
     * @return self[]
     */
    public static function fetchUpcoming(int $limit = 5, ?string $fromDate = null): array
    {
        $fromDate = $fromDate ?: date('Y-m-d');
        return self::find()
            ->where(['is_active' => 1])
            ->andWhere('COALESCE(end_date, holiday_date) >= :fromDate', [':fromDate' => $fromDate])
            ->orderBy(['holiday_date' => SORT_ASC, 'id' => SORT_ASC])
            ->limit(max(1, $limit))
            ->all();
    }

    /**
     * Checks whether the given `Y-m-d` date falls within any active holiday.
     */
    public static function isHoliday(string $date): ?self
    {
        return self::find()
            ->where(['is_active' => 1])
            ->andWhere(['<=', 'holiday_date', $date])
            ->andWhere('COALESCE(end_date, holiday_date) >= :d', [':d' => $date])
            ->orderBy(['holiday_date' => SORT_ASC, 'id' => SORT_ASC])
            ->one();
    }
}
