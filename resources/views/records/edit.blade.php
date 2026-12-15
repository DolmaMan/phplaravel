<h1>{{ $title }} — редактирование</h1>
<form method="POST" action="{{ route($resource.'.update', $record) }}">
    @csrf
    @method('PUT')
    @include('records.fields')
    <button type="submit">Сохранить</button>
</form>
<p><a href="{{ route($resource.'.index') }}">К списку</a></p>
