<?php

namespace App\Enums;

enum UserRole: string
{
    case Administrator = 'administrator';
    case HealthPlanner = 'health_planner';

    public function label(): string
    {
        return match ($this) {
            self::Administrator => 'Administrator',
            self::HealthPlanner => 'Health Planner',
        };
    }
}
