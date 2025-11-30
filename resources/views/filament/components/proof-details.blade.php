@php
    use Illuminate\Support\Facades\Storage;
    
    // Use the passed data directly
    $submissionData = [
        'timestamp' => $submittedAt ?? null,
        'description' => $description ?? null,
        'files' => $files ?? []
    ];
@endphp

<div class="space-y-4">
    @if($submissionData && ($submissionData['timestamp'] || $submissionData['description'] || !empty($submissionData['files'])))
        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 border border-gray-200 dark:border-gray-700">
            {{-- Header --}}
            <div class="flex items-start mb-6">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4 flex-1">
                    <h4 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                        {{ $proofType ?? 'Proof' }} Submission
                    </h4>
                    @if($submissionData['timestamp'])
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            {{ $submissionData['timestamp'] }}
                        </p>
                    @endif
                </div>
            </div>
            
            {{-- Description --}}
            @if($submissionData['description'])
                <div class="mb-6">
                    <h5 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        Description
                    </h5>
                    <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
                        <p class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed whitespace-pre-wrap">{{ $submissionData['description'] }}</p>
                    </div>
                </div>
            @endif
            
            {{-- Files --}}
            @if(!empty($submissionData['files']))
                <div>
                    <h5 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">
                        Uploaded Files ({{ count($submissionData['files']) }})
                    </h5>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($submissionData['files'] as $filePath)
                            @php
                                $fileName = basename($filePath);
                                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                                $isImage = in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']);
                                $storageUrl = Storage::url($filePath);
                            @endphp
                            
                            <div class="group bg-gray-50 dark:bg-gray-900 rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden hover:border-blue-300 dark:hover:border-blue-600 transition-colors">
                                @if($isImage)
                                    {{-- Image Preview --}}
                                    <a href="{{ $storageUrl }}" target="_blank" class="block relative aspect-video bg-gray-100 dark:bg-gray-800 overflow-hidden">
                                        <img src="{{ $storageUrl }}" alt="{{ $fileName }}" 
                                             class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-200">
                                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition-all duration-200 flex items-center justify-center">
                                            <div class="opacity-0 group-hover:opacity-100 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 px-3 py-1.5 rounded-lg text-xs font-medium shadow-lg">
                                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                </svg>
                                                Click to view full size
                                            </div>
                                        </div>
                                    </a>
                                @else
                                    {{-- File Icon --}}
                                    <div class="aspect-video bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-700 flex items-center justify-center">
                                        <div class="text-center">
                                            <svg class="w-16 h-16 text-gray-400 dark:text-gray-500 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                            </svg>
                                            <span class="text-sm font-medium text-gray-500 dark:text-gray-400 uppercase">{{ $fileExtension }} File</span>
                                        </div>
                                    </div>
                                @endif
                                
                                {{-- File Info --}}
                                <div class="p-3 border-t border-gray-200 dark:border-gray-700">
                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate mb-2" title="{{ $fileName }}">
                                        {{ $fileName }}
                                    </p>
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300">
                                            {{ strtoupper($fileExtension) }}
                                        </span>
                                        <a href="{{ $storageUrl }}" target="_blank" 
                                           class="inline-flex items-center px-3 py-1 rounded text-xs font-medium bg-blue-500 text-white hover:bg-blue-600 transition-colors">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                @if($isImage)
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                @else
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                @endif
                                            </svg>
                                            {{ $isImage ? 'View' : 'Download' }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    @else
        <div class="text-center py-12">
            <div class="w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">No Submission Available</h3>
            <p class="text-gray-500 dark:text-gray-400">No submission details have been provided for this proof.</p>
        </div>
    @endif
</div>
