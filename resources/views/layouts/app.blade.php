<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Пользователи и студенты</title>
    <style>
        body { font-family: sans-serif; max-width: 1000px; margin: 32px auto; padding: 0 16px; }
        nav { display: flex; gap: 20px; margin-bottom: 24px; }
        table { border-collapse: collapse; width: 100%; margin: 20px 0; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        label { display: block; margin: 16px 0; }
        input, select { display: block; padding: 8px; max-width: 100%; box-sizing: border-box; }
        button { padding: 8px 12px; cursor: pointer; }
        .actions { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; }
        .errors { color: #a00000; }
        .status { padding: 12px; background: #e9f4e9; }
    </style>
</head>
<body>
    <nav aria-label="Разделы">
        <a href="{{ route('users.index') }}">Пользователи</a>
        <a href="{{ route('students.index') }}">Студенты</a>
    </nav>
    @if (session('status'))
        <p class="status" role="status">{{ session('status') }}</p>
    @endif
    @if ($errors->any())
        <ul class="errors" role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    <main>@yield('content')</main>
</body>
</html>
