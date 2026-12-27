@guest
    <a href="{{ route('login') }}" class="hover:underline">Masuk</a>
    <a href="{{ route('register') }}" class="hover:underline">Daftar</a>
@else
    @if (auth()->user()->role === 'penjual')
        <a href="{{ route('dasbor') }}" class="hover:underline">Dasbor</a>
        <a href="{{ route('pesanan-masuk.index') }}" class="hover:underline">Pesanan masuk</a>
    @elseif (auth()->user()->role === 'admin')
        <a href="{{ route('mitra.index') }}" class="hover:underline">Mitra toko</a>
    @else
        <a href="{{ route('pesanan.index') }}" class="hover:underline">Pesanan saya</a>
        <a href="{{ route('akun') }}" class="hover:underline">Akun</a>
    @endif
    <form method="post" action="{{ route('logout') }}">
        @csrf
        <button class="hover:underline">Keluar</button>
    </form>
@endguest
