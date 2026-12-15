<form method="POST" action="{{ route($resource.'.destroy', $record) }}">
    @csrf
    @method('DELETE')
    <button type="submit">Удалить</button>
</form>
