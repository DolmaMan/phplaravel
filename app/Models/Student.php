<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;

class Student extends User
{
    protected $table = 'users';

    protected $attributes = ['role' => 'student'];

    protected static function booted(): void
    {
        static::addGlobalScope('student', function (Builder $query): void {
            $query->where('role', 'student');
        });
    }
}
