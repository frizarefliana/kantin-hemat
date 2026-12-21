@extends('layouts.app')
@section('title', 'Login')
@section('content')
<form method="post" class="max-w-md space-y-4">@csrf
<h1 class="heading">Masuk</h1>
<label class="block">Email <input class="field" type="email" name="email" value="{{ old('email') }}" required></label>
<label class="block">Kata sandi <input class="field" type="password" name="password" required></label>
<label class="block"><input type="checkbox" name="remember"> Ingat saya</label>
<button class="btn">Masuk</button>
</form>
@endsection
