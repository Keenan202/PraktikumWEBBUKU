<x-app-layout>
    <x-slot name="header">
        <h2>
            Dashboard
        </h2>
    </x-slot>

    <div>
        You're logged in!

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit">
                Logout
            </button>
        </form>
    </div>
</x-app-layout>