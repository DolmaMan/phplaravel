<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Student;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class UserService
{
    public function getAllPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return User::query()->orderBy('id')->paginate($perPage);
    }

    public function getStudentsList(int $perPage = 15): LengthAwarePaginator
    {
        return Student::query()->orderBy('id')->paginate($perPage);
    }

    public function getById(int $id): User
    {
        return User::query()->findOrFail($id);
    }

    public function store(array $data): User
    {
        return User::query()->create($data);
    }

    public function update(User $user, array $data): User
    {
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->fill($data);
        $user->save();

        return $user;
    }

    public function delete(User $user): bool
    {
        return (bool) $user->delete();
    }
}
