<x-layout>
    <section>
        <form action="/auth/login" method="post">
            @error('erro')
                <p class="text-red-500">
                    {{ $message }}
                </p>
            @enderror

            @csrf
            <label for="email">
                Email:
            </label>
            <input class="bg-white p-2 border-2 rounded-md" type="email" name="email" placeholder="your@email.com">


            <label for="password">
                Senha:
            </label>
            <input class="bg-white p-2 border-2 rounded-md" type="password" name="password" placeholder="*********">
            <button class="bg-white p-2 border-2 rounded-md" type="submit">Entrar</button>
        </form>
    </section>
</x-layout>
