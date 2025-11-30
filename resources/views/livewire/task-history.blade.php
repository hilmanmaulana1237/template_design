<div class="min-h-screen bg-gradient-to-br from-zinc-50 via-zinc-100 to-zinc-50 dark:from-zinc-900 dark:via-zinc-900 dark:to-zinc-800">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <!-- Header Sederhana -->
    <div class="mb-6">
      <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
          <h1 class="text-2xl sm:text-3xl font-bold text-zinc-900 dark:text-white flex items-center gap-3">
            <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            Riwayat Tugas Saya
          </h1>
          <p class="text-zinc-600 dark:text-zinc-400 mt-1 text-sm sm:text-base">Lihat semua tugas yang pernah kamu kerjakan</p>
        </div>
        <a href="{{ route('user.dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-medium transition-all shadow-sm hover:shadow-md">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
          Kembali
        </a>
      </div>
    </div>

    <!-- Filter Sederhana -->
    <div class="bg-white dark:bg-zinc-800 rounded-2xl p-4 sm:p-5 border border-zinc-200 dark:border-zinc-700 mb-6 shadow-sm">
      <div class="space-y-4">
        <!-- Search Box -->
        <div>
          <label class="block text-sm font-semibold text-zinc-700 dark:text-zinc-300 mb-2 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            Cari Tugas
          </label>
          <input type="text" wire:model.live.debounce.300ms="search" placeholder="Ketik nama tugas..." class="w-full px-4 py-3 border-2 border-zinc-300 dark:border-zinc-600 rounded-xl text-base focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-zinc-700 dark:text-white transition-all">
        </div>

        <!-- Filter Buttons dengan Info Stats -->
        <div class="flex flex-wrap gap-2">
          <button wire:click="$set('filterStatus', 'all')" class="px-4 py-2 rounded-xl text-sm font-semibold transition-all flex items-center gap-2 {{ $filterStatus === 'all' ? 'bg-blue-600 text-white shadow-md' : 'bg-zinc-100 dark:bg-zinc-700 text-zinc-700 dark:text-zinc-300 hover:bg-zinc-200 dark:hover:bg-zinc-600' }}">
            📋 Semua
            <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $filterStatus === 'all' ? 'bg-white/20' : 'bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300' }}">{{ $stats['total'] }}</span>
          </button>
          <button wire:click="$set('filterStatus', 'in_progress')" class="px-4 py-2 rounded-xl text-sm font-semibold transition-all flex items-center gap-2 {{ $filterStatus === 'in_progress' ? 'bg-orange-600 text-white shadow-md' : 'bg-zinc-100 dark:bg-zinc-700 text-zinc-700 dark:text-zinc-300 hover:bg-zinc-200 dark:hover:bg-zinc-600' }}">
            ⏳ Dikerjakan
            <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $filterStatus === 'in_progress' ? 'bg-white/20' : 'bg-orange-100 dark:bg-orange-900 text-orange-700 dark:text-orange-300' }}">{{ $stats['in_progress'] }}</span>
          </button>
          <button wire:click="$set('filterStatus', '{{ \App\Models\UserTask::STATUS_COMPLETED }}')" class="px-4 py-2 rounded-xl text-sm font-semibold transition-all flex items-center gap-2 {{ $filterStatus === \App\Models\UserTask::STATUS_COMPLETED ? 'bg-green-600 text-white shadow-md' : 'bg-zinc-100 dark:bg-zinc-700 text-zinc-700 dark:text-zinc-300 hover:bg-zinc-200 dark:hover:bg-zinc-600' }}">
            ✅ Selesai
            <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $filterStatus === \App\Models\UserTask::STATUS_COMPLETED ? 'bg-white/20' : 'bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-300' }}">{{ $stats['completed'] }}</span>
          </button>
          <button wire:click="$set('filterStatus', '{{ \App\Models\UserTask::STATUS_FAILED }}')" class="px-4 py-2 rounded-xl text-sm font-semibold transition-all flex items-center gap-2 {{ $filterStatus === \App\Models\UserTask::STATUS_FAILED ? 'bg-red-600 text-white shadow-md' : 'bg-zinc-100 dark:bg-zinc-700 text-zinc-700 dark:text-zinc-300 hover:bg-zinc-200 dark:hover:bg-zinc-600' }}">
            ❌ Gagal
            <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $filterStatus === \App\Models\UserTask::STATUS_FAILED ? 'bg-white/20' : 'bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300' }}">{{ $stats['failed'] }}</span>
          </button>
          @if($filterStatus !== 'all' || $search)
          <button wire:click="clearFilters" class="px-4 py-2 rounded-xl text-sm font-semibold bg-zinc-200 dark:bg-zinc-600 text-zinc-700 dark:text-zinc-300 hover:bg-zinc-300 dark:hover:bg-zinc-500 transition-all">
            🔄 Reset
          </button>
          @endif
        </div>
      </div>
    </div>

    <!-- Daftar Tugas (Card View Sederhana) -->
    @if($tasks->count() > 0)
      <div class="space-y-4">
        @foreach($tasks as $userTask)
          @php
            $canContinue = in_array($userTask->status, [\App\Models\UserTask::STATUS_TAKEN, \App\Models\UserTask::STATUS_PENDING_VERIFICATION_1, \App\Models\UserTask::STATUS_PENDING_VERIFICATION_2]);
            $progress = 0;
            if ($userTask->status === \App\Models\UserTask::STATUS_TAKEN) $progress = 25;
            elseif ($userTask->status === \App\Models\UserTask::STATUS_PENDING_VERIFICATION_1) $progress = 50;
            elseif ($userTask->status === \App\Models\UserTask::STATUS_PENDING_VERIFICATION_2) $progress = 75;
            elseif ($userTask->status === \App\Models\UserTask::STATUS_COMPLETED) $progress = 100;
            
            $statusInfo = match($userTask->status) {
              \App\Models\UserTask::STATUS_TAKEN => ['label' => 'Sedang Dikerjakan', 'color' => 'orange', 'icon' => '⏳'],
              \App\Models\UserTask::STATUS_PENDING_VERIFICATION_1 => ['label' => 'Menunggu Pengecekan 1', 'color' => 'yellow', 'icon' => '⏱️'],
              \App\Models\UserTask::STATUS_PENDING_VERIFICATION_2 => ['label' => 'Menunggu Pengecekan 2', 'color' => 'yellow', 'icon' => '⏱️'],
              \App\Models\UserTask::STATUS_COMPLETED => ['label' => 'Selesai', 'color' => 'green', 'icon' => '✅'],
              \App\Models\UserTask::STATUS_FAILED => ['label' => 'Gagal', 'color' => 'red', 'icon' => '❌'],
              \App\Models\UserTask::STATUS_CANCELLED => ['label' => 'Dibatalkan', 'color' => 'gray', 'icon' => '🚫'],
              default => ['label' => 'Tidak Diketahui', 'color' => 'gray', 'icon' => '❓']
            };
          @endphp
          
          <div class="bg-white dark:bg-zinc-800 rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-hidden hover:shadow-md transition-all duration-200">
            <!-- Card Header - Status Bar -->
            <div class="px-4 py-2.5 border-b border-zinc-100 dark:border-zinc-700 bg-{{ $statusInfo['color'] }}-50 dark:bg-{{ $statusInfo['color'] }}-950/20 flex items-center justify-between">
              <div class="flex-1 min-w-0 mr-3">
                <h3 class="font-bold text-sm text-zinc-900 dark:text-white mb-1 line-clamp-1 leading-tight">
                  {{ $userTask->task->title }}
                </h3>
                <div class="flex items-center gap-2 flex-wrap">
                  <span class="text-xs text-zinc-500 dark:text-zinc-400">🏷️ {{ $userTask->task->category->name }}</span>
                </div>
              </div>
            </div>

            <!-- Card Body - Minimal Info -->
            <div class="p-4">
              
              <!-- Admin Feedback jika Gagal (Ringkas) -->
              @php
                $rejectionFeedback = null;
                if ($userTask->status === \App\Models\UserTask::STATUS_FAILED) {
                  if ($userTask->verification_1_status && strpos($userTask->verification_1_status, 'Rejected by admin') !== false) {
                    preg_match('/Reason: (.+)$/', $userTask->verification_1_status, $matches);
                    $rejectionFeedback = isset($matches[1]) ? $matches[1] : null;
                  } elseif ($userTask->verification_2_status && strpos($userTask->verification_2_status, 'Rejected by admin') !== false) {
                    preg_match('/Reason: (.+)$/', $userTask->verification_2_status, $matches);
                    $rejectionFeedback = isset($matches[1]) ? $matches[1] : null;
                  }
                }
              @endphp
              
              @if($rejectionFeedback)
              <div class="mb-3 p-3 bg-red-50 dark:bg-red-950/30 border-l-4 border-red-500 rounded-r text-sm text-red-700 dark:text-red-300">
                <p class="font-semibold mb-1">⚠️ Alasan ditolak:</p>
                <p class="text-xs leading-relaxed">{{ Str::limit($rejectionFeedback, 100) }}</p>
              </div>
              @endif

              <!-- Action Button Compact -->
              <div>
                @if($canContinue)
                  <a href="{{ route('user.task.work', $userTask->task) }}" 
                     class="w-full flex items-center justify-between gap-2 px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold text-sm transition-all">
                    <span class="flex items-center gap-2">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                      Lanjutkan
                    </span>
                    <span class="flex items-center gap-2 text-xs opacity-90">
                      @if($userTask->task->payment_amount)
                      <span>💰 {{ number_format($userTask->task->payment_amount / 1000, 0) }}k</span>
                      @endif
                      <span class="px-2 py-0.5 bg-white/20 rounded">{{ $progress }}%</span>
                    </span>
                  </a>
                @elseif($userTask->status === \App\Models\UserTask::STATUS_COMPLETED)
                  <div class="flex items-center justify-between px-4 py-3 bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-300 rounded-lg font-semibold text-sm">
                    <span class="flex items-center gap-2">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                      Selesai
                    </span>
                    <span class="flex items-center gap-2 text-xs">
                      @if($userTask->payment_amount)
                      <span class="font-bold">💰 Rp {{ number_format($userTask->payment_amount, 0, ',', '.') }}</span>
                      @elseif($userTask->task->payment_amount)
                      <span>💰 Rp {{ number_format($userTask->task->payment_amount, 0, ',', '.') }}</span>
                      @endif
                    </span>
                  </div>
                @elseif($userTask->status === \App\Models\UserTask::STATUS_FAILED)
                  <div class="flex items-center justify-center px-4 py-3 bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-300 rounded-lg font-semibold text-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Gagal
                  </div>
                @else
                  <div class="flex items-center justify-between px-4 py-3 bg-zinc-50 dark:bg-zinc-700/50 text-zinc-700 dark:text-zinc-300 rounded-lg font-semibold text-sm">
                    <span>{{ $statusInfo['icon'] }} {{ $statusInfo['label'] }}</span>
                    <span class="flex items-center gap-2 text-xs">
                      @if($userTask->task->payment_amount)
                      <span>💰 {{ number_format($userTask->task->payment_amount / 1000, 0) }}k</span>
                      @endif
                      @if($progress > 0)
                      <span class="px-2 py-0.5 bg-zinc-200 dark:bg-zinc-600 rounded">{{ $progress }}%</span>
                      @endif
                    </span>
                  </div>
                @endif
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <!-- Pagination -->
      <div class="mt-6">
        {{ $tasks->links() }}
      </div>
    @else
      <!-- Empty State -->
      <div class="bg-white dark:bg-zinc-800 rounded-2xl p-12 text-center border-2 border-dashed border-zinc-300 dark:border-zinc-600">
        <div class="w-20 h-20 mx-auto bg-zinc-100 dark:bg-zinc-700 rounded-full flex items-center justify-center mb-4">
          <span class="text-4xl">📋</span>
        </div>
        <h3 class="text-xl font-bold text-zinc-900 dark:text-white mb-2">Belum Ada Tugas</h3>
        <p class="text-zinc-600 dark:text-zinc-400 mb-6">Kamu belum mengerjakan tugas apapun</p>
        <a href="{{ route('user.dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold transition-all shadow-md hover:shadow-lg">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
          Lihat Tugas Tersedia
        </a>
      </div>
    @endif
  </div>
</div>
