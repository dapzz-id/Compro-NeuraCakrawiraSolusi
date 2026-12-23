@props([
    'name' => 'file',
    'id' => null,
    'accept' => '',
    'maxSize' => 5, // in Megabytes
    'required' => false,
    'label' => null,
    'hint' => null,
    'currentUrl' => null,
    'ajaxUpload' => false,
    'class' => '',
])

@php
    $inputId = $id ?? $name . '_' . uniqid();
    $maxSizeBytes = (int)$maxSize * 1024 * 1024;
@endphp

<div 
    x-data="fileUploadComponent({
        name: '{{ $name }}',
        accept: '{{ $accept }}',
        maxSizeMb: {{ (int)$maxSize }},
        maxSizeBytes: {{ $maxSizeBytes }},
        currentUrl: '{{ $currentUrl ?? '' }}',
        ajaxUpload: {{ $ajaxUpload ? 'true' : 'false' }},
        translations: {
            ready: '{{ __('Siap diunggah') }}',
            uploading: '{{ __('Mengunggah...') }}',
            processing: '{{ __('Memproses di server...') }}',
            success: '{{ __('Berhasil diunggah!') }}',
            sizeError: '{{ __('Ukuran file melebihi batas maksimal (:max MB)', ['max' => $maxSize]) }}',
            typeError: '{{ __('Tipe file tidak didukung.') }}',
            unknownError: '{{ __('Gagal mengunggah file. Silakan coba lagi.') }}',
            preparing: '{{ __('Preparing...') }}',
            currentFile: '{{ __('Current file') }}'
        }
    })"
    x-init="initComponent()"
    class="w-full {{ $class }}"
