@extends('layouts.app')

@section('title', 'Контакты')

@section('content')
    <section>
        <h2>Контакты</h2>
        <p>{{ $note ?? '' }}</p>

        <dl>
            <dt>ФИО</dt>
            <dd>{{ $person ?? '-' }}</dd>

            <dt>Телефон</dt>
            <dd>{{ $phone ?? '-' }}</dd>

            <dt>Email</dt>
            <dd>{{ $email ?? '-' }}</dd>
        </dl>

    </section>
@endsection
