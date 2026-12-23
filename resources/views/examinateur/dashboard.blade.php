<h1>Tableau de bord Examinateur</h1>

<section aria-labelledby="logout-heading" class="mt-8 rounded-lg border border-zinc-200 p-6 dark:border-zinc-700">
    <h2 id="logout-heading" class="text-lg font-semibold">Session</h2>
    <form method="POST" action="{{ route('logout') }}" class="mt-4">
        @csrf
        <button
            type="submit"
            class="rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white hover:bg-zinc-700 dark:bg-white dark:text-zinc-900 dark:hover:bg-zinc-200"
        >
            Se déconnecter
        </button>
    </form>
</section>

<h1>Tableau de bord Examinateur</h1>

<h2>Liste des collaborateurs</h2>

@if ($collaborateurs->isEmpty())
    <p>Aucun collaborateur enregistré.</p>
@else
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Poste occupé</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($collaborateurs as $collaborateur)
                <tr>
                    <td>{{ $collaborateur->user->name }}</td>
                    <td>{{ $collaborateur->user->email }}</td>
                    <td>{{ $collaborateur->poste }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
