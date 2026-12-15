<h1>{{ $title }} — создание</h1>
<form method="POST" action="{{ route($resource.'.store') }}">
    @csrf
    @include('records.fields')
    <button type="submit">Создать</button>
</form>
<p><a href="{{ route($resource.'.index') }}">К списку</a></p>