>
    {{-- Label if provided --}}
    @if($label)
        <label for="{{ $inputId }}" class="block text-xs font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">
            {{ $label }}
            @if($required) <span class="text-rose-500">*</span> @endif
        </label>
    @endif

    {{-- Hidden Native File Input (Always kept in sync with DataTransfer) --}}
    <input 
        type="file" 
        id="{{ $inputId }}"
        name="{{ $name }}"
        x-ref="fileInput"
        accept="{{ $accept }}"
        @change="handleFileInput($event)"
        {{ $required ? 'required' : '' }}
        class="sr-only"
    >

    {{-- Dropzone / Upload Box --}}
    <div 
        @click="triggerBrowse()"
        @dragover.prevent="onDragOver($event)"
        @dragleave.prevent="onDragLeave($event)"
        @drop.prevent="onDrop($event)"
        :class="{
            'border-blue-500 bg-blue-50/70 dark:bg-blue-950/40 ring-4 ring-blue-500/20 scale-[1.01]': isDragging,
            'border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-900/50 hover:bg-slate-100/70 dark:hover:bg-slate-900/80 hover:border-blue-400 dark:hover:border-blue-500': !isDragging && !hasFile && !hasError,
            'border-rose-400 dark:border-rose-600 bg-rose-50/50 dark:bg-rose-950/20': hasError,
            'border-blue-200 dark:border-blue-800/80 bg-white dark:bg-slate-800 shadow-md shadow-blue-500/5': hasFile && !hasError
        }"
        class="relative border-2 border-dashed rounded-2xl p-5 md:p-6 transition-all duration-200 cursor-pointer overflow-hidden group select-none"
    >
        {{-- State 1: No file selected (Empty Dropzone) --}}
        <div x-show="!hasFile" class="flex flex-col items-center justify-center text-center py-4">
            <div class="w-14 h-14 mb-3 rounded-2xl bg-blue-50 dark:bg-blue-950/60 border border-blue-100 dark:border-blue-900/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shadow-sm group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                </svg>
            </div>
            
            <p class="text-sm font-bold text-slate-800 dark:text-slate-200">
                <span class="text-blue-600 dark:text-blue-400 underline decoration-blue-400/50 underline-offset-2">{{ __('Pilih file') }}</span> {{ __('atau seret & lepas ke sini') }}
            </p>
            
            <p class="text-xs text-slate-400 dark:text-slate-500 font-medium mt-1">
                {{ $hint ?? __('Format yang didukung') . ($accept ? ' (' . $accept . ')' : '') . ' • ' . __('Maks. :max MB', ['max' => $maxSize]) }}
            </p>
        </div>

        {{-- State 2: File Selected / Uploading Preview --}}
        <div x-show="hasFile" class="space-y-4" style="display: none;">
            <div class="flex items-start gap-4">
                {{-- Image Thumbnail or File Icon --}}
                <div class="relative shrink-0 w-16 h-16 rounded-xl overflow-hidden bg-slate-100 dark:bg-slate-700/60 border border-slate-200 dark:border-slate-700 flex items-center justify-center">
                    <template x-if="isImage && previewUrl">
                        <img :src="previewUrl" alt="Preview" class="w-full h-full object-cover">
                    </template>
                    <template x-if="!isImage || !previewUrl">
                        <div class="flex flex-col items-center justify-center text-slate-500 dark:text-slate-400">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span class="text-[9px] font-mono font-black uppercase mt-0.5" x-text="fileExtension || 'FILE'"></span>
                        </div>
                    </template>
                </div>

                {{-- File Info and Status --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-bold text-slate-900 dark:text-white truncate" x-text="fileName"></p>
                        {{-- Remove / Change Button --}}
                        <button 
                            type="button" 
                            @click.stop="removeFile()"
                            :disabled="isUploading"
                            class="shrink-0 p-1 text-slate-400 hover:text-rose-500 dark:hover:text-rose-400 rounded-lg hover:bg-rose-50 dark:hover:bg-rose-950/40 transition-colors"
                            title="{{ __('Hapus file') }}"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="flex items-center gap-2 mt-1">
                        <span class="text-[11px] font-mono font-bold text-slate-400 dark:text-slate-500" x-text="formattedFileSize"></span>
                        <span class="w-1 h-1 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                        
                        {{-- Status Pill --}}
                        <span 
                            class="inline-flex items-center gap-1 text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-md"
                            :class="{
                                'bg-emerald-50 text-emerald-600 dark:bg-emerald-950/50 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800': isCompleted,
                                'bg-blue-50 text-blue-600 dark:bg-blue-950/50 dark:text-blue-400 border border-blue-200 dark:border-blue-800 animate-pulse': isUploading,
                                'bg-indigo-50 text-indigo-600 dark:bg-indigo-950/50 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-800': !isUploading && !isCompleted
                            }"
                        >
                            <span class="w-1.5 h-1.5 rounded-full" :class="{ 'bg-emerald-500': isCompleted, 'bg-blue-500 animate-ping': isUploading, 'bg-indigo-500': !isUploading && !isCompleted }"></span>
                            <span x-text="statusText"></span>
                        </span>
                    </div>

                    {{-- Progress Bar --}}
                    <div class="mt-3">
                        <div class="flex items-center justify-between text-[11px] font-bold text-slate-500 dark:text-slate-400 mb-1">
                            <span x-text="isUploading ? '{{ __('Mengunggah...') }}' : (isCompleted ? '{{ __('Unggahan Selesai') }}' : '{{ __('Progres') }}')"></span>
                            <span class="font-mono text-indigo-600 dark:text-indigo-400" x-text="uploadProgress + '%'"></span>
                        </div>
                        <div class="w-full bg-slate-100 dark:bg-slate-700/60 rounded-full h-2.5 overflow-hidden p-0.5">
                            <div 
                                class="h-full rounded-full transition-all duration-300"
                                :class="{
                                    'bg-emerald-500': isCompleted,
                                    'bg-gradient-to-r from-blue-500 to-indigo-600': !isCompleted
                                }"
                                :style="'width: ' + uploadProgress + '%'"
                            ></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Hints --}}
            <div class="flex items-center justify-between pt-2 border-t border-slate-100 dark:border-slate-700/60 text-[11px]">
                <span class="text-slate-400 dark:text-slate-500 font-medium">{{ __('Klik pada kotak ini jika ingin mengganti file') }}</span>
                <span class="text-blue-600 dark:text-blue-400 font-bold hover:underline cursor-pointer" @click.stop="triggerBrowse()">{{ __('Ganti File') }}</span>
            </div>
        </div>

        {{-- Error Message Display --}}
        <div x-show="hasError" class="mt-3 p-3 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-600 dark:text-rose-400 text-xs font-bold flex items-center gap-2" style="display: none;">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span x-text="errorMessage"></span>
        </div>
    </div>
