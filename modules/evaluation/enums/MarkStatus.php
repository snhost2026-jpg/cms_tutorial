<?php

declare(strict_types=1);

namespace app\modules\evaluation\enums;

/**
 * Per-student mark row status stored in `eval_marks.mark_status`.
 */
enum MarkStatus: int
{
    case PENDING = 0;
    case PRESENT = 1;
    case ABSENT = 2;
    case EXEMPT = 3;
    case WITHHELD = 4;
    case MALPRACTICE = 5;

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::PRESENT => 'Present',
            self::ABSENT => 'Absent',
            self::EXEMPT => 'Exempt',
            self::WITHHELD => 'Withheld',
            self::MALPRACTICE => 'Malpractice',
        };
    }

    public function shortLabel(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::PRESENT => 'Present',
            self::ABSENT => 'Absent',
            self::EXEMPT => 'Exempt',
            self::WITHHELD => 'Withheld',
            self::MALPRACTICE => 'Malpractice',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::PENDING => 'neutral',
            self::PRESENT => 'ok',
            self::ABSENT => 'bad',
            self::EXEMPT => 'info',
            self::WITHHELD => 'warn',
            self::MALPRACTICE => 'bad',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::PENDING => 'fa-hourglass-half',
            self::PRESENT => 'fa-circle-check',
            self::ABSENT => 'fa-user-xmark',
            self::EXEMPT => 'fa-shield-halved',
            self::WITHHELD => 'fa-pause-circle',
            self::MALPRACTICE => 'fa-triangle-exclamation',
        };
    }

    public function requiresNumericMark(): bool
    {
        return $this === self::PRESENT;
    }

    /**
     * @return array<int, string>
     */
    public static function options(bool $includePending = true): array
    {
        $out = [];
        foreach (self::cases() as $case) {
            if (!$includePending && $case === self::PENDING) {
                continue;
            }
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
