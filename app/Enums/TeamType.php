<?php

namespace App\Enums;

enum TeamType: string
{
    case DEPARTMENT = 'department'; 
    case PROJECT = 'project';       

    public function label(): string
    {
        return match($this) {
            self::DEPARTMENT => 'Department',
            self::PROJECT => 'Project Team',
        };
    }
}