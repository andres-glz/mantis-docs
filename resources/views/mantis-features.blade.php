<x-layouts::app :title="__('Dashboard')">
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm ring-1 ring-transparent dark:border-slate-800 dark:bg-slate-950 dark:shadow-none dark:ring-slate-800/60">
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-slate-100">
            {{ $mantis->title }}
        </h1>
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ $mantis->url }}</p>
        <p class="text-sm text-slate-600 dark:text-slate-400">Sprint: {{ $mantis->sprint }}</p>
        <p class="text-sm text-slate-600 dark:text-slate-400">Tipo: {{ $mantis->tipo }}</p>
        <form action="{{ route('mantis.feature.store', $mantis) }}" method="POST" class="mt-6 space-y-4">
            @csrf
           
            <div>
                <label for="description" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Descripción</label>
                <textarea name="description" id="description" rows="3" class="mt-1 block w-full rounded-md border-slate-300 bg-white text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:border-emerald-400 dark:focus:ring-emerald-400" placeholder="Enter mantis title"></textarea>
            </div>
            
            <button type="submit" class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 focus-visible:ring-offset-white dark:bg-blue-500 dark:hover:bg-blue-400 dark:focus-visible:ring-blue-400 dark:focus-visible:ring-offset-slate-950">
                Add Feature
            </button>
        </form>
        @if (session('success'))
            <div
                class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 dark:border-emerald-900/60 dark:bg-emerald-950/60 dark:text-emerald-200">
                {{ session('success') }}
            </div>
            
        @endif
        <div>
            <h2 class="text-lg font-semibold text-slate-900 dark:text-slate-100 mt-6">Features</h2>
            <ul class="mt-4 space-y-2">
                @foreach ($features as $feature)
                    <li class="rounded-md border border-slate-200 bg-slate-50/60 p-4 text-slate-900 shadow-sm transition hover:border-slate-300 dark:border-slate-800 dark:bg-slate-900/40 dark:text-slate-100 dark:hover:border-slate-700">
                        {{ $feature->description }}
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</x-layouts::app>
