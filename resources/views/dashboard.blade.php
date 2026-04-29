<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl p-4">
        
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 flex items-center justify-center bg-white">
                <div class="text-center">
                    <p class="text-sm text-gray-500 uppercase">Data de Hoje</p>
                    <p class="text-2xl font-bold">{{ now()->format('d/m/Y') }}</p>
                </div>
            </div>
            </div>

        <div class="relative h-full flex-1 rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold mb-6 text-gray-800">Minha Lista de Tarefas</h2>
            
            @livewire('todo-list')
        </div>

    </div>
</x-layouts::app>