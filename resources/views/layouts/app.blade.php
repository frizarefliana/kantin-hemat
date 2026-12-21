<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') | KantinHemat</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-ivory text-charcoal font-sans min-h-screen">

    <nav class="mx-auto max-w-5xl flex flex-wrap items-center gap-x-5 gap-y-2 p-5">

        <a href="{{ route('toko.index') }}" class="font-display text-2xl text-tomato mr-auto">
            KANTINHEMAT
        </a>

        <a href="{{ route('toko.index') }}" class="py-2">
            Toko
        </a>

        <a href="{{ route('makanan.index') }}" class="py-2">
            Makanan
        </a>

        @guest

            <a href="{{ route('login') }}" class="py-2">
                Login
            </a>

            <a href="{{ route('register') }}" class="btn">
                Register
            </a>

        @else

            @if (auth()->user()->role === 'penjual')

                <a href="{{ route('toko.saya') }}" class="py-2">
                    Toko saya
                </a>

                <a href="{{ route('makanan.saya') }}" class="py-2">
                    Makanan saya
                </a>

            @endif

            <form method="post" action="{{ route('logout') }}">
                @csrf

                <button class="btn">Logout</button>
            </form>

        @endguest

    </nav>

    @if (session('ok'))
        <p role="status" class="toast">
            {{ session('ok') }}
        </p>
    @endif

    <main class="mx-auto max-w-5xl p-5">

        @if (session('error'))
            <p role="alert" class="mb-5 text-burgundy">
                {{ session('error') }}
            </p>
        @endif

        @if ($errors->any())
            <ul role="alert" class="mb-5 text-burgundy">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        @endif

        @yield('content')

    </main>

</body>
</html>