<?php

namespace App\Livewire;

use App\Models\Task;
use App\Models\UserTask;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;

class TaskWorkWizard extends Component
{
    use WithFileUploads;

    public Task $task;
    public ?UserTask $userTask = null;
    public $currentStep = 1;

    // Timer for proof 1 submission (10 minutes)
    public $proof1Deadline;
    public $timeRemaining;
    public $isProof1Expired = false;

    // Step 1: Task Details & Instructions
    public $understoodInstructions = false;

    // Step 2: Upload Proof 1
    public $proof1Files = [];
    public $proof1Description = '';

    // Step 3: Upload Proof 2 (after verification 1)
    public $proof2Files = [];
    public $proof2Description = '';

    // Step 4: Completion
    public $completionNotes = '';

    protected $rules = [
        'proof1Files.*' => 'required|file|max:10240', // 10MB max
        'proof1Description' => 'required|min:10',
        'proof2Files.*' => 'nullable|file|max:10240',
        'proof2Description' => 'nullable|min:10',
        'completionNotes' => 'nullable|string',
        'understoodInstructions' => 'required|accepted',
    ];

    protected $messages = [
        'understoodInstructions.required' => 'You must confirm that you understand the instructions.',
        'understoodInstructions.accepted' => 'You must confirm that you understand the instructions.',
        'proof1Files.*.required' => 'Please upload at least one proof file.',
        'proof1Files.*.file' => 'The uploaded file must be a valid file.',
        'proof1Files.*.max' => 'Each file must not exceed 10MB.',
        'proof1Description.required' => 'Please provide a description of your work.',
        'proof1Description.min' => 'Description must be at least 10 characters.',
        'proof2Files.*.file' => 'The uploaded file must be a valid file.',
        'proof2Files.*.max' => 'Each file must not exceed 10MB.',
        'proof2Description.min' => 'Description must be at least 10 characters.',
    ];

    public function mount(Task $task)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $this->task = $task;

        // Get or create user task with fresh data
        $this->userTask = UserTask::where('task_id', $task->id)
            ->where('user_id', Auth::id())
            ->first();

        // If no UserTask exists, redirect back to dashboard
        if (!$this->userTask) {
            session()->flash('error', 'Task tidak ditemukan atau Anda belum mengambil task ini.');
            return redirect()->route('user.dashboard');
        }

        // Calculate proof 1 deadline (10 minutes from taken_at)
        // Use copy() to avoid modifying the original taken_at timestamp
        $this->proof1Deadline = $this->userTask->taken_at->copy()->addMinutes(10);
        $this->checkProof1Timeout();

        // Check if task was rejected and should be redirected with feedback
        $isRejected = $this->isTaskRejectedAndCancelled();

        if ($isRejected) {
            // Don't redirect immediately, let user see the feedback in wizard
        }

        // Check if task was completed by admin - allow access to view completion details
        $isCompleted = $this->isTaskCompletedByAdmin();

        if ($isCompleted) {
            // Don't redirect completed tasks - let users see the completion details
            // Just set the step to show completion info
        }

