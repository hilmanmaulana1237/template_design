<?php

namespace App\Livewire;

use App\Models\UserTask;
use App\Services\CacheService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Layout;

class MyTasks extends Component
{
    public $selectedTask = null;
    public $sortBy = 'deadline'; // deadline, priority, status
    public $filterStatus = 'all'; // all, taken, pending, near_deadline

    #[Layout('components.layouts.app')]
    public function render()
    {
        $userId = Auth::id();

        // Get active tasks with caching
        $activeTasks = CacheService::remember(
            CacheService::userKey($userId, 'my_active_tasks'),
            function () use ($userId) {
                return UserTask::with(['task.category'])
                    ->where('user_id', $userId)
                    ->whereIn('status', ['taken', 'pending_verification_1', 'pending_verification_2'])
                    ->orderBy('deadline_at', 'asc')
                    ->get();
            },
            5
        );

        // Apply filters
        $filteredTasks = $activeTasks;

        if ($this->filterStatus !== 'all') {
            $filteredTasks = $activeTasks->filter(function ($userTask) {
                return match ($this->filterStatus) {
                    'taken' => $userTask->status === 'taken',
                    'pending' => in_array($userTask->status, ['pending_verification_1', 'pending_verification_2']),
                    'near_deadline' => $userTask->deadline_at && $userTask->deadline_at->diffInHours(now()) <= 24,
                    default => true
                };
            });
        }

        // Apply sorting
        $sortedTasks = $filteredTasks->sortBy(function ($userTask) {
            return match ($this->sortBy) {
                'deadline' => $userTask->deadline_at,
                'status' => $userTask->status,
                default => $userTask->created_at
            };
        });

        // Calculate stats
        $stats = [
            'total_active' => $activeTasks->count(),
            'in_progress' => $activeTasks->where('status', 'taken')->count(),
            'pending_verification' => $activeTasks->whereIn('status', ['pending_verification_1', 'pending_verification_2'])->count(),
            'near_deadline' => $activeTasks->filter(fn($t) => $t->deadline_at && $t->deadline_at->diffInHours(now()) <= 24)->count(),
            'potential_earnings' => $activeTasks->sum('payment_amount'),
        ];

        return view('livewire.my-tasks', [
            'tasks' => $sortedTasks,
            'stats' => $stats,
        ]);
    }

    public function viewTask($taskId)
    {
        $this->selectedTask = $taskId;
    }

    public function closeModal()
    {
        $this->selectedTask = null;
    }

    public function updateSort($sortBy)
    {
        $this->sortBy = $sortBy;
    }

    public function updateFilter($status)
    {
        $this->filterStatus = $status;
    }
}
