@extends('layout')

@section('content')
    <h1>Вхід</h1>
    <form method="post" action="{{ route('login.store') }}">
        @csrf
        <p><label for="email">Електронна пошта</label> <input name="email" id="email" type="email" autocomplete="email" value="{{ old('email') }}" required></p>
        <p><label for="password">Пароль</label> <input name="password" id="password" type="password" autocomplete="current-password" required></p>
        <button type="submit">Увійти</button>
    </form>
@endsection
