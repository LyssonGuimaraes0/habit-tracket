
<x-layout>
    <h1>Welcome to dashboard</h1>

    @auth
        <p>
            Bem vindo(a), {{ auth()->user()->name }}
        </p>
    @endauth
</x-layout>
