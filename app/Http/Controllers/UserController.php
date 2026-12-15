<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class UserController
{
    public function __construct(private readonly UserService $users) {}

    public function index(): View
    {
        return view('users.index', ['records' => $this->users->getAllPaginated()]);
    }

    public function create(): View
    {
        return view('users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $record = $this->users->store($request->validated());

        return redirect()->route('users.show', $record)->with('status', 'Запись создана.');
    }

    public function show(User $user): View
    {
        return view('users.show', ['record' => $user]);
    }

    public function edit(User $user): View
    {
        return view('users.edit', ['record' => $user]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $this->users->update($user, $request->validated());

        return redirect()->route('users.show', $user)->with('status', 'Изменения сохранены.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->users->delete($user);

        return redirect()->route('users.index')->with('status', 'Запись удалена.');
    }
}
