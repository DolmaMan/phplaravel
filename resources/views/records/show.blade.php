<h1>{{ $title }} — запись №{{ $record->id }}</h1>
<dl>
    <dt>Имя</dt><dd>{{ $record->name }}</dd>
    <dt>Email</dt><dd>{{ $record->email }}</dd>
    <dt>Роль</dt><dd>{{ $record->role === 'student' ? 'Студент' : 'Пользователь' }}</dd>
</dl>
<div class="actions">
    <a href="{{ route($resource.'.edit', $record) }}">Редактировать</a>
    @include('records.delete')
    <a href="{{ route($resource.'.index') }}">К списку</a>
</div>
