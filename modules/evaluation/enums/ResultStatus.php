<?php

declare(strict_types=1);

namespace app\modules\evaluation\enums;

/**
 * Published student exam summary status stored in `eval_results.result_status`.
 */
enum ResultStatus: int
{
    case PENDING = 0;
    case PASS = 1;
    case FAIL = 2;
    case ABSENT = 3;
    case WITHHELD = 4;

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::PASS => 'Pass',
            self::FAIL => 'Fail',
            self::ABSENT => 'Absent',
            self::WITHHELD => 'Withheld',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::PENDING => 'neutral',
            self::PASS => 'ok',
            self::FAIL => 'bad',
            self::ABSENT => 'warn',
            self::WITHHELD => 'warn',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::PENDING => 'fa-hourglass-half',
            self::PASS => 'fa-circle-check',
            self::FAIL => 'fa-circle-xmark',
            self::ABSENT => 'fa-user-xmark',
            self::WITHHELD => 'fa-pause-circle',
        };
    }

    public function isRankEligible(): bool
    {
        return $this === self::PASS || $this === self::FAIL;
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
