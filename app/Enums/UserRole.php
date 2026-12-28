<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case ProjectManager = 'project_manager';
    case ProductOwner = 'product_owner';
    case Developer = 'developer';
    case Qa = 'qa';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::ProjectManager => 'Project Manager',
            self::ProductOwner => 'Product Owner',
            self::Developer => 'Developer',
            self::Qa => 'QA',
        };
    }

    public function badgeVariant(): string
    {
        return match ($this) {
            self::Admin => 'primary',
            self::ProjectManager => 'info',
            self::ProductOwner => 'warning',
            self::Developer => 'neutral',
            self::Qa => 'success',
        };
    }
}
