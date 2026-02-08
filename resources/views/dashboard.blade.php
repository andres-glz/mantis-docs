<x-layouts::app :title="__('Dashboard')">
    <div
        class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm ring-1 ring-transparent dark:border-slate-800 dark:bg-slate-950 dark:shadow-none dark:ring-slate-800/60">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
            Mantis Dashboard
        </h1>
        @if (session('success'))
            <div
                class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 dark:border-emerald-900/60 dark:bg-emerald-950/60 dark:text-emerald-200">
                {{ session('success') }}
            </div>
        @endif


        <a href="{{ route('nuevo') }}"
            class="mt-6 inline-flex items-center justify-center rounded-md bg-emerald-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-emerald-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2 focus-visible:ring-offset-white dark:bg-emerald-500 dark:hover:bg-emerald-400 dark:focus-visible:ring-emerald-400 dark:focus-visible:ring-offset-slate-950">
            Nuevo Mantis
        </a>

        <div class="mt-6 space-y-4">
            @foreach ($mantis as $wp)
                <div
                    class="rounded-xl border border-slate-200 bg-slate-50/60 p-4 text-slate-900 shadow-sm transition hover:border-slate-300 dark:border-slate-800 dark:bg-slate-900/40 dark:text-slate-100 dark:hover:border-slate-700
                    flex justify-between items-center">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900 dark:text-slate-100">{{ $wp->title }}</h2>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ $wp->url }}</p>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Sprint: {{ $wp->sprint }}</p>
                        <p class="text-sm text-slate-600 dark:text-slate-400">Tipo: {{ $wp->tipo }}</p>
                    </div>
                    <div>
                        <a href="{{ route('mantis.features', $wp->id) }}"
                            class="ml-auto inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 focus-visible:ring-offset-white dark:bg-blue-500 dark:hover:bg-blue-400 dark:focus-visible:ring-blue-400 dark:focus-visible:ring-offset-slate-950">
                            Add
                        </a>
                        <a href="{{ route('mantis.edit', $wp->id) }}"
                            class="ml-auto inline-flex items-center justify-center rounded-md bg-emerald-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-emerald-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2 focus-visible:ring-offset-white dark:bg-emerald-500 dark:hover:bg-emerald-400 dark:focus-visible:ring-emerald-400 dark:focus-visible:ring-offset-slate-950">
                            Editar
                        </a>
                        
                        <form action="{{ route('mantis.destroy', $wp->id) }}" method="POST" class="ml-2 inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="inline-flex items-center justify-center rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-red-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2 focus-visible:ring-offset-white dark:bg-red-500 dark:hover:bg-red-400 dark:focus-visible:ring-red-400 dark:focus-visible:ring-offset-slate-950">
                                Eliminar
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-layouts::app>
