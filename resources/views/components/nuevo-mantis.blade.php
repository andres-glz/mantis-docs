<x-layouts::app :title="__('Dashboard')">
    <div class="">
        <h1>
            Nuevo Mantis
        </h1>
        <form>
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium">URL</label>
                <input type="text" name="name" id="name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Enter mantis name">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium">Título</label>
                <textarea name="description" id="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Enter mantis description"></textarea>
            </div>
            <button type="submit" class="inline-flex items-center rounded-md bg-green-500 px-4 py-2 text-sm font-medium text-white hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                Create Mantis
            </button>
        </form>
    </div>
</x-layouts::app>
