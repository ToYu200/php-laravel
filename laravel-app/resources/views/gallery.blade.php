<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gallery</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <style>body{font-family:Nunito, sans-serif; padding:20px; background:#f7fafc;}</style>
</head>
<body>
    <a href="{{ route('home') }}">← Назад на главную</a>
    <h1 style="margin-top:16px;">{{ $item['name'] ?? 'Изображение' }}</h1>
    <p class="text-muted">{{ $item['date'] ?? '' }}</p>
    <div style="margin-top:12px;">
        <img src="{{ asset($item['full_image']) }}" alt="full" style="max-width:100%; height:auto; border:1px solid #ddd; padding:6px; background:#fff;" />
    </div>
    @if(!empty($item['desc']))
        <div style="margin-top:12px; max-width:900px;">
            <p>{{ $item['desc'] }}</p>
        </div>
    @endif
</body>
</html>
