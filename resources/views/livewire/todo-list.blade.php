<div class="p-6 bg-white shadow-lg rounded-xl border border-gray-100">
    
    @if (session()->has('message'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg text-sm font-medium animate-bounce">
            {{ session('message') }}
        </div>
    @endif

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4 border-b border-gray-50 pb-6">
        <div>
            <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">As Minhas Tarefas</h2>
            <p class="text-sm text-gray-500 font-medium">Gestão de Atividades</p>
        </div>
        
        <div class="flex gap-4">
            <div class="bg-indigo-50 px-4 py-2 rounded-lg border border-indigo-100 text-center min-w-[80px]">
                <span class="block text-[10px] text-indigo-400 uppercase font-bold tracking-wider">Total</span>
                <span class="text-xl font-black text-indigo-700">{{ $totalCount }}</span>
            </div>
            <div class="bg-green-50 px-4 py-2 rounded-lg border border-green-100 text-center min-w-[80px]">
                <span class="block text-[10px] text-green-400 uppercase font-bold tracking-wider">Feitas</span>
                <span class="text-xl font-black text-green-700">{{ $completedCount }}</span>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap gap-2 mb-6 bg-gray-50 p-2 rounded-xl border border-gray-100">
        <button wire:click="$set('filter', 'all')" class="flex-1 px-3 py-1.5 text-xs rounded-lg transition {{ $filter === 'all' ? 'bg-white shadow text-indigo-600 font-bold' : 'text-gray-500 hover:bg-gray-100' }}">Todas</button>
        <button wire:click="$set('filter', 'pending')" class="flex-1 px-3 py-1.5 text-xs rounded-lg transition {{ $filter === 'pending' ? 'bg-white shadow text-indigo-600 font-bold' : 'text-gray-500 hover:bg-gray-100' }}">Pendentes</button>
        <button wire:click="$set('filter', 'completed')" class="flex-1 px-3 py-1.5 text-xs rounded-lg transition {{ $filter === 'completed' ? 'bg-white shadow text-indigo-600 font-bold' : 'text-gray-500 hover:bg-gray-100' }}">Feitas</button>
    </div>

    <form wire:submit.prevent="addTask" class="space-y-4 mb-8 p-4 bg-gray-50 rounded-xl border border-gray-200">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
                <input type="text" wire:model.live="title" placeholder="O que tens para fazer?" 
                       class="w-full border-gray-300 rounded-lg focus:ring-indigo-500 @error('title') border-red-500 @enderror">
                @error('title') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
            </div>
            <input type="text" wire:model="description" placeholder="Descrição (opcional)" 
                   class="w-full border-gray-300 rounded-lg focus:ring-indigo-500">
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <input type="date" wire:model="due_date" class="border-gray-300 rounded-lg text-gray-600 focus:ring-indigo-500">

            <select wire:model="priority" class="border-gray-300 rounded-lg focus:ring-indigo-500 font-medium">
                <option value="low">Baixa</option>
                <option value="medium">Média</option>
                <option value="high">Alta 🔥</option>
            </select>

            <button type="submit" wire:loading.attr="disabled" class="{{ $editingTaskId ? 'bg-amber-500 hover:bg-amber-600' : 'bg-indigo-600 hover:bg-indigo-700' }} text-white font-bold py-2 rounded-lg transition shadow-md flex items-center justify-center">
                <span wire:loading.remove wire:target="addTask">
                    {{ $editingTaskId ? 'Atualizar' : 'Adicionar' }}
                </span>
                <span wire:loading wire:target="addTask">A processar...</span>
            </button>
        </div>
        @if($editingTaskId)
            <button type="button" wire:click="cancelEdit" class="w-full mt-2 text-xs text-gray-400 hover:text-gray-600 underline">Cancelar Edição</button>
        @endif
    </form>

    <ul class="space-y-3">
        @forelse($tasks as $task)
            <li class="flex items-center justify-between p-4 bg-white border-l-4 rounded-r-xl shadow-sm hover:shadow-md transition group
                {{ $task->priority === 'high' ? 'border-l-red-500' : ($task->priority === 'medium' ? 'border-l-yellow-400' : 'border-l-blue-400') }}">
                
                <div class="flex items-center gap-4 flex-1">
                    <input type="checkbox" wire:click="toggleTask({{ $task->id }})" {{ $task->status === 'completed' ? 'checked' : '' }} 
                           class="w-5 h-5 text-indigo-600 rounded-full border-gray-300 focus:ring-indigo-500 cursor-pointer transition">
                    
                    <div class="flex-1">
                        <span class="block font-semibold {{ $task->status === 'completed' ? 'line-through text-gray-400' : 'text-gray-800' }}">
                            {{ $task->title }}
                        </span>
                        
                        <div class="flex items-center gap-3 mt-1">
                            @if($task->due_date)
                                <span class="text-[10px] text-gray-400 flex items-center gap-1 bg-gray-50 px-2 py-0.5 rounded">
                                    📅 {{ \Carbon\Carbon::parse($task->due_date)->format('d M') }}
                                </span>
                            @endif
                            <span class="text-[9px] uppercase font-bold tracking-wider {{ $task->priority === 'high' ? 'text-red-600' : ($task->priority === 'medium' ? 'text-yellow-600' : 'text-blue-600') }}">
                                ● {{ $task->priority }}
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                    <button wire:click="editTask({{ $task->id }})" class="p-1 text-gray-300 hover:text-indigo-600 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                    </button>
                    <button wire:click="deleteTask({{ $task->id }})" wire:confirm="Tens a certeza que queres eliminar?" class="p-1 text-gray-300 hover:text-red-500 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    </button>
                </div>
            </li>
        @empty
            <div class="text-center py-10 border-2 border-dashed border-gray-100 rounded-xl">
                <p class="text-gray-400 text-sm italic">Nenhuma tarefa encontrada.</p>
            </div>
        @endforelse
    </ul>
</div>