@extends('layouts.app')
@section('title', 'Register')
@section('content')
<form method="post" class="max-w-md space-y-4">@csrf
<h1 class="heading">Daftar</h1>
<label class="block">Daftar sebagai <select class="field" name="role"><option value="mahasiswa">Mahasiswa</option><option value="penjual" @selected(old('role') === 'penjual')>Penjual</option></select></label>
<label class="block">Nama <input class="field" type="text" name="name" value="{{ old('name') }}" required></label>
<label class="block">Email <input class="field" type="email" name="email" value="{{ old('email') }}" required></label>
<label class="block">Kata sandi (min. 8) <input class="field" type="password" name="password" required></label>
<label class="block">Ulangi kata sandi <input class="field" type="password" name="password_confirmation" required></label>
<button class="btn">Buat akun</button>
</form>
@endsection
