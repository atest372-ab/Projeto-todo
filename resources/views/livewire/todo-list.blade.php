<div class="p-6 bg-white shadow-xl rounded-2xl border-2 border-gray-300">
    <style>
        input, select, textarea {
            color: #000000 !important; /* Texto Preto Puro */
            background-color: #ffffff !important; /* Fundo Branco Puro */
            opacity: 1 !important;
        }
        input::placeholder {
            color: #6b7280 !important; /* Placeholder Cinza Escuro */
        }
    </style>
    
    @if (session()->has('message'))
        <div class="mb-4 p-3 bg-green-100 text-green-900 rounded-lg text-sm font-black border-2 border-green-300">
            {{ session('message') }}
        </div>
    @endif

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4 border-b-2 border-gray-200 pb-6">
        <div>
            <h2 class="text-3xl font-black text-gray-950">As Minhas Tarefas</h2>
            <p class="text-sm text-gray-600 font-bold">Gestão de Atividades Diárias</p>
        </div>
        
        <div class="flex gap-4">
            <div class="bg-indigo-700 px-4 py-2 rounded-xl text-center min-w-[90px] shadow-md border border-indigo-800">
                <span class="block text-[10px] text-indigo-100 uppercase font-black">Total</span>
                <span class="text-2xl font-black text-white">{{ $totalCount }}</span>
            </div>
            <div class="bg-emerald-600 px-4 py-2 rounded-xl text-center min-w-[90px] shadow-md border border-emerald-700">
                <span class="block text-[10px] text-emerald-50 uppercase font-black">Feitas</span>
                <span class="text-2xl font-black text-white">{{ $completedCount }}</span>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap gap-2 mb-8 bg-gray-200 p-2 rounded-xl border-2 border-gray-300">
        <button wire:click="$set('filter', 'all')" class="flex-1 px-3 py-2 text-xs rounded-lg transition font-black {{ $filter === 'all' ? 'bg-white shadow-md text-indigo-800' : 'text-gray-700 hover:bg-gray-300' }}">TODAS</button>
        <button wire:click="$set('filter', 'pending')" class="flex-1 px-3 py-2 text-xs rounded-lg transition font-black {{ $filter === 'pending' ? 'bg-white shadow-md text-indigo-800' : 'text-gray-700 hover:bg-gray-300' }}">PENDENTES</button>
        <button wire:click="$set('filter', 'completed')" class="flex-1 px-3 py-2 text-xs rounded-lg transition font-black {{ $filter === 'completed' ? 'bg-white shadow-md text-indigo-800' : 'text-gray-700 hover:bg-gray-300' }}">FEITAS</button>
    </div>

    <form wire:submit.prevent="addTask" class="space-y-4 mb-10 p-6 bg-gray-100 rounded-2xl border-2 border-gray-300 shadow-inner">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="space-y-1">
                <label class="text-xs font-black text-gray-950 ml-1 uppercase">Título da Tarefa</label>
                <input type="text" wire:model.live="title" placeholder="O que tens para fazer?" 
                       class="w-full border-2 border-gray-400 bg-white text-gray-950 font-bold rounded-xl focus:ring-4 focus:ring-indigo-200 shadow-sm @error('title') border-red-600 @enderror">
                @error('title') <span class="text-red-700 text-xs font-black italic">{{ $message }}</span> @enderror
            </div>
            <div class="space-y-1">
                <label class="text-xs font-black text-gray-950 ml-1 uppercase">Descrição (Opcional)</label>
                <input type="text" wire:model="description" placeholder="Ex: Detalhes importantes..." 
                       class="w-full border-2 border-gray-400 bg-white text-gray-950 font-bold rounded-xl focus:ring-4 focus:ring-indigo-200 shadow-sm">
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            <div class="space-y-1">
                <label class="text-xs font-black text-gray-950 ml-1 uppercase">Data Limite</label>
                <input type="date" wire:model="due_date" class="w-full border-2 border-gray-400 bg-white text-gray-950 font-bold rounded-xl focus:ring-4 focus:ring-indigo-200 shadow-sm">
            </div>

            <div class="space-y-1">
                <label class="text-xs font-black text-gray-950 ml-1 uppercase">Prioridade</label>
                <select wire:model="priority" class="w-full border-2 border-gray-400 bg-white text-gray-950 font-black rounded-xl focus:ring-4 focus:ring-indigo-200 shadow-sm">
                    <option value="low">BAIXA</option>
                    <option value="medium">MÉDIA</option>
                    <option value="high">ALTA 🔥</option>
                </select>
            </div>

            <button type="submit" wire:loading.attr="disabled" class="w-full {{ $editingTaskId ? 'bg-amber-600 hover:bg-amber-700' : 'bg-indigo-700 hover:bg-indigo-800' }} text-white font-black py-4 rounded-xl transition shadow-xl border-b-4 border-black/20 flex items-center justify-center gap-2 text-sm tracking-widest uppercase">
                <span wire:loading.remove wire:target="addTask">
                    {{ $editingTaskId ? '💾 Atualizar' : '➕ Adicionar' }}
                </span>
                <span wire:loading wire:target="addTask" class="flex items-center gap-2">
                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    A PROCESSAR...
                </span>
            </button>
        </div>
    </form>

    <ul class="space-y-4">
        @forelse($tasks as $task)
            <li class="flex items-center justify-between p-5 bg-white border-2 border-gray-200 rounded-2xl shadow-sm hover:border-indigo-300 transition group relative overflow-hidden">
                <div class="absolute left-0 top-0 bottom-0 w-2 {{ $task->priority === 'high' ? 'bg-red-600' : ($task->priority === 'medium' ? 'bg-amber-500' : 'bg-blue-600') }}"></div>
                
                <div class="flex items-center gap-5 flex-1 ml-3">
                    <input type="checkbox" wire:click="toggleTask({{ $task->id }})" {{ $task->status === 'completed' ? 'checked' : '' }} 
                           class="w-7 h-7 text-indigo-700 rounded-lg border-2 border-gray-400 focus:ring-indigo-500 cursor-pointer transition">
                    
                    <div class="flex-1">
                        <span class="block text-xl font-black {{ $task->status === 'completed' ? 'line-through text-gray-400' : 'text-gray-950' }}">
                            {{ $task->title }}
                        </span>
                        @if($task->description)
                            <p class="text-sm font-bold text-gray-600">{{ $task->description }}</p>
                        @endif
                        
                        <div class="flex flex-wrap items-center gap-3 mt-2">
                            @if($task->due_date)
                                <span class="text-[11px] font-black text-gray-700 bg-gray-200 px-2 py-1 rounded-md border border-gray-300">
                                    📅 {{ \Carbon\Carbon::parse($task->due_date)->format('d/m/Y') }}
                                </span>
                            @endif
                            <span class="text-[10px] uppercase font-black tracking-widest px-3 py-1 rounded-full {{ $task->priority === 'high' ? 'bg-red-100 text-red-700 border border-red-200' : ($task->priority === 'medium' ? 'bg-amber-100 text-amber-700 border border-amber-200' : 'bg-blue-100 text-blue-700 border border-blue-200') }}">
                                {{ $task->priority }}
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center gap-3">
                    <button wire:click="editTask({{ $task->id }})" class="p-2 text-gray-500 hover:text-indigo-700 hover:bg-indigo-50 border-2 border-transparent hover:border-indigo-200 rounded-xl transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                    </button>
                    <button wire:click="deleteTask({{ $task->id }})" wire:confirm="Tens a certeza?" class="p-2 text-gray-500 hover:text-red-700 hover:bg-red-50 border-2 border-transparent hover:border-red-200 rounded-xl transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    </button>
                </div>
            </li>
        @empty
            <div class="text-center py-20 bg-gray-100 border-4 border-dashed border-gray-300 rounded-3xl">
                <span class="text-6xl block mb-4">📋</span>
                <p class="text-gray-950 font-black text-xl uppercase tracking-tighter">A tua lista está vazia!</p>
                <p class="text-gray-600 font-bold mt-1">Começa por adicionar uma tarefa acima.</p>
            </div>
        @endforelse
    </ul>
</div>