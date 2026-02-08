<x-layouts::app :title="__('Dashboard')">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm ring-1 ring-transparent dark:border-slate-800 dark:bg-slate-950 dark:shadow-none dark:ring-slate-800/60">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
            Nuevo Mantis
        </h1>
        <form action="{{ route('mantis.store') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="url" class="block text-sm font-medium text-slate-700 dark:text-slate-300">URL</label>
                <input type="text" name="url" id="url" class="mt-1 block w-full rounded-md border-slate-300 bg-white text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:border-emerald-400 dark:focus:ring-emerald-400" placeholder="Enter mantis URL">
            </div>
            <div>
                <label for="title" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Titulo</label>
                <textarea name="title" id="title" rows="3" class="mt-1 block w-full rounded-md border-slate-300 bg-white text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:border-emerald-400 dark:focus:ring-emerald-400" placeholder="Enter mantis title"></textarea>
            </div>
            <div>
                <label for="sprint" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Sprint</label>
                <input type="text" name="sprint" id="sprint" class="mt-1 block w-full rounded-md border-slate-300 bg-white text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:border-emerald-400 dark:focus:ring-emerald-400" placeholder="Sprint">
            </div>
            <div>
                <label for="tipo" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Tipo</label>
                <select name="tipo" id="tipo" class="mt-1 block w-full rounded-md border-slate-300 bg-white text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:focus:border-emerald-400 dark:focus:ring-emerald-400">
                    <option value="">Selecciona una opcion</option>
                    <option value="mejora de funcionalidad">Mejora de funcionalidad</option>
                    <option value="bug fix">Bug fix</option>
                    <option value="actividad">Actividad</option>
                </select>
            </div>
            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-emerald-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-emerald-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2 focus-visible:ring-offset-white dark:bg-emerald-500 dark:hover:bg-emerald-400 dark:focus-visible:ring-emerald-400 dark:focus-visible:ring-offset-slate-950">
                Create Mantis
            </button>
        </form>
    </div>
</x-layouts::app>
