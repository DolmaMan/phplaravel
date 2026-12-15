<h1>{{ $title }}</h1>
<a href="{{ route($resource.'.create') }}">Создать запись</a>
<table>
    <thead>
        <tr><th>ID</th><th>Имя</th><th>Email</th><th>Роль</th><th>Действия</th></tr>
    </thead>
    <tbody>
        @forelse ($records as $record)
            <tr>
                <td>{{ $record->id }}</td>
                <td>{{ $record->name }}</td>
                <td>{{ $record->email }}</td>
                <td>{{ $record->role === 'student' ? 'Студент' : 'Пользователь' }}</td>
                <td>
                    <div class="actions">
                        <a href="{{ route($resource.'.show', $record) }}">Просмотр</a>
                        <a href="{{ route($resource.'.edit', $record) }}">Редактировать</a>
                        @include('records.delete')
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Записей нет.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $records->links('pagination::simple-default') }}
