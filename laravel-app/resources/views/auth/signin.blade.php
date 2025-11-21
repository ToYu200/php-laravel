@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
    <div style="max-width:720px; margin:24px auto; background:#fff; padding:20px; border-radius:6px;">
        <h1>Регистрация</h1>

        @if ($errors->any())
            <div style="color:#b91c1c; margin-bottom:12px;">
                <strong>Ошибки валидации:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('signin.register') }}">
            @csrf

            <div style="margin-bottom:12px;">
                <label for="name">Имя</label><br>
                <input id="name" name="name" type="text" value="{{ old('name') }}" style="width:100%; padding:8px;" required />
            </div>

            <div style="margin-bottom:12px;">
                <label for="email">Email</label><br>
                <input id="email" name="email" type="email" value="{{ old('email') }}" style="width:100%; padding:8px;" required />
            </div>

            <div style="margin-bottom:12px;">
                <label for="password">Пароль</label><br>
                <input id="password" name="password" type="password" style="width:100%; padding:8px;" required />
            </div>

            <div>
                <button type="submit" style="padding:10px 16px; background:#2563eb; color:#fff; border:none; border-radius:4px;">Зарегистрироваться</button>
            </div>
        </form>
    </div>
@endsection
