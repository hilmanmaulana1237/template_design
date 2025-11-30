<div class="min-h-screen bg-gradient-to-br from-zinc-50 via-zinc-100 to-zinc-50 dark:from-zinc-800 dark:via-zinc-800 dark:to-zinc-800" x-data="{ 
    showTaskModal: @entangle('selectedTask'),
    showFilters: false
}">
    <div class="flex h-full w-full flex-1 flex-col gap-6 p-4 md:p-6">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-zinc-900 dark:text-white flex items-center gap-3">
                    <svg class="w-10 h-10 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                    Tugas Aktif Saya
                </h1>
                <p class="text-zinc-600 dark:text-zinc-400 mt-1">Lanjutkan pekerjaan yang sedang berlangsung</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button @click="showFilters = !showFilters" 
                    class="px-4 py-2 rounded-lg bg-white dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 border border-zinc-200 dark:border-zinc-700 hover:bg-zinc-50 dark:hover:bg-zinc-700 transition-all duration-300 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Filter
                </button>
                <a href="{{ route('user.dashboard') }}" wire:navigate class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition-all duration-300 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Cari Tugas Baru
                </a>
            </div>
        </div>

        <!-- Stats Overview -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <!-- Total Active -->
            <div class="bg-white dark:bg-zinc-800 rounded-xl p-4 border border-zinc-200 dark:border-zinc-700 hover:shadow-lg transition-all duration-300">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-zinc-600 dark:text-zinc-400">Tugas Aktif</span>
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                        <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <p class="text-2xl font-bold text-zinc-900 dark:text-white">{{ $stats['total_active'] }}</p>
            </div>

            <!-- In Progress -->
            <div class="bg-white dark:bg-zinc-800 rounded-xl p-4 border border-zinc-200 dark:border-zinc-700 hover:shadow-lg transition-all duration-300">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-zinc-600 dark:text-zinc-400">Dikerjakan</span>
                    <svg class="w-5 h-5 text-orange-600 dark:text-orange-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <p class="text-2xl font-bold text-orange-600 dark:text-orange-400">{{ $stats['in_progress'] }}</p>
            </div>

            <!-- Pending Verification -->
            <div class="bg-white dark:bg-zinc-800 rounded-xl p-4 border border-zinc-200 dark:border-zinc-700 hover:shadow-lg transition-all duration-300">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-zinc-600 dark:text-zinc-400">Direview</span>
                    <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <p class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ $stats['pending_verification'] }}</p>
            </div>

            <!-- Near Deadline -->
            <div class="bg-white dark:bg-zinc-800 rounded-xl p-4 border border-zinc-200 dark:border-zinc-700 hover:shadow-lg transition-all duration-300">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-zinc-600 dark:text-zinc-400">Mendesak</span>
                    <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <p class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $stats['near_deadline'] }}</p>
            </div>
        </div>

        <!-- Filters Panel (Collapsible) -->
        <div x-show="showFilters" x-collapse class="bg-white dark:bg-zinc-800 rounded-xl p-4 border border-zinc-200 dark:border-zinc-700">
            <div class="flex flex-col md:flex-row gap-4">
                <!-- Status Filter -->
                <div class="flex-1">
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-2">Filter Status</label>
                    <div class="flex flex-wrap gap-2">
                        <button wire:click="updateFilter('all')" 
                            class="px-4 py-2 rounded-lg text-sm transition-all {{ $filterStatus === 'all' ? 'bg-blue-600 text-white' : 'bg-zinc-100 dark:bg-zinc-700 text-zinc-700 dark:text-zinc-300 hover:bg-zinc-200 dark:hover:bg-zinc-600' }}">
                            Semua
                        </button>
                        <button wire:click="updateFilter('taken')" 
                            class="px-4 py-2 rounded-lg text-sm transition-all {{ $filterStatus === 'taken' ? 'bg-orange-600 text-white' : 'bg-zinc-100 dark:bg-zinc-700 text-zinc-700 dark:text-zinc-300 hover:bg-zinc-200 dark:hover:bg-zinc-600' }}">
                            Dikerjakan
                        </button>
                        <button wire:click="updateFilter('pending')" 
                            class="px-4 py-2 rounded-lg text-sm transition-all {{ $filterStatus === 'pending' ? 'bg-purple-600 text-white' : 'bg-zinc-100 dark:bg-zinc-700 text-zinc-700 dark:text-zinc-300 hover:bg-zinc-200 dark:hover:bg-zinc-600' }}">
                            Direview
                        </button>
                        <button wire:click="updateFilter('near_deadline')" 
                            class="px-4 py-2 rounded-lg text-sm transition-all {{ $filterStatus === 'near_deadline' ? 'bg-red-600 text-white' : 'bg-zinc-100 dark:bg-zinc-700 text-zinc-700 dark:text-zinc-300 hover:bg-zinc-200 dark:hover:bg-zinc-600' }}">
                            Mendesak
                        </button>
                    </div>
                </div>

                <!-- Sort By -->
                <div class="flex-1">
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-2">Urutkan</label>
                    <div class="flex flex-wrap gap-2">
                        <button wire:click="updateSort('deadline')" 
                            class="px-4 py-2 rounded-lg text-sm transition-all {{ $sortBy === 'deadline' ? 'bg-blue-600 text-white' : 'bg-zinc-100 dark:bg-zinc-700 text-zinc-700 dark:text-zinc-300 hover:bg-zinc-200 dark:hover:bg-zinc-600' }}">
                            Deadline
                        </button>
                        <button wire:click="updateSort('status')" 
                            class="px-4 py-2 rounded-lg text-sm transition-all {{ $sortBy === 'status' ? 'bg-blue-600 text-white' : 'bg-zinc-100 dark:bg-zinc-700 text-zinc-700 dark:text-zinc-300 hover:bg-zinc-200 dark:hover:bg-zinc-600' }}">
                            Status
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tasks List -->
        @if($tasks->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            @foreach($tasks as $userTask)
            @php
                $task = $userTask->task;
                $hoursLeft = $userTask->deadline_at ? $userTask->deadline_at->diffInHours(now()) : null;
                $isUrgent = $hoursLeft && $hoursLeft <= 24;
                $statusColor = match($userTask->status) {
                    'taken' => 'orange',
                    'pending_verification_1', 'pending_verification_2' => 'purple',
                    default => 'blue'
                };
                $statusLabel = match($userTask->status) {
                    'taken' => 'Dikerjakan',
                    'pending_verification_1' => 'Direview 1',
                    'pending_verification_2' => 'Direview 2',
                    default => 'Aktif'
                };
                
                // Format waktu tersisa
                $timeLeft = '';
                if ($hoursLeft !== null) {
                    if ($hoursLeft < 1) {
                        $minutesLeft = round($hoursLeft * 60);
                        $timeLeft = $minutesLeft . ' menit';
                    } elseif ($hoursLeft < 24) {
                        $timeLeft = round($hoursLeft) . ' jam';
                    } else {
                        $daysLeft = round($hoursLeft / 24);
                        $timeLeft = $daysLeft . ' hari';
                    }
                }
            @endphp
            
            <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-hidden hover:shadow-xl transition-all duration-300 group {{ $isUrgent ? 'ring-2 ring-red-500/50' : '' }}">
                <!-- Card Header -->
                <div class="p-5 border-b border-zinc-200 dark:border-zinc-700">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-{{ $statusColor }}-100 dark:bg-{{ $statusColor }}-900/30 text-{{ $statusColor }}-700 dark:text-{{ $statusColor }}-400">
                                    {{ $statusLabel }}
                                </span>
                                @if($task->category)
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-zinc-100 dark:bg-zinc-700 text-zinc-700 dark:text-zinc-300">
                                    {{ $task->category->name }}
                                </span>
                                @endif
                            </div>
                            <h3 class="text-lg font-bold text-zinc-900 dark:text-white mb-1 line-clamp-2 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                {{ $task->title }}
                            </h3>
                            <p class="text-sm text-zinc-600 dark:text-zinc-400 line-clamp-2">
                                {{ $task->description }}
                            </p>
                        </div>
                        <button wire:click="viewTask({{ $userTask->id }})" class="flex-shrink-0 p-2 rounded-lg bg-zinc-100 dark:bg-zinc-700 text-zinc-700 dark:text-zinc-300 hover:bg-blue-100 dark:hover:bg-blue-900/30 hover:text-blue-600 dark:hover:text-blue-400 transition-all">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="p-5">
                    <!-- Progress Indicators -->
                    <div class="space-y-3 mb-4">
                        <!-- Deadline Info -->
                        @if($userTask->deadline_at)
                        <div class="flex items-center justify-between text-sm">
                            <div class="flex items-center gap-2 {{ $isUrgent ? 'text-red-600 dark:text-red-400' : 'text-zinc-600 dark:text-zinc-400' }}">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="font-medium">Deadline:</span>
                            </div>
                            <div class="text-right">
                                <div class="font-semibold {{ $isUrgent ? 'text-red-600 dark:text-red-400 animate-pulse' : 'text-zinc-900 dark:text-white' }}">
                                    {{ $userTask->deadline_at->format('d M Y') }}
                                </div>
                                @if($timeLeft)
                                <div class="text-xs {{ $isUrgent ? 'text-red-600 dark:text-red-400' : 'text-zinc-500 dark:text-zinc-400' }}">
                                    ({{ $timeLeft }} lagi)
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif

                        <!-- Payment Amount -->
                        <div class="flex items-center justify-between text-sm">
                            <div class="flex items-center gap-2 text-zinc-600 dark:text-zinc-400">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path>
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path>
                                </svg>
                                <span class="font-medium">Hadiah:</span>
                            </div>
                            <span class="font-bold text-green-600 dark:text-green-400 text-base">
                                Rp {{ number_format($userTask->payment_amount, 0, ',', '.') }}
                            </span>
                        </div>

                        <!-- Taken Date -->
                        <div class="flex items-center justify-between text-sm text-zinc-600 dark:text-zinc-400">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                                </svg>
                                <span>Diambil:</span>
                            </div>
                            <span>{{ $userTask->taken_at->format('d M Y') }}</span>
                        </div>
                    </div>

                    <!-- Action Button -->
                    <a href="{{ route('user.task.work', ['task' => $task->id]) }}" wire:navigate 
                        class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition-all duration-300 font-medium group">
                        <span>Lanjutkan Tugas</span>
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <!-- Empty State -->
        <div class="flex flex-col items-center justify-center py-16 px-4">
            <div class="w-64 h-64 mb-6 opacity-50">
                <svg viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full text-zinc-300 dark:text-zinc-700">
                    <rect x="40" y="40" width="120" height="140" rx="8" stroke="currentColor" stroke-width="4" fill="none"/>
                    <path d="M60 70H140M60 90H140M60 110H140M60 130H100" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                    <circle cx="150" cy="150" r="30" fill="currentColor" opacity="0.2"/>
                    <path d="M140 150L145 155L160 140" stroke="white" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-zinc-900 dark:text-white mb-2">Belum Ada Tugas Aktif</h3>
            <p class="text-zinc-600 dark:text-zinc-400 text-center mb-6 max-w-md">
                Kamu belum memiliki tugas yang sedang dikerjakan. Cari tugas yang tersedia untuk memulai!
            </p>
            <a href="{{ route('user.dashboard') }}" wire:navigate 
                class="px-6 py-3 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition-all duration-300 flex items-center gap-2 font-medium">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                Cari Tugas
            </a>
        </div>
        @endif
    </div>
</div>