        // Set current step based on status
        $this->setCurrentStepFromStatus();
    }

    public function checkProof1Timeout()
    {
        // Only check timeout if still in taken status and no proof 1 submitted yet
        if (
            $this->userTask->status === UserTask::STATUS_TAKEN &&
            !$this->userTask->verification_1_status
        ) {
            $now = now();

            if ($now->greaterThan($this->proof1Deadline)) {
                // Mark task as failed due to timeout
                $this->userTask->update([
                    'status' => UserTask::STATUS_FAILED,
                    'cancelled_at' => $now,
                    'verification_1_status' => 'Failed: Did not submit proof 1 within 10 minutes deadline. Task automatically cancelled at ' . $now->format('Y-m-d H:i:s'),
                    'failed_count' => ($this->userTask->failed_count ?? 0) + 1,
                ]);

                $this->isProof1Expired = true;
                session()->flash('error', 'Waktu habis! Anda tidak mensubmit proof 1 dalam 10 menit. Task dibatalkan.');
                return redirect()->route('user.dashboard');
            }

            // Calculate time remaining in seconds (positive value)
            $this->timeRemaining = max(0, $now->diffInSeconds($this->proof1Deadline, false));
        } else {
            // If not in taken status or proof already submitted, set time remaining to 0
            $this->timeRemaining = 0;
        }
    }

    public function canCancelTask()
    {
        // Cannot cancel if:
        // 1. Already submitted proof 1 and waiting for verification
        // 2. Proof 1 approved and in verification 2 stage
        // 3. Completed
        return !in_array($this->userTask->status, [
            UserTask::STATUS_PENDING_VERIFICATION_1,
            UserTask::STATUS_PENDING_VERIFICATION_2,
            UserTask::STATUS_COMPLETED,
        ]);
    }

    private function setCurrentStepFromStatus()
    {
        switch ($this->userTask->status) {
            case UserTask::STATUS_TAKEN:
                // If we have verification_1_status data but still taken, it means rejected
                if ($this->userTask->verification_1_status && strpos($this->userTask->verification_1_status, 'Rejected') !== false) {
                    $this->currentStep = 2; // Allow resubmission stage 1
                } else {
                    $this->currentStep = 1;
                }
                break;
            case UserTask::STATUS_PENDING_VERIFICATION_1:
                $this->currentStep = 2; // Waiting for admin approval on stage 1
                break;
            case UserTask::STATUS_PENDING_VERIFICATION_2:
                // Cek apakah sudah submit proof2 atau belum
                if ($this->userTask->verification_2_status && strpos($this->userTask->verification_2_status, 'Submitted') !== false) {
                    $this->currentStep = 3; // Sudah submit, waiting approval
                } else {
                    $this->currentStep = 3; // Bisa submit stage 2 proof
                }
                break;
            case UserTask::STATUS_COMPLETED:
                $this->currentStep = 4;
                break;
            case UserTask::STATUS_FAILED:
                // If task failed due to rejection, show final step with feedback
                if (
                    ($this->userTask->verification_1_status && strpos($this->userTask->verification_1_status, 'Rejected by admin') !== false) ||
                    ($this->userTask->verification_2_status && strpos($this->userTask->verification_2_status, 'Rejected by admin') !== false)
                ) {
                    $this->currentStep = 4; // Show final step with feedback
                } else {
                    // Other failed tasks go back to stage that failed for retry
                    if ($this->userTask->verification_2_status && strpos($this->userTask->verification_2_status, 'Rejected') !== false) {
                        $this->currentStep = 3; // Failed at stage 2
                    } else {
                        $this->currentStep = 2; // Failed at stage 1
                    }
                }
                break;
            default:
                $this->currentStep = 1;
        }
    }

    public function nextStep()
    {
        $this->validateCurrentStep();

        if ($this->currentStep < 4) {
            $this->currentStep++;
            $this->dispatch('toast', [
                'message' => 'Proceeding to ' . $this->getStepTitle(),
                'type' => 'success'
            ]);
        }
    }

    public function previousStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
            $this->dispatch('toast', [
                'message' => 'Returned to ' . $this->getStepTitle(),
                'type' => 'info'
            ]);
        }
    }

    private function validateCurrentStep()
    {
        switch ($this->currentStep) {
            case 1:
                $this->validate([
                    'understoodInstructions' => 'required|accepted'
                ], [
                    'understoodInstructions.required' => 'You must confirm that you understand the instructions.',
                    'understoodInstructions.accepted' => 'You must confirm that you understand the instructions.',
                ]);
                break;
            case 2:
                if ($this->canSubmitProof1()) {
                    $this->validate([
                        'proof1Files.*' => 'required|file|max:10240',
                        'proof1Description' => 'required|min:10'
                    ]);
                }
                break;
            case 3:
                if ($this->canSubmitProof2()) {
                    $this->validate([
                        'proof2Files.*' => 'required|file|max:10240',
                        'proof2Description' => 'required|min:10'
                    ]);
                }
                break;
        }
    }

    public function submitProof1()
    {
        $this->validate([
            'proof1Files.*' => 'required|file|max:10240',
            'proof1Description' => 'required|min:10'
        ]);

        try {
            // Upload files
            $uploadedFiles = [];
            foreach ($this->proof1Files as $file) {
                $path = $file->store('task-proofs/' . $this->task->id . '/verification-1', 'public');
                $uploadedFiles[] = $path;
            }

            // Update user task - pisahkan file paths dan status untuk avoid VARCHAR limit
            $this->userTask->update([
                'status' => UserTask::STATUS_PENDING_VERIFICATION_1,
                'verification_1_status' => 'Submitted at ' . now()->format('Y-m-d H:i:s') . '. Description: ' . $this->proof1Description,
                'verification_1_files' => $uploadedFiles, // Laravel Model Cast will auto-encode to JSON
            ]);

            $this->dispatch('toast', [
                'message' => 'Stage 1 proof submitted successfully! Waiting for admin verification.',
                'type' => 'success'
            ]);

            $this->setCurrentStepFromStatus();

            // Refresh component state
            $this->userTask->refresh();
        } catch (\Exception $e) {
            $this->dispatch('toast', [
                'message' => 'Error submitting proof: ' . $e->getMessage(),
                'type' => 'error'
            ]);
        }
    }

    public function submitProof2()
    {
        $this->validate([
            'proof2Files.*' => 'required|file|max:10240',
            'proof2Description' => 'required|min:10'
        ]);

        try {
            // Upload files
            $uploadedFiles = [];
            foreach ($this->proof2Files as $file) {
                $path = $file->store('task-proofs/' . $this->task->id . '/verification-2', 'public');
                $uploadedFiles[] = $path;
            }

            // Update user task - pisahkan file paths dan status untuk avoid VARCHAR limit
            $this->userTask->update([
                'status' => UserTask::STATUS_PENDING_VERIFICATION_2,
                'verification_2_status' => 'Submitted at ' . now()->format('Y-m-d H:i:s') . '. Description: ' . $this->proof2Description,
                'verification_2_files' => $uploadedFiles, // Laravel Model Cast will auto-encode to JSON
            ]);

            // Reset form fields for proof 2
            $this->reset(['proof2Files', 'proof2Description']);

            $this->dispatch('toast', [
                'message' => 'Stage 2 proof submitted successfully! Awaiting final admin verification.',
                'type' => 'success'
            ]);

            $this->setCurrentStepFromStatus();

            // Refresh component state
            $this->userTask->refresh();
        } catch (\Exception $e) {
            $this->dispatch('toast', [
                'message' => 'Error submitting proof: ' . $e->getMessage(),
                'type' => 'error'
            ]);
        }
    }

    public function cancelTask()
    {
        try {
            // Check if cancellation is allowed
            if (!$this->canCancelTask()) {
                session()->flash('error', 'Tidak dapat membatalkan task setelah submit proof untuk verifikasi.');
                return;
            }

            // Validate user task exists
            if (!$this->userTask) {
                $this->dispatch('redirect-to-dashboard');
                return;
            }

            // Update current user task status and reset verification data
            $updated = $this->userTask->update([
                'status' => UserTask::STATUS_CANCELLED,
                'cancelled_at' => now(),
                // Reset semua verification status dan timestamps
                'verification_1_status' => null,
                'verification_2_status' => null,
                'verification_1_approved_at' => null,
                'verification_2_approved_at' => null,
                'verification_1_approved_by' => null,
                'verification_2_approved_by' => null,
                'completed_at' => null,
                'payment_amount' => null,
                'payment_status' => UserTask::PAYMENT_PENDING,
                'payment_verified_by_admin_id' => null,
                'payment_verified_at' => null,
            ]);

            // Make sure no other active user_tasks are holding this task
            // mark them as failed and reset their verification fields so task becomes available
            \App\Models\UserTask::where('task_id', $this->task->id)
                ->whereIn('status', [UserTask::STATUS_TAKEN, UserTask::STATUS_PENDING_VERIFICATION_1, UserTask::STATUS_PENDING_VERIFICATION_2])
                ->where('id', '!=', $this->userTask->id)
                ->update([
                    'status' => UserTask::STATUS_FAILED,
                    'failed_count' => DB::raw('COALESCE(failed_count, 0) + 1'),
                    'verification_1_status' => null,
                    'verification_2_status' => null,
                    'verification_1_approved_at' => null,
                    'verification_2_approved_at' => null,
                    'verification_1_approved_by' => null,
                    'verification_2_approved_by' => null,
                    'payment_status' => UserTask::PAYMENT_PENDING,
                    'payment_amount' => null,
                ]);

            if ($updated) {
                session()->flash('success', 'Task cancelled successfully and released to pool.');
                $this->dispatch('redirect-to-dashboard');
            } else {
                $this->dispatch('toast', [
                    'message' => 'Failed to cancel task.',
                    'type' => 'error'
                ]);
            }
        } catch (\Exception $e) {
            $this->dispatch('toast', [
                'message' => 'Error cancelling task: ' . $e->getMessage(),
                'type' => 'error'
            ]);
            $this->dispatch('redirect-to-dashboard');
        }
    }

    public function getStepTitle()
    {
        return match ($this->currentStep) {
            1 => 'Task Instructions',
            2 => 'Upload Proof Stage 1',
            3 => 'Upload Proof Stage 2',
            4 => 'Completed',
            default => 'Unknown'
        };
    }

    public function getStepLabel($step)
    {
        return match ($step) {
            1 => 'Instructions',
            2 => 'Proof 1',
            3 => 'Proof 2',
            4 => 'Complete',
            default => 'Step ' . $step
        };
    }

    public function canSubmitProof1()
    {
        // Jika task sudah dikembalikan ke pool, tidak bisa submit lagi
        if ($this->isTaskReturnedToPool()) {
            return false;
        }

        // Jika sudah submit proof1 dan sedang waiting verification, tidak bisa submit lagi
        if (
            $this->userTask->verification_1_status &&
            strpos($this->userTask->verification_1_status, 'Submitted') !== false &&
            strpos($this->userTask->verification_1_status, 'Approved') === false &&
            strpos($this->userTask->verification_1_status, 'Rejected') === false
        ) {
            return false;
        }

        return in_array($this->userTask->status, [UserTask::STATUS_TAKEN, UserTask::STATUS_FAILED]);
    }

    public function canSubmitProof2()
    {
        // Jika task sudah dikembalikan ke pool, tidak bisa submit lagi
        if ($this->isTaskReturnedToPool()) {
            return false;
        }

        // Jika sudah submit proof2 dan sedang waiting verification, tidak bisa submit lagi
        if (
            $this->userTask->verification_2_status &&
            strpos($this->userTask->verification_2_status, 'Submitted') !== false &&
            strpos($this->userTask->verification_2_status, 'Approved') === false &&
            strpos($this->userTask->verification_2_status, 'Rejected') === false
        ) {
            return false;
        }

        // Bisa submit proof2 jika:
        // 1. Status pending_verification_2 (sudah diapprove stage 1 oleh admin)
        // 2. Atau status failed tapi verification_2_status sudah ada (reject stage 2, bisa resubmit)
        return $this->userTask->status === UserTask::STATUS_PENDING_VERIFICATION_2 ||
            ($this->userTask->status === UserTask::STATUS_FAILED &&
                $this->userTask->verification_2_status &&
                strpos($this->userTask->verification_2_status, 'Rejected') !== false);
    }

    public function isWaitingVerification1()
    {
        // Jika task sudah dikembalikan ke pool, tidak waiting lagi
        if ($this->isTaskReturnedToPool()) {
            return false;
        }

        return $this->userTask->status === UserTask::STATUS_PENDING_VERIFICATION_1;
    }

    public function isWaitingVerification2()
    {
        // Jika task sudah dikembalikan ke pool, tidak waiting lagi
        if ($this->isTaskReturnedToPool()) {
            return false;
        }

        // Waiting verification 2 jika sudah submit proof2 tapi belum approved
        return $this->userTask->status === UserTask::STATUS_PENDING_VERIFICATION_2 &&
            $this->userTask->verification_2_status &&
            strpos($this->userTask->verification_2_status, 'Submitted') !== false;
    }

    public function isCompleted()
    {
        // Task is only truly completed if status is completed AND payment is marked as success
        return $this->userTask->status === UserTask::STATUS_COMPLETED &&
            $this->userTask->payment_status === 'success';
    }

    public function isCompletedButAwaitingPayment()
    {
        // Task work is completed but payment is still pending/processing
        return $this->userTask->status === UserTask::STATUS_COMPLETED &&
            in_array($this->userTask->payment_status, ['pending', 'failed']);
    }

    public function isFailed()
    {
        return $this->userTask->status === UserTask::STATUS_FAILED;
    }

    public function getVerificationMessage()
    {
        // Check for any rejection message regardless of current status
        if ($this->userTask->verification_2_status && strpos($this->userTask->verification_2_status, 'Rejected') !== false) {
            return $this->userTask->verification_2_status;
        } elseif ($this->userTask->verification_1_status && strpos($this->userTask->verification_1_status, 'Rejected') !== false) {
            return $this->userTask->verification_1_status;
        }

        // For failed status, return any available message
        if ($this->userTask->status === UserTask::STATUS_FAILED) {
            if ($this->userTask->verification_2_status) {
                return $this->userTask->verification_2_status;
            } elseif ($this->userTask->verification_1_status) {
                return $this->userTask->verification_1_status;
            }
        }

        return null;
    }

    public function isTaskReturnedToPool()
    {
        return $this->userTask->status === UserTask::STATUS_FAILED &&
            $this->userTask->cancelled_at !== null &&
            (
                ($this->userTask->verification_1_status &&
                    strpos($this->userTask->verification_1_status, 'Task returned to available pool') !== false) ||
                ($this->userTask->verification_2_status &&
                    strpos($this->userTask->verification_2_status, 'Task returned to available pool') !== false)
            );
    }

    public function isTaskRejectedAndCancelled()
    {
        return $this->userTask->status === UserTask::STATUS_FAILED &&
            (
                ($this->userTask->verification_1_status &&
                    strpos($this->userTask->verification_1_status, 'Rejected by admin') !== false) ||
                ($this->userTask->verification_2_status &&
                    strpos($this->userTask->verification_2_status, 'Rejected by admin') !== false)
            );
    }

    public function isTaskCompletedByAdmin()
    {
        return $this->userTask->status === UserTask::STATUS_COMPLETED &&
            $this->userTask->completed_at !== null &&
            (
                ($this->userTask->verification_2_status &&
                    strpos($this->userTask->verification_2_status, 'Approved by admin') !== false) ||
                ($this->userTask->verification_1_status &&
                    strpos($this->userTask->verification_1_status, 'Approved by admin') !== false &&
                    $this->userTask->verification_2_status &&
                    strpos($this->userTask->verification_2_status, 'Approved by admin') !== false)
            );
    }

    public function getRejectionFeedback()
    {
        if ($this->userTask->verification_2_status && strpos($this->userTask->verification_2_status, 'Rejected by admin') !== false) {
            // Extract reason from verification_2_status
            preg_match('/Rejected by admin at .+?\. (.+)$/', $this->userTask->verification_2_status, $matches);
            return isset($matches[1]) ? $matches[1] : 'Tidak ada detail feedback.';
        } elseif ($this->userTask->verification_1_status && strpos($this->userTask->verification_1_status, 'Rejected by admin') !== false) {
            // Extract reason from verification_1_status
            preg_match('/Rejected by admin at .+?\. (.+)$/', $this->userTask->verification_1_status, $matches);
            return isset($matches[1]) ? $matches[1] : 'Tidak ada detail feedback.';
        }
        return 'Tidak ada feedback ditemukan.';
    }

    public function render()
    {
        // Add safety check  
        if (!$this->task || !$this->userTask) {
            return redirect()->route('user.dashboard');
        }

        return view('livewire.task-work-wizard');
    }

    public function refreshUserTask()
    {
        // Force refresh user task data from database
        $this->userTask = $this->userTask->fresh();
    }
}
