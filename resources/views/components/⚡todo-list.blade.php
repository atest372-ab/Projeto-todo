<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Task;

class TodoList extends Component
{
    public $title = '';
    public $priority = 'medium';

    protected $rules = [
        'title' => 'required|min:3',
        'priority' => 'required|in:low,medium,high',
    ];

    public function addTask()
    {
        $this->validate();

        auth()->user()->tasks()->create([
            'title' => $this->title,
            'priority' => $this->priority,
            'status' => 'pending',
        ]);

        $this->reset(['title', 'priority']);
    }

    public function toggleTask(Task $task)
    {
        $task->update([
            'status' => $task->status === 'pending' ? 'completed' : 'pending'
        ]);
    }

    public function deleteTask(Task $task)
    {
        $task->delete();
    }

    public function render()
    {
        return view('livewire.todo-list', [
            'tasks' => auth()->user()->tasks()->latest()->get()
        ]);
    }
}