<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 px-4 sm:px-0">
                <div>
                    <h1 class="text-3xl font-black text-slate-900 dark:text-white tracking-tighter">{{ __('Manage Client Logos') }}</h1>
                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ __('Add or remove client logos for the welcome page.') }}</p>
                </div>
            </div>

            <!-- Form Section -->
            <div class="bg-white dark:bg-slate-800 rounded-[2rem] border border-slate-100 dark:border-slate-700 p-6 md:p-8 shadow-xl shadow-slate-100/50 dark:shadow-none">
                <form action="{{ route('admin.logos.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">{{ __('Client Name') }}</label>
                            <input type="text" name="name" class="w-full px-5 py-4 bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-700 rounded-xl font-bold focus:ring-4 focus:ring-blue-600/10 focus:border-blue-600 transition-all text-slate-900 dark:text-white" required>
                        </div>
                        <div>
                            <x-file-upload 
                                name="logo" 
                                id="logo"
                                accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml"
                                :maxSize="2"
                                :label="__('Logo (Image)')"
                                :hint="__('PNG, JPG, WebP, SVG (Maks. 2MB)')"
                                :required="true"
                                :ajaxUpload="true"
                            />
                        </div>
                    </div>
                    <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-xl font-black text-xs uppercase tracking-widest hover:bg-blue-700 transition-all">
                        {{ __('Add Logo') }}
                    </button>
                </form>
            </div>

            <!-- List Section -->
            <div class="bg-white dark:bg-slate-800 rounded-[2rem] border border-slate-100 dark:border-slate-700 p-6 md:p-8 shadow-xl shadow-slate-100/50 dark:shadow-none">
                <h2 class="text-xl font-black text-slate-900 dark:text-white mb-6">{{ __('Current Logos') }}</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
                    @foreach($logos as $logo)
                        <div class="relative group bg-slate-50 dark:bg-slate-900 p-4 rounded-2xl border border-slate-100 dark:border-slate-700 flex flex-col items-center justify-center">
                            <img src="{{ asset('storage/' . $logo->logo_path) }}" alt="{{ $logo->name }}" class="h-12 object-contain dark:brightness-110">
                            <p class="text-xs font-bold text-slate-500 dark:text-slate-400 mt-2 text-center">{{ $logo->name }}</p>
                            
                            <form action="{{ route('admin.logos.destroy', $logo->id) }}" method="POST" class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1 bg-red-100 text-red-600 rounded-full hover:bg-red-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
