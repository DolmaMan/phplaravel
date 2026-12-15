<label>
    Имя
    <input name="name" value="{{ old('name', $record->name ?? '') }}" maxlength="255" required>
</label>
<label>
    Email
    <input type="email" name="email" value="{{ old('email', $record->email ?? '') }}" maxlength="255" required>
</label>
<label>
    Пароль @isset($record) (оставьте пустым, чтобы не менять) @endisset
    <input type="password" name="password" minlength="8" autocomplete="new-password" @required(!isset($record))>
</label>
<label>
    Подтверждение пароля
    <input type="password" name="password_confirmation" minlength="8" autocomplete="new-password" @required(!isset($record))>
</label>
@if ($resource === 'users')
    <label>
        Роль
        <select name="role" required>
            <option value="user" @selected(old('role', $record->role ?? 'user') === 'user')>Пользователь</option>
            <option value="student" @selected(old('role', $record->role ?? 'user') === 'student')>Студент</option>
        </select>
    </label>
@endif
