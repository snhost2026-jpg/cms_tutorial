<?php

declare(strict_types=1);

namespace app\modules\evaluation\enums;

/**
 * Exam lifecycle status stored in `eval_master.status`.
 */
enum ExamStatus: int
{
    case DRAFT = 0;
    case MARKS_ENTRY = 1;
    case VERIFIED = 2;
    case PUBLISHED = 3;
    case LOCKED = 4;

    public function label(): string
    {
        return match ($this) {
            self::DRAFT => 'Draft',
            self::MARKS_ENTRY => 'Marks Entry',
            self::VERIFIED => 'Verified',
            self::PUBLISHED => 'Published',
            self::LOCKED => 'Locked',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::DRAFT => 'neutral',
            self::MARKS_ENTRY => 'info',
            self::VERIFIED => 'warn',
            self::PUBLISHED => 'ok',
            self::LOCKED => 'brand',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::DRAFT => 'fa-pen-ruler',
            self::MARKS_ENTRY => 'fa-keyboard',
            self::VERIFIED => 'fa-clipboard-check',
            self::PUBLISHED => 'fa-circle-check',
            self::LOCKED => 'fa-lock',
        };
    }

    /**
     * @return array<int, string>
     */
    public static function options(): array
    {
        $out = [];
        foreach (self::cases() as $case) {
            $out[$case->value] = $case->label();
        }
        return $out;
    }

    /**
     * @return int[]
     */
    public static function values(): array
    {
        return array_map(static fn(self $c) => $c->value, self::cases());
    }
}
