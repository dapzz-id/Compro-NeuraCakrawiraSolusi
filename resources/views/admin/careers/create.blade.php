<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 px-4 sm:px-0">
                <div>
                    <h3 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Add Career') }}</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium mt-1">{{ __('Publish a new job opening to attract top talent.') }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.careers.index') }}" class="flex items-center gap-2 px-6 py-3.5 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-slate-200 dark:hover:bg-slate-700 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        {{ __('Back') }}
                    </a>
                </div>
            </div>

            <div class="premium-card rounded-[2.5rem] bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 mx-4 sm:mx-0 p-8 md:p-10">
                <form action="{{ route('admin.careers.store') }}" method="POST" class="space-y-8">
                    @csrf
                    
                    <div>
                        <label for="title" class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">{{ __('Position Name') }}</label>
                        <input type="text" name="title" id="title" required value="{{ old('title') }}" placeholder="{{ __('e.g. Senior Frontend Developer') }}" class="w-full bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder:text-slate-400 dark:placeholder:text-slate-600">
                        <x-input-error :messages="$errors->get('title')" class="mt-2 text-xs text-rose-500 font-bold" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label for="type" class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">{{ __('Job Type') }}</label>
                            <select name="type" id="type" required class="w-full bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                <option value="Full-time" {{ old('type') == 'Full-time' ? 'selected' : '' }}>{{ __('Full-time') }}</option>
                                <option value="Part-time" {{ old('type') == 'Part-time' ? 'selected' : '' }}>{{ __('Part-time') }}</option>
                                <option value="Contract" {{ old('type') == 'Contract' ? 'selected' : '' }}>{{ __('Contract') }}</option>
                                <option value="Internship" {{ old('type') == 'Internship' ? 'selected' : '' }}>{{ __('Internship') }}</option>
                            </select>
                            <x-input-error :messages="$errors->get('type')" class="mt-2 text-xs text-rose-500 font-bold" />
                        </div>
                        <div>
                            <label for="location" class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">{{ __('Work System / Location') }}</label>
                            <select name="location" id="location" required class="w-full bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                <option value="Remote (WFH)" {{ old('location') == 'Remote (WFH)' ? 'selected' : '' }}>{{ __('Remote (WFH)') }}</option>
                                <option value="Hybrid" {{ old('location') == 'Hybrid' ? 'selected' : '' }}>{{ __('Hybrid') }}</option>
                                <option value="On-site (WFO)" {{ old('location') == 'On-site (WFO)' ? 'selected' : '' }}>{{ __('On-site (WFO)') }}</option>
                            </select>
                            <x-input-error :messages="$errors->get('location')" class="mt-2 text-xs text-rose-500 font-bold" />
                        </div>
                    </div>

                    <div>
                        <label for="description" class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">{{ __('Job Description') }}</label>
                        <textarea name="description" id="description" rows="5" required placeholder="{{ __('Describe the responsibilities and expectations for this role...') }}" class="w-full bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder:text-slate-400 dark:placeholder:text-slate-600">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2 text-xs text-rose-500 font-bold" />
                    </div>

                    <div>
                        <label for="requirements" class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">{{ __('Special Requirements (Optional)') }}</label>
                        <textarea name="requirements" id="requirements" rows="5" placeholder="{{ __('List any specific skills, qualifications, or experience required...') }}" class="w-full bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder:text-slate-400 dark:placeholder:text-slate-600">{{ old('requirements') }}</textarea>
                        <x-input-error :messages="$errors->get('requirements')" class="mt-2 text-xs text-rose-500 font-bold" />
                    </div>

                    {{-- Salary Range --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="salary_min" class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">{{ __('Minimum Salary (IDR)') }} <span class="text-slate-400 normal-case font-medium">({{ __('Optional') }})</span></label>
                            <input type="number" name="salary_min" id="salary_min" min="0" value="{{ old('salary_min') }}" placeholder="e.g. 5000000" class="w-full bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder:text-slate-400 dark:placeholder:text-slate-600">
                            <x-input-error :messages="$errors->get('salary_min')" class="mt-2 text-xs text-rose-500 font-bold" />
                        </div>
                        <div>
                            <label for="salary_max" class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">{{ __('Maximum Salary (IDR)') }} <span class="text-slate-400 normal-case font-medium">({{ __('Optional') }})</span></label>
                            <input type="number" name="salary_max" id="salary_max" min="0" value="{{ old('salary_max') }}" placeholder="e.g. 10000000" class="w-full bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder:text-slate-400 dark:placeholder:text-slate-600">
                            <x-input-error :messages="$errors->get('salary_max')" class="mt-2 text-xs text-rose-500 font-bold" />
                        </div>
                    </div>

                    <div class="flex items-center gap-4 p-5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl">
                        <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="w-6 h-6 rounded-lg border-slate-300 dark:border-slate-600 text-blue-600 focus:ring-blue-500 dark:bg-slate-800 transition-all cursor-pointer">
                        <div>
                            <label for="is_active" class="block text-sm font-black text-slate-900 dark:text-white cursor-pointer">{{ __('Active Status') }}</label>
                            <p class="text-xs font-medium text-slate-500 dark:text-slate-400 mt-0.5">{{ __('If checked, this opening will be visible on the public careers page.') }}</p>
                        </div>
                    </div>

                    <div class="pt-6">
                        <button type="submit" class="w-full md:w-auto px-10 py-4 bg-blue-600 text-white rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-blue-700 hover:shadow-xl hover:shadow-blue-600/20 transition-all">
                            {{ __('Save Career') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