</div>

<script>
if (typeof fileUploadComponent === 'undefined') {
    function fileUploadComponent(config) {
        return {
            name: config.name,
            accept: config.accept || '',
            maxSizeMb: config.maxSizeMb || 5,
            maxSizeBytes: config.maxSizeBytes || (5 * 1024 * 1024),
            currentUrl: config.currentUrl || '',
            ajaxUpload: config.ajaxUpload || false,
            translations: config.translations || {},

            isDragging: false,
            hasFile: false,
            file: null,
            fileName: '',
            formattedFileSize: '',
            fileExtension: '',
            previewUrl: '',
            isImage: false,
            
            uploadProgress: 0,
            isUploading: false,
            isCompleted: false,
            statusText: '',
            hasError: false,
            errorMessage: '',
            
            initComponent() {
                if (this.currentUrl) {
                    this.hasFile = true;
                    this.fileName = this.currentUrl.split('/').pop() || 'Existing File';
                    this.previewUrl = this.currentUrl;
                    this.isImage = /\.(jpg|jpeg|png|webp|svg|gif)$/i.test(this.currentUrl);
                    this.uploadProgress = 100;
                    this.isCompleted = true;
                    this.statusText = this.translations.currentFile || '{{ __('Current file') }}';
                }

                // Listen to parent form submit
                this.$nextTick(() => {
                    const form = this.$el.closest('form');
                    if (form) {
                        form.addEventListener('submit', (e) => this.handleFormSubmit(e, form));
                    }
                });
            },

            triggerBrowse() {
                if (!this.isUploading) {
                    this.$refs.fileInput.click();
                }
            },

            onDragOver(e) {
                if (!this.isUploading) {
                    this.isDragging = true;
                }
            },

            onDragLeave(e) {
                this.isDragging = false;
            },

            onDrop(e) {
                this.isDragging = false;
                if (this.isUploading) return;
                
                const files = e.dataTransfer.files;
                if (files && files.length > 0) {
                    this.processFile(files[0]);
                }
            },

            handleFileInput(e) {
                const files = e.target.files;
                if (files && files.length > 0) {
                    this.processFile(files[0]);
                }
            },

            processFile(file) {
                this.hasError = false;
                this.errorMessage = '';

                // Validate Max Size
                if (file.size > this.maxSizeBytes) {
                    this.hasError = true;
                    this.errorMessage = this.translations.sizeError.replace(':max', this.maxSizeMb);
                    this.removeFile();
                    return;
                }

                // Validate Accept
                if (this.accept) {
                    const acceptedTypes = this.accept.split(',').map(t => t.trim().toLowerCase());
                    const fileExt = '.' + file.name.split('.').pop().toLowerCase();
                    const mimeType = file.type.toLowerCase();

                    const isAccepted = acceptedTypes.some(type => {
                        if (type.startsWith('.')) {
                            return fileExt === type;
                        } else if (type.endsWith('/*')) {
                            const baseType = type.split('/')[0];
                            return mimeType.startsWith(baseType + '/');
                        } else {
                            return mimeType === type;
                        }
                    });

                    if (!isAccepted) {
                        this.hasError = true;
                        this.errorMessage = this.translations.typeError || 'Tipe file tidak didukung.';
                        this.removeFile();
                        return;
                    }
                }

                // Assign File
                this.file = file;
                this.hasFile = true;
                this.fileName = file.name;
                this.formattedFileSize = this.formatBytes(file.size);
                this.fileExtension = file.name.split('.').pop()?.toUpperCase() || '';
                this.isImage = file.type.startsWith('image/');
                this.isCompleted = false;

                // Sync with file input
                try {
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    this.$refs.fileInput.files = dt.files;
                } catch (err) {
                    console.warn('DataTransfer sync error:', err);
                }

                // Image preview
                if (this.isImage) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.previewUrl = e.target.result;
                    };
                    reader.readAsDataURL(file);
                } else {
                    this.previewUrl = '';
                }

                // Animate selection progress to 100%
                this.uploadProgress = 0;
                this.statusText = this.translations.preparing || '{{ __('Preparing...') }}';
                
                let prog = 0;
                const interval = setInterval(() => {
                    prog += 25;
                    this.uploadProgress = Math.min(prog, 100);
                    if (prog >= 100) {
                        clearInterval(interval);
                        this.statusText = this.translations.ready || 'Siap diunggah';
                    }
                }, 40);
            },

            removeFile() {
                this.hasFile = false;
                this.file = null;
                this.fileName = '';
                this.previewUrl = '';
                this.uploadProgress = 0;
                this.isCompleted = false;
                this.statusText = '';
                if (this.$refs.fileInput) {
                    this.$refs.fileInput.value = '';
                }
            },

            formatBytes(bytes) {
                if (bytes === 0) return '0 B';
                const k = 1024;
                const sizes = ['B', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            },

            handleFormSubmit(e, form) {
                if (!this.file) return;

                // Check form HTML5 validity
                if (!form.checkValidity()) return;

                if (this.ajaxUpload) {
                    e.preventDefault();
                    this.performAjaxUpload(form);
                } else {
                    // Standard Form Submit: Run simulated upload progress while page reloads
                    this.isUploading = true;
                    this.statusText = this.translations.uploading || 'Mengunggah...';
                    this.uploadProgress = 10;
                    
                    let p = 10;
                    const simTimer = setInterval(() => {
                        if (p < 90) {
                            p += Math.floor(Math.random() * 15) + 5;
                            this.uploadProgress = Math.min(p, 90);
                        } else {
                            clearInterval(simTimer);
                        }
                    }, 150);
                }
            },

            performAjaxUpload(form) {
                this.isUploading = true;
                this.hasError = false;
                this.uploadProgress = 0;
                this.statusText = this.translations.uploading || 'Mengunggah...';

                const formData = new FormData(form);
                const xhr = new XMLHttpRequest();
                xhr.open(form.method || 'POST', form.action);
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

                // Progress Tracker
                xhr.upload.onprogress = (event) => {
                    if (event.lengthComputable) {
                        const percent = Math.round((event.loaded / event.total) * 100);
                        this.uploadProgress = percent;
                        if (percent >= 100) {
                            this.statusText = this.translations.processing || 'Memproses di server...';
                        }
                    }
                };

                // On Completed
                xhr.onload = () => {
                    if (xhr.status >= 200 && xhr.status < 400) {
                        this.uploadProgress = 100;
                        this.isCompleted = true;
                        this.isUploading = false;
                        this.statusText = this.translations.success || 'Berhasil diunggah!';

                        setTimeout(() => {
                            window.location.reload();
                        }, 500);
                    } else {
                        this.isUploading = false;
                        this.hasError = true;
                        try {
                            const res = JSON.parse(xhr.responseText);
                            if (res.errors && res.errors[this.name]) {
                                this.errorMessage = res.errors[this.name][0];
                            } else {
                                this.errorMessage = res.message || this.translations.unknownError;
                            }
                        } catch (err) {
                            this.errorMessage = this.translations.unknownError;
                        }
                    }
                };

                xhr.onerror = () => {
                    this.isUploading = false;
                    this.hasError = true;
                    this.errorMessage = this.translations.unknownError || 'Koneksi terputus saat mengunggah.';
                };

                xhr.send(formData);
            }
        };
    }
}
</script>
