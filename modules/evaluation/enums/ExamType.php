<?php

declare(strict_types=1);

namespace app\modules\evaluation\enums;

/**
 * Exam event type stored in `eval_master.exam_type`.
 */
enum ExamType: int
{
    case UNIT_TEST = 1;
    case TERM = 2;
    case FINAL = 3;
    case PRACTICAL = 4;
    case INTERNAL = 5;

    public function label(): string
    {
        return match ($this) {
            self::UNIT_TEST => 'Unit Test',
            self::TERM => 'Term Exam',
            self::FINAL => 'Final Exam',
            self::PRACTICAL => 'Practical',
            self::INTERNAL => 'Internal Assessment',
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

    public static function labelOf(?int $value): string
    {
        $case = $value !== null ? self::tryFrom($value) : null;
        return $case ? $case->label() : '-';
    }
}
