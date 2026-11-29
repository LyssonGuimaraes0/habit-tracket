<header class="bg-white border-2 p-4 shadow-md items-center flex justify-between">

    {{-- Logo --}}
    <div>
        <h1>Logo</h1>
    </div>


    @auth
        <form class="inline" action="{{ route('auth.logout') }}" method="post">
            @csrf
            <button class="bg-white border-2 p-2">Sair</button>
        </form>
    @endauth

    @guest
        <a href="{{ route('site.login') }}" class="bg-white border-2 p-2">Login</a>
    @endguest
</header>
