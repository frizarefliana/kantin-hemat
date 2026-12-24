@guest
    <a href="{{ route('login') }}" class="hover:underline">Masuk</a>
    <a href="{{ route('register') }}" class="hover:underline">Daftar</a>
@else
    @if (auth()->user()->role === 'penjual')
        <a href="{{ route('toko.saya') }}" class="hover:underline">Toko saya</a>
        <a href="{{ route('makanan.saya') }}" class="hover:underline">Makanan saya</a>
    @endif
    <form method="post" action="{{ route('logout') }}">
        @csrf
        <button class="hover:underline">Keluar</button>
    </form>
@endguest
