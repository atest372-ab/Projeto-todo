<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class TodoList extends Component
{
    // Propriedades do formulário
    public $title = '';
    public $description = '';
    public $priority = 'medium';
    public $due_date = '';

    // Controle de Edição
    public $editingTaskId = null;

    // Filtros e Ordenação
    public $filter = 'all';
    public $priorityFilter = 'all';
    public $sortDate = 'asc';

    protected function rules()
    {
        return [
            'title' => 'required|min:3|max:50', // Limite para integridade da UI
            'description' => 'nullable|max:255',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date|after_or_equal:today', // Evita prazos no passado
        ];
    }

    public function editTask($id)
    {
        // Segurança: Só encontra se a tarefa pertencer ao utilizador autenticado
        $task = Auth::user()->tasks()->findOrFail($id);

        $this->editingTaskId = $id;
        $this->title = $task->title;
        $this->description = $task->description;
        $this->due_date = $task->due_date;
        $this->priority = $task->priority;
    }

    public function cancelEdit()
    {
        $this->reset(['editingTaskId', 'title', 'description', 'due_date', 'priority']);
        $this->resetValidation(); // Limpa mensagens de erro ao cancelar
    }

    public function addTask()
    {
        $this->validate();

        if ($this->editingTaskId) {
            $task = Auth::user()->tasks()->findOrFail($this->editingTaskId);
            $task->update([
                'title' => $this->title,
                'description' => $this->description,
                'due_date' => $this->due_date ?: null,
                'priority' => $this->priority,
            ]);
            session()->flash('message', 'Tarefa atualizada com sucesso! ✅');
        } else {
            Auth::user()->tasks()->create([
                'title' => $this->title,
                'description' => $this->description,
                'priority' => $this->priority,
                'due_date' => $this->due_date ?: null,
                'status' => 'pending',
            ]);
            session()->flash('message', 'Tarefa adicionada com sucesso! 🚀');
        }

        $this->cancelEdit();
    }

    public function toggleTask(Task $task)
    {
        // Validação de segurança simples
        if ($task->user_id !== Auth::id()) return;

        $task->update([
            'status' => $task->status === 'pending' ? 'completed' : 'pending'
        ]);
        
        session()->flash('message', 'Estado da tarefa atualizado!');
    }

    public function deleteTask(Task $task)
    {
        // Validação de segurança simples
        if ($task->user_id !== Auth::id()) return;

        $task->delete();
        session()->flash('message', 'Tarefa eliminada com sucesso.');
    }

    public function render()
    {
        $query = Auth::user()->tasks();

        // Filtro de Estado
        if ($this->filter === 'pending') {
            $query->where('status', 'pending');
        } elseif ($this->filter === 'completed') {
            $query->where('status', 'completed');
        }

        // Filtro de Prioridade
        if ($this->priorityFilter !== 'all') {
            $query->where('priority', $this->priorityFilter);
        }

        // Ordenação Dinâmica
        // Primeiro pela prioridade (High -> Medium -> Low), depois pela data escolhida
        $tasks = $query->orderByRaw("FIELD(priority, 'high', 'medium', 'low')")
                       ->orderBy('due_date', $this->sortDate)
                       ->get();

        return view('livewire.todo-list', [
            'tasks' => $tasks,
            'totalCount' => Auth::user()->tasks()->count(),
            'completedCount' => Auth::user()->tasks()->where('status', 'completed')->count()
        ]);
    }
}