<div>
    <!-- Android/Mobile View -->
    <div class="block sm:hidden">
        <div class="flex h-full w-full flex-1 flex-col gap-4 p-3 text-base-content">
            @if($viewMode === 'categories')
                <!-- Header -->
                <div class="flex flex-col gap-3">
                    <div class="space-y-1">
                        <h1 class="text-2xl font-bold text-accent">Pilih Kategori Task</h1>
                        <p class="text-sm text-muted-foreground">Pilih kategori untuk melihat task yang tersedia</p>
                    </div>
                    <div class="flex items-center justify-end">
                        <a href="{{ route('user.history') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-700 transition-colors w-full justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Task History
                        </a>
                    </div>
                </div>
                <!-- Category Cards -->
                <div class="grid grid-cols-1 gap-4">
                    @forelse($categories as $category)
                        <div 
                            wire:click="selectCategory({{ $category->id }})"
                            class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 p-4 hover:shadow-lg dark:hover:shadow-zinc-900/20 transition-all duration-200 cursor-pointer group hover:border-blue-300 dark:hover:border-blue-600">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 from-blue-500 to-purple-600 rounded-lg flex items-center justify-center text-white font-bold text-lg group-hover:scale-110 transition-transform duration-200">
                                    {{ strtoupper(substr($category->name, 0, 2)) }}
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-bold text-base text-zinc-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                        {{ $category->name }}
                                    </h3>
                                    <p class="text-xs text-zinc-600 dark:text-zinc-400">
                                        {{ $category->available_tasks_count }} task tersedia
                                    </p>
                                </div>
                                <div class="w-8 h-8 bg-zinc-100 dark:bg-zinc-700 rounded-full flex items-center justify-center group-hover:bg-blue-100 dark:group-hover:bg-blue-900 transition-colors">
                                    <svg class="w-4 h-4 text-zinc-600 dark:text-zinc-400 group-hover:text-blue-600 dark:group-hover:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </div>
                            </div>
                            @if($category->description)
                                <p class="mt-2 text-xs text-zinc-600 dark:text-zinc-400 line-clamp-2">
                                    {{ $category->description }}
                                </p>
                            @endif
                        </div>
                    @empty
                        <div class="col-span-full">
                            <div class="text-center py-8">
                                <div class="w-16 h-16 bg-zinc-100 dark:bg-zinc-800 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-8 h-8 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                </div>
                                <h3 class="text-base font-medium text-zinc-900 dark:text-white mb-1">Tidak Ada Kategori Dengan Task Tersedia</h3>
                                <p class="text-sm text-zinc-600 dark:text-zinc-400">Saat ini belum ada kategori yang memiliki task tersedia.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            @else
                <!-- Header for Tasks View -->
                <div class="flex flex-col gap-3">
                    <div class="flex items-center gap-2">
                        <button wire:click="backToCategories" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-700 transition-colors flex-1 justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"></path></svg>
                            Kembali
                        </button>
                        <div class="flex-1">
                            <h1 class="text-lg font-bold text-zinc-900 dark:text-white text-center">{{ $selectedCategoryName }}</h1>
                            <p class="text-xs text-zinc-600 dark:text-zinc-400 text-center">Task yang tersedia dalam kategori ini</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-end">
                        <a href="{{ route('user.history') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-700 transition-colors w-full justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Task History
                        </a>
                    </div>
                </div>
                <!-- Task Filters (only show when viewing tasks) -->
                <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 p-4">
                    <div class="grid grid-cols-1 gap-3">
                        <!-- Search -->
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1">Cari Task</label>
                            <input 
                                type="text" 
                                wire:model.live="search"
                                placeholder="Cari task..."
                                class="w-full px-3 py-2.5 border border-zinc-300 dark:border-zinc-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-zinc-700 dark:text-white text-sm"
                            />
                        </div>
                        <!-- Status Filter -->
                        <div>
                            <label class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1">Status</label>
                            <select 
                                wire:model.live="filter"
                                class="w-full px-3 py-2.5 border border-zinc-300 dark:border-zinc-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-zinc-700 dark:text-white text-sm"
                            >
                                <option value="available">Task Tersedia</option>
                                <option value="my_tasks">Task Saya (Dikerjakan)</option>
                                <option value="completed">Task Selesai</option>
                                <option value="failed">Task Gagal/Dibatalkan</option>
                            </select>
                        </div>
                    </div>
                </div>
                <!-- Tasks Grid (only show when viewing tasks) -->
                @if($viewMode === 'tasks')
                    <div class="grid grid-cols-1 gap-4">
                    @forelse($tasks as $task)
                        @php
                            $userTask = $task->userTasks->where('user_id', auth()->id())->first();
                        @endphp
                        <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 p-4 space-y-3">
                            <!-- Category Badge and Difficulty -->
                            <div class="flex items-center justify-between">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-medium">
                                    {{ $task->category->name }}
                                </span>
                                <span class="px-2 py-1 rounded text-xs font-medium
                                           @if($task->difficulty_level === 'easy') bg-green-100 text-green-800
                                           @elseif($task->difficulty_level === 'medium') bg-yellow-100 text-yellow-800
                                           @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($task->difficulty_level) }}
                                </span>
                            </div>
                            <!-- Task Title -->
                            <h3 class="text-base font-semibold text-zinc-900 dark:text-white line-clamp-2">
                                {{ $task->title }}
                            </h3>
                            <!-- Task Description -->
                            <p class="text-xs text-zinc-600 dark:text-zinc-400 line-clamp-3">
                                {{ Str::limit(strip_tags($task->description), 100) }}
                            </p>
                            <!-- UserTask Status (untuk my_tasks, completed, failed) -->
                            @if($userTask && in_array($filter, ['my_tasks', 'completed', 'failed']))
                                <div class="border-t border-zinc-200 dark:border-zinc-700 pt-3 space-y-2">
                                    <!-- Status Badge -->
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs font-medium text-zinc-700 dark:text-zinc-300">Status:</span>
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                                                   @if($userTask->status === 'taken') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                                   @elseif($userTask->status === 'pending_verification_1') bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200
                                                   @elseif($userTask->status === 'pending_verification_2') bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200
                                                   @elseif($userTask->status === 'completed') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                                   @elseif($userTask->status === 'failed') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                                                   @elseif($userTask->status === 'cancelled') bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200
                                                   @else bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200 @endif">
                                            {{ \App\Models\UserTask::STATUSES[$userTask->status] }}
                                        </span>
                                    </div>
                                    <!-- Payment Info (untuk completed) -->
                                    @if($userTask->status === 'completed')
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-medium text-zinc-700 dark:text-zinc-300">Payment:</span>
                                            <div class="text-right">
                                                <div class="px-2 py-1 rounded-full text-xs font-semibold
                                                           @if($userTask->payment_status === 'success') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                                           @elseif($userTask->payment_status === 'failed') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                                                           @else bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200 @endif">
                                                    {{ \App\Models\UserTask::PAYMENT_STATUSES[$userTask->payment_status] }}
                                                </div>
                                                @if($userTask->payment_amount)
                                                    <div class="text-xs font-bold text-green-600 dark:text-green-400 mt-1">
                                                        Rp {{ number_format($userTask->payment_amount, 0, ',', '.') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                    <!-- Deadline Info -->
                                    @if($userTask->deadline_at)
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-medium text-zinc-700 dark:text-zinc-300">Deadline:</span>
                                            <span class="text-xs {{ $userTask->isOverdue() ? 'text-red-600 dark:text-red-400 font-bold' : 'text-zinc-600 dark:text-zinc-400' }}">
                                                {{ $userTask->deadline_at->format('d M Y H:i') }}
                                                @if($userTask->isOverdue())
                                                    <span class="text-xs">(Overdue)</span>
                                                @endif
                                            </span>
                                        </div>
                                    @endif
                                    <!-- Failed Count (untuk failed) -->
                                    @if($userTask->status === 'failed' && $userTask->failed_count > 0)
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs font-medium text-zinc-700 dark:text-zinc-300">Failed Attempts:</span>
                                            <span class="text-xs text-red-600 dark:text-red-400 font-bold">{{ $userTask->failed_count }}x</span>
                                        </div>
                                    @endif
                                </div>
                            @endif
                            <!-- Task Info (untuk available tasks) -->
                            @if($filter === 'available')
                                <div class="space-y-1">
                                    <div class="flex items-center text-xs text-zinc-600 dark:text-zinc-400">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Expired: {{ $task->expired_at->format('d M Y H:i') }}
                                    </div>
                                    <div class="flex items-center text-xs text-zinc-600 dark:text-zinc-400">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283-.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                        {{ $task->activeUserTask->count() ?? 0 }} sedang dikerjakan
                                    </div>
                                </div>
                            @endif
                            <!-- Action Button -->
                            @if($filter === 'available')
                                @if($task->isTaken())
                                    <button disabled class="w-full px-4 py-2.5 bg-gray-300 text-gray-500 rounded-md cursor-not-allowed text-sm">
                                        Sudah Diambil
                                    </button>
                                @elseif($task->isExpired())
                                    <button disabled class="w-full px-4 py-2.5 bg-gray-300 text-gray-500 rounded-md cursor-not-allowed text-sm">
                                        Task Expired
                                    </button>
                                @else
                                    <button 
                                        wire:click="takeTask({{ $task->id }})" 
                                        class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors text-sm">
                                        Ambil Task
                                    </button>
                                @endif
                            @elseif($filter === 'my_tasks')
                                <a 
                                    href="{{ route('user.task.work', $task->id) }}" 
                                    class="block w-full px-4 py-2.5 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors text-center text-sm">
                                    Lanjutkan Pengerjaan
                                </a>
                            @elseif($filter === 'completed')
                                <a 
                                    href="{{ route('user.task.work', $task->id) }}" 
                                    class="block w-full px-4 py-2.5 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors text-center text-sm">
                                    Lihat Status & Detail
                                </a>
                            @elseif($filter === 'failed')
                                <div class="space-y-2">
                                    @if($userTask->status === 'failed')
                                        <a 
                                            href="{{ route('user.task.work', $task->id) }}" 
                                            class="block w-full px-4 py-2.5 bg-orange-600 text-white rounded-md hover:bg-orange-700 transition-colors text-center text-sm">
                                            Lihat Detail Kegagalan
                                        </a>
                                    @elseif($userTask->status === 'cancelled')
                                        <div class="text-gray-600 dark:text-gray-400 font-medium text-center py-2 text-sm">
                                            Task Dibatalkan
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="col-span-full">
                            <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 text-center py-8">
                                <svg class="w-12 h-12 text-zinc-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <h3 class="text-base font-semibold text-zinc-900 dark:text-white mb-1">Tidak ada task ditemukan</h3>
                                <p class="text-sm text-zinc-600 dark:text-zinc-400">Coba ubah filter atau kata kunci pencarian</p>
                            </div>
                        </div>
                    @endforelse
                </div>
                <!-- Pagination -->
                @if($tasks->hasPages())
                    <div class="flex justify-center">
                        {{ $tasks->links() }}
                    </div>
                @endif
        @endif
            <!-- Flash Messages -->
            @if (session()->has('success'))
                <div class="fixed bottom-4 right-4 left-4 z-50">
                    <div class="bg-green-500 text-white px-4 py-3 rounded-md shadow-lg text-center">
                        {{ session('success') }}
                    </div>
                </div>
            @endif
        @if (session()->has('error'))
                <div class="fixed bottom-4 right-4 left-4 z-50">
                    <div class="bg-red-500 text-white px-4 py-3 rounded-md shadow-lg text-center">
                        {{ session('error') }}
                    </div>
                </div>
            @endif
        @endif
        </div>
    </div>

    <!-- Desktop View -->
    <div class="hidden sm:block">
        <div class="flex h-full w-full flex-1 flex-col gap-6 p-4 md:p-6 bg-base-100 text-base-content">
            @if($viewMode === 'categories')
                <!-- Header -->
                <div class="flex items-center justify-between">
                    <div class="space-y-2">
                        <h1 class="text-3xl font-bold text-accent">Pilih Kategori Task</h1>
                        <p class="text-muted-foreground">Pilih kategori untuk melihat task yang tersedia</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('user.history') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-700 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Task History
                        </a>
                    </div>
                </div>
                <!-- Category Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @forelse($categories as $category)
                        <div 
                            wire:click="selectCategory({{ $category->id }})"
                            class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6 hover:shadow-lg dark:hover:shadow-zinc-900/20 transition-all duration-200 cursor-pointer group hover:border-blue-300 dark:hover:border-blue-600">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 from-blue-500 to-purple-600 rounded-lg flex items-center justify-center text-white font-bold text-lg group-hover:scale-110 transition-transform duration-200">
                                    {{ strtoupper(substr($category->name, 0, 2)) }}
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-bold text-lg text-zinc-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                        {{ $category->name }}
                                    </h3>
                                    <p class="text-sm text-zinc-600 dark:text-zinc-400">
                                        {{ $category->available_tasks_count }} task tersedia
                                    </p>
                                </div>
                                <div class="w-8 h-8 bg-zinc-100 dark:bg-zinc-700 rounded-full flex items-center justify-center group-hover:bg-blue-100 dark:group-hover:bg-blue-900 transition-colors">
                                    <svg class="w-4 h-4 text-zinc-600 dark:text-zinc-400 group-hover:text-blue-600 dark:group-hover:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </div>
                            </div>
                            @if($category->description)
                                <p class="mt-3 text-sm text-zinc-600 dark:text-zinc-400 line-clamp-2">
                                    {{ $category->description }}
                                </p>
                            @endif
                        </div>
                    @empty
                        <div class="col-span-full">
                            <div class="text-center py-12">
                                <div class="w-24 h-24 bg-zinc-100 dark:bg-zinc-800 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-12 h-12 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                </div>
                                <h3 class="text-lg font-medium text-zinc-900 dark:text-white mb-2">Tidak Ada Kategori Dengan Task Tersedia</h3>
                                <p class="text-zinc-600 dark:text-zinc-400">Saat ini belum ada kategori yang memiliki task tersedia.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            @else
                <!-- Header for Tasks View -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <button wire:click="backToCategories" class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-700 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"></path></svg>
                            Kembali ke Kategori
                        </button>
                        <div>
                            <h1 class="text-2xl font-bold text-zinc-900 dark:text-white">{{ $selectedCategoryName }}</h1>
                            <p class="text-zinc-600 dark:text-zinc-400">Task yang tersedia dalam kategori ini</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('user.history') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 rounded-lg text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-700 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Task History
                        </a>
                    </div>
                </div>
                <!-- Task Filters (only show when viewing tasks) -->
                <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Search -->
                        <div>
                            <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-2">Cari Task</label>
                            <input 
                                type="text" 
                                wire:model.live="search"
                                placeholder="Cari task dalam kategori ini..."
                                class="w-full px-3 py-2 border border-zinc-300 dark:border-zinc-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-zinc-700 dark:text-white"
                            />
                        </div>
                        <!-- Status Filter -->
                        <div>
                            <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-2">Status</label>
                            <select 
                                wire:model.live="filter"
                                class="w-full px-3 py-2 border border-zinc-300 dark:border-zinc-600 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-zinc-700 dark:text-white"
                            >
                                <option value="available">Task Tersedia</option>
                                <option value="my_tasks">Task Saya (Dikerjakan)</option>
                                <option value="completed">Task Selesai</option>
                                <option value="failed">Task Gagal/Dibatalkan</option>
                            </select>
                        </div>
                    </div>
                </div>
                <!-- Tasks Grid (only show when viewing tasks) -->
                @if($viewMode === 'tasks')
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($tasks as $task)
                        @php
                            $userTask = $task->userTasks->where('user_id', auth()->id())->first();
                        @endphp
                        <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6 space-y-4">
                            <!-- Category Badge and Difficulty -->
                            <div class="flex items-center justify-between">
                                <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-medium">
                                    {{ $task->category->name }}
                                </span>
                                <span class="px-2 py-1 rounded text-xs font-medium
                                           @if($task->difficulty_level === 'easy') bg-green-100 text-green-800
                                           @elseif($task->difficulty_level === 'medium') bg-yellow-100 text-yellow-800
                                           @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($task->difficulty_level) }}
                                </span>
                            </div>
                            <!-- Task Title -->
                            <h3 class="text-lg font-semibold text-zinc-900 dark:text-white line-clamp-2">
                                {{ $task->title }}
                            </h3>
                            <!-- Task Description -->
                            <p class="text-zinc-600 dark:text-zinc-400 line-clamp-3">
                                {{ Str::limit(strip_tags($task->description), 100) }}
                            </p>
                            <!-- UserTask Status (untuk my_tasks, completed, failed) -->
                            @if($userTask && in_array($filter, ['my_tasks', 'completed', 'failed']))
                                <div class="border-t border-zinc-200 dark:border-zinc-700 pt-4 space-y-3">
                                    <!-- Status Badge -->
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Status:</span>
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                                                   @if($userTask->status === 'taken') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                                   @elseif($userTask->status === 'pending_verification_1') bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200
                                                   @elseif($userTask->status === 'pending_verification_2') bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200
                                                   @elseif($userTask->status === 'completed') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                                   @elseif($userTask->status === 'failed') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                                                   @elseif($userTask->status === 'cancelled') bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200
                                                   @else bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200 @endif">
                                            {{ \App\Models\UserTask::STATUSES[$userTask->status] }}
                                        </span>
                                    </div>
                                    <!-- Payment Info (untuk completed) -->
                                    @if($userTask->status === 'completed')
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Payment:</span>
                                            <div class="text-right">
                                                <div class="px-3 py-1 rounded-full text-xs font-semibold
                                                           @if($userTask->payment_status === 'success') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                                           @elseif($userTask->payment_status === 'failed') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                                                           @else bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200 @endif">
                                                    {{ \App\Models\UserTask::PAYMENT_STATUSES[$userTask->payment_status] }}
                                                </div>
                                                @if($userTask->payment_amount)
                                                    <div class="text-sm font-bold text-green-600 dark:text-green-400 mt-1">
                                                        Rp {{ number_format($userTask->payment_amount, 0, ',', '.') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                    <!-- Deadline Info -->
                                    @if($userTask->deadline_at)
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Deadline:</span>
                                            <span class="text-sm {{ $userTask->isOverdue() ? 'text-red-600 dark:text-red-400 font-bold' : 'text-zinc-600 dark:text-zinc-400' }}">
                                                {{ $userTask->deadline_at->format('d M Y H:i') }}
                                                @if($userTask->isOverdue())
                                                    <span class="text-xs">(Overdue)</span>
                                                @endif
                                            </span>
                                        </div>
                                    @endif
                                    <!-- Failed Count (untuk failed) -->
                                    @if($userTask->status === 'failed' && $userTask->failed_count > 0)
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Failed Attempts:</span>
                                            <span class="text-sm text-red-600 dark:text-red-400 font-bold">{{ $userTask->failed_count }}x</span>
                                        </div>
                                    @endif
                                </div>
                            @endif
                            <!-- Task Info (untuk available tasks) -->
                            @if($filter === 'available')
                                <div class="space-y-2">
                                    <div class="flex items-center text-sm text-zinc-600 dark:text-zinc-400">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Expired: {{ $task->expired_at->format('d M Y H:i') }}
                                    </div>
                                    <div class="flex items-center text-sm text-zinc-600 dark:text-zinc-400">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283-.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                        {{ $task->activeUserTask->count() ?? 0 }} sedang dikerjakan
                                    </div>
                                </div>
                            @endif
                            <!-- Action Button -->
                            @if($filter === 'available')
                                @if($task->isTaken())
                                    <button disabled class="w-full px-4 py-2 bg-gray-300 text-gray-500 rounded-md cursor-not-allowed">
                                        Sudah Diambil
                                    </button>
                                @elseif($task->isExpired())
                                    <button disabled class="w-full px-4 py-2 bg-gray-300 text-gray-500 rounded-md cursor-not-allowed">
                                        Task Expired
                                    </button>
                                @else
                                    <button 
                                        wire:click="takeTask({{ $task->id }})" 
                                        class="w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                                        Ambil Task
                                    </button>
                                @endif
                            @elseif($filter === 'my_tasks')
                                <a 
                                    href="{{ route('user.task.work', $task->id) }}" 
                                    class="block w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors text-center">
                                    Lanjutkan Pengerjaan
                                </a>
                            @elseif($filter === 'completed')
                                <a 
                                    href="{{ route('user.task.work', $task->id) }}" 
                                    class="block w-full px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition-colors text-center">
                                    Lihat Status & Detail
                                </a>
                            @elseif($filter === 'failed')
                                <div class="space-y-2">
                                    @if($userTask->status === 'failed')
                                        <a 
                                            href="{{ route('user.task.work', $task->id) }}" 
                                            class="block w-full px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700 transition-colors text-center">
                                            Lihat Detail Kegagalan
                                        </a>
                                    @elseif($userTask->status === 'cancelled')
                                        <div class="text-gray-600 dark:text-gray-400 font-medium text-center py-2">
                                            Task Dibatalkan
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="col-span-full">
                            <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 text-center py-12">
                                <svg class="w-16 h-16 text-zinc-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <h3 class="text-lg font-semibold text-zinc-900 dark:text-white mb-2">Tidak ada task ditemukan</h3>
                                <p class="text-zinc-600 dark:text-zinc-400">Coba ubah filter atau kata kunci pencarian</p>
                            </div>
                        </div>
                    @endforelse
                </div>
                <!-- Pagination -->
                @if($tasks->hasPages())
                    <div class="flex justify-center">
                        {{ $tasks->links() }}
                    </div>
                @endif
        @endif
            <!-- Flash Messages -->
            @if (session()->has('success'))
                <div class="fixed bottom-4 right-4 z-50">
                    <div class="bg-green-500 text-white px-6 py-3 rounded-md shadow-lg">
                        {{ session('success') }}
                    </div>
                </div>
            @endif
        @if (session()->has('error'))
                <div class="fixed bottom-4 right-4 z-50">
                    <div class="bg-red-500 text-white px-6 py-3 rounded-md shadow-lg">
                        {{ session('error') }}
                    </div>
                </div>
            @endif
        @endif
        </div>
    </div>

    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</div>