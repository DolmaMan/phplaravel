<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use App\Services\UserService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class StudentController
{
    public function __construct(private readonly UserService $users) {}

    public function index(): View
    {
        return view('students.index', ['records' => $this->users->getStudentsList()]);
    }

    public function create(): View
    {
        return view('students.create');
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $record = $this->users->store(array_merge($request->validated(), ['role' => 'student']));

        return redirect()->route('students.show', $record)->with('status', 'Запись создана.');
    }

    public function show(Student $student): View
    {
        return view('students.show', ['record' => $student]);
    }

    public function edit(Student $student): View
    {
        return view('students.edit', ['record' => $student]);
    }

    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $this->users->update($student, array_merge($request->validated(), ['role' => 'student']));

        return redirect()->route('students.show', $student)->with('status', 'Изменения сохранены.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $this->users->delete($student);

        return redirect()->route('students.index')->with('status', 'Запись удалена.');
    }
}
