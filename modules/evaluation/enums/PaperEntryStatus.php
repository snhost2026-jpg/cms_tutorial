<?php

declare(strict_types=1);

namespace app\modules\evaluation\enums;

/**
 * Subject paper entry status stored in `eval_exam_papers.entry_status`.
 */
enum PaperEntryStatus: int
{
    case PENDING = 0;
    case ENTERED = 1;
    case VERIFIED = 2;

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending Entry',
            self::ENTERED => 'Submitted for Verification',
            self::VERIFIED => 'Verified',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::PENDING => 'warn',
            self::ENTERED => 'info',
            self::VERIFIED => 'ok',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::PENDING => 'fa-hourglass-half',
            self::ENTERED => 'fa-paper-plane',
            self::VERIFIED => 'fa-circle-check',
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
