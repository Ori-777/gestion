<h1>Tableau de bord Collaborateur</h1>

<section aria-labelledby="logout-heading" class="mt-8 rounded-lg border border-zinc-200 p-6 dark:border-zinc-700">
    <h2 id="logout-heading" class="text-lg font-semibold"></h2>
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