<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <title>СТО — заявки</title>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: 30px auto; padding: 0 12px; }
        input, textarea { display: block; width: 100%; margin-bottom: 8px; padding: 8px; box-sizing: border-box; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 6px; text-align: left; }
        .err { color: #b00020; } .ok { color: #1b7f3b; }
    </style>
</head>
<body>
    <h1>Нова заявка на СТО</h1>

    @if ($errors->any())
        <ul class="err">
            @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    @endif

    @if ($created)
        <p class="ok">Збережено: #{{ $created->id }} — {{ $created->plate }} ({{ $created->client_name }})</p>
    @endif

    <form method="POST" action="{{ route('sto') }}">
        @csrf
        <input name="plate" placeholder="Номер авто" value="{{ old('plate') }}">
        <input name="vin" placeholder="VIN (17 символів)" value="{{ old('vin') }}">
        <input name="client_name" placeholder="Клієнт" value="{{ old('client_name') }}">
        <textarea name="description" rows="4" placeholder="Опис проблеми">{{ old('description') }}</textarea>
        <button type="submit">Зберегти</button>
    </form>

    <h2>Останні 10 записів</h2>
    <table>
        <tr><th>#</th><th>Номер</th><th>VIN</th><th>Клієнт</th><th>Опис</th><th>Дата</th></tr>
        @forelse ($orders as $o)
            <tr>
                <td>{{ $o->id }}</td>
                <td>{{ $o->plate }}</td>
                <td>{{ $o->vin }}</td>
                <td>{{ $o->client_name }}</td>
                <td>{{ $o->description }}</td>
                <td>{{ $o->created_at }}</td>
            </tr>
        @empty
            <tr><td colspan="6">Поки немає записів</td></tr>
        @endforelse
    </table>
</body>
</html>