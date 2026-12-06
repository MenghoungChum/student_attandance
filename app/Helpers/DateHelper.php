<?php

declare(strict_types=1);

namespace App\Helpers;

use DateTime;
use DateTimeImmutable;
use DateTimeZone;

class DateHelper
{
    public static function format(string $date, string $format = 'Y-m-d'): string
    {
        try {
            $dt = new DateTimeImmutable($date);
            return $dt->format($format);
        } catch (\Exception) {
            return $date;
        }
    }

    public static function formatDateTime(string $datetime, string $format = 'Y-m-d H:i:s'): string
    {
        try {
            $dt = new DateTimeImmutable($datetime);
            return $dt->format($format);
        } catch (\Exception) {
            return $datetime;
        }
    }

    public static function formatTime(string $time, string $format = 'H:i'): string
    {
        try {
            $dt = DateTime::createFromFormat('H:i:s', $time);
            if ($dt) {
                return $dt->format($format);
            }
            $dt = DateTime::createFromFormat('H:i', $time);
            if ($dt) {
                return $dt->format($format);
            }
            return $time;
        } catch (\Exception) {
            return $time;
        }
    }

    public static function today(): string
    {
        return date('Y-m-d');
    }

    public static function now(): string
    {
        return date('Y-m-d H:i:s');
    }

    public static function dayName(string $date): string
    {
        try {
            $dt = new DateTimeImmutable($date);
            return $dt->format('l');
        } catch (\Exception) {
            return '';
        }
    }

    public static function isToday(string $date): bool
    {
        return $date === date('Y-m-d');
    }

    public static function isPast(string $date): bool
    {
        try {
            $dt = new DateTimeImmutable($date);
            $today = new DateTimeImmutable('today');
            return $dt < $today;
        } catch (\Exception) {
            return false;
        }
    }

    public static function isFuture(string $date): bool
    {
        try {
            $dt = new DateTimeImmutable($date);
            $today = new DateTimeImmutable('today');
            return $dt > $today;
        } catch (\Exception) {
            return false;
        }
    }

    public static function diffForHumans(string $date): string
    {
        try {
            $dt = new DateTimeImmutable($date);
            $now = new DateTimeImmutable();
            $diff = $now->diff($dt);

            if ($diff->days === 0) {
                if ($diff->h > 0) {
                    return $diff->h . ' hour' . ($diff->h > 1 ? 's' : '') . ' ago';
                }
                if ($diff->i > 0) {
                    return $diff->i . ' minute' . ($diff->i > 1 ? 's' : '') . ' ago';
                }
                return 'Just now';
            }

            if ($diff->days === 1) {
                return 'Yesterday';
            }

            if ($diff->days < 7) {
                return $diff->days . ' days ago';
            }

            if ($diff->days < 30) {
                $weeks = (int)($diff->days / 7);
                return $weeks . ' week' . ($weeks > 1 ? 's' : '') . ' ago';
            }

            if ($diff->days < 365) {
                $months = (int)($diff->days / 30);
                return $months . ' month' . ($months > 1 ? 's' : '') . ' ago';
            }

            $years = (int)($diff->days / 365);
            return $years . ' year' . ($years > 1 ? 's' : '') . ' ago';
        } catch (\Exception) {
            return $date;
        }
    }

    public static function getWeekDays(): array
    {
        return [
            'Monday' => 'Monday',
            'Tuesday' => 'Tuesday',
            'Wednesday' => 'Wednesday',
            'Thursday' => 'Thursday',
            'Friday' => 'Friday',
            'Saturday' => 'Saturday',
            'Sunday' => 'Sunday',
        ];
    }
}
