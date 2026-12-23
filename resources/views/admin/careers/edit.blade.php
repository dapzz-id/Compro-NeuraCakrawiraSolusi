<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 px-4 sm:px-0">
                <div>
                    <h3 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">
                        {{ __('Edit Career') }}</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium mt-1">
                        {{ __('Update the details for this job opening.') }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.careers.index') }}"
                        class="flex items-center gap-2 px-6 py-3.5 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-slate-200 dark:hover:bg-slate-700 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        {{ __('Back') }}
                    </a>
                </div>
            </div>

            <div
                class="premium-card rounded-[2.5rem] bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 mx-4 sm:mx-0 p-8 md:p-10">
                <form action="{{ route('admin.careers.update', $career->id) }}" method="POST" class="space-y-8">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="title"
                            class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">{{ __('Position Name') }}</label>
                        <input type="text" name="title" id="title" required value="{{ old('title', $career->title) }}"
                            placeholder="{{ __('e.g. Senior Frontend Developer') }}"
                            class="w-full bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder:text-slate-400 dark:placeholder:text-slate-600">
                        <x-input-error :messages="$errors->get('title')" class="mt-2 text-xs text-rose-500 font-bold" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label for="type"
                                class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">{{ __('Job Type') }}</label>
                            <select name="type" id="type" required
                                class="w-full bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                <option value="Full-time" {{ old('type', $career->type) == 'Full-time' ? 'selected' : '' }}>{{ __('Full-time') }}</option>
                                <option value="Part-time" {{ old('type', $career->type) == 'Part-time' ? 'selected' : '' }}>{{ __('Part-time') }}</option>
                                <option value="Contract" {{ old('type', $career->type) == 'Contract' ? 'selected' : '' }}>
                                    {{ __('Contract') }}</option>
                                <option value="Internship" {{ old('type', $career->type) == 'Internship' ? 'selected' : '' }}>{{ __('Internship') }}</option>
                            </select>
                            <x-input-error :messages="$errors->get('type')"
                                class="mt-2 text-xs text-rose-500 font-bold" />
                        </div>
                        <div>
                            <label for="location"
                                class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">{{ __('Work System / Location') }}</label>
                            <select name="location" id="location" required
                                class="w-full bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                <option value="Remote (WFH)" {{ old('location', $career->location) == 'Remote (WFH)' ? 'selected' : '' }}>{{ __('Remote (WFH)') }}</option>
                                <option value="Hybrid" {{ old('location', $career->location) == 'Hybrid' ? 'selected' : '' }}>{{ __('Hybrid') }}</option>
                                <option value="On-site (WFO)" {{ old('location', $career->location) == 'On-site (WFO)' ? 'selected' : '' }}>{{ __('On-site (WFO)') }}</option>
                            </select>
                            <x-input-error :messages="$errors->get('location')"
                                class="mt-2 text-xs text-rose-500 font-bold" />
                        </div>
                    </div>

                    <div>
                        <label for="description"
                            class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">{{ __('Job Description') }}</label>
                        <textarea name="description" id="description" rows="5" required
                            placeholder="{{ __('Describe the responsibilities and expectations for this role...') }}"
                            class="w-full bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder:text-slate-400 dark:placeholder:text-slate-600">{{ old('description', $career->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')"
                            class="mt-2 text-xs text-rose-500 font-bold" />
                    </div>

                    <div>
                        <label for="requirements"
                            class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">{{ __('Special Requirements (Optional)') }}</label>
                        <textarea name="requirements" id="requirements" rows="5"
                            placeholder="{{ __('List any specific skills, qualifications, or experience required...') }}"
                            class="w-full bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder:text-slate-400 dark:placeholder:text-slate-600">{{ old('requirements', $career->requirements) }}</textarea>
                        <x-input-error :messages="$errors->get('requirements')"
                            class="mt-2 text-xs text-rose-500 font-bold" />
                    </div>

                    {{-- Salary Range --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="salary_min"
                                class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">{{ __('Minimum Salary (IDR)') }}
                                <span
                                    class="text-slate-400 normal-case font-medium">({{ __('Optional') }})</span></label>
                            <input type="number" name="salary_min" id="salary_min" min="0"
                                value="{{ old('salary_min', $career->salary_min) }}" placeholder="e.g. 5000000"
                                class="w-full bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder:text-slate-400 dark:placeholder:text-slate-600">
                            <x-input-error :messages="$errors->get('salary_min')"
                                class="mt-2 text-xs text-rose-500 font-bold" />
                        </div>
                        <div>
                            <label for="salary_max"
                                class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">{{ __('Maximum Salary (IDR)') }}
                                <span
                                    class="text-slate-400 normal-case font-medium">({{ __('Optional') }})</span></label>
                            <input type="number" name="salary_max" id="salary_max" min="0"
                                value="{{ old('salary_max', $career->salary_max) }}" placeholder="e.g. 10000000"
                                class="w-full bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder:text-slate-400 dark:placeholder:text-slate-600">
                            <x-input-error :messages="$errors->get('salary_max')"
                                class="mt-2 text-xs text-rose-500 font-bold" />
                        </div>
                    </div>

                    <div
                        class="flex items-center gap-4 p-5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl">
                        <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $career->is_active) ? 'checked' : '' }}
                            class="w-6 h-6 rounded-lg border-slate-300 dark:border-slate-600 text-blue-600 focus:ring-blue-500 dark:bg-slate-800 transition-all cursor-pointer">
                        <div>
                            <label for="is_active"
                                class="block text-sm font-black text-slate-900 dark:text-white cursor-pointer">{{ __('Active Status') }}</label>
                            <p class="text-xs font-medium text-slate-500 dark:text-slate-400 mt-0.5">
                                {{ __('If checked, this opening will be visible on the public careers page.') }}</p>
                        </div>
                    </div>

                    <div class="pt-6">
                        <button type="submit"
                            class="w-full md:w-auto px-10 py-4 bg-blue-600 text-white rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-blue-700 hover:shadow-xl hover:shadow-blue-600/20 transition-all">
                            {{ __('Update Career') }}
                        </button>
                    </div>
                </form>
            </div>

            {{-- Qualification Questions Manager --}}
            <div
                class="premium-card rounded-[2.5rem] bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 mx-4 sm:mx-0 p-8 md:p-10">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-xl font-black text-slate-900 dark:text-white">
                            {{ __('Qualification Questions') }}</h3>
                        <p class="text-slate-500 dark:text-slate-400 text-sm font-medium mt-1">
                            {{ __('Applicants will be required to answer these questions when applying.') }}</p>
                    </div>
                    <span
                        class="px-4 py-2 bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 rounded-xl text-xs font-black uppercase tracking-widest border border-amber-200 dark:border-amber-500/20">
                        {{ $career->questions->count() }} {{ __('Questions') }}
                    </span>
                </div>

                {{-- Existing Questions --}}
                @if($career->questions->count() > 0)
                    <div class="space-y-3 mb-8">
                        @foreach($career->questions as $q)
                            <div
                                class="flex items-start justify-between gap-4 p-5 bg-slate-50 dark:bg-slate-900/50 rounded-2xl border border-slate-100 dark:border-slate-700">
                                <div class="flex items-start gap-3 flex-1 min-w-0">
                                    <span
                                        class="w-7 h-7 bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 rounded-lg flex items-center justify-center text-xs font-black shrink-0 mt-0.5">{{ $loop->iteration }}</span>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-semibold text-slate-800 dark:text-slate-200 leading-snug">
                                            {{ $q->question }}</p>
                                        <span
                                            class="inline-block mt-1.5 text-[10px] font-black uppercase tracking-widest {{ $q->is_required ? 'text-rose-500' : 'text-slate-400' }}">
                                            {{ $q->is_required ? __('Required') : __('Optional') }}
                                        </span>
                                    </div>
                                </div>
                                <form action="{{ route('admin.questions.destroy', $q->id) }}" method="POST"
                                    data-confirm="{{ __('Delete this question?') }}" data-confirm-danger="true">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="p-2.5 bg-rose-50 dark:bg-rose-900/20 text-rose-500 hover:text-rose-600 hover:bg-rose-100 dark:hover:bg-rose-900/40 rounded-xl transition-all border border-rose-200 dark:border-rose-500/20">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                            </path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-slate-400 dark:text-slate-600 text-sm mb-8">
                        {{ __('No questions added yet.') }}
                    </div>
                @endif

                {{-- Add New Question Form --}}
                <div class="border-t border-slate-100 dark:border-slate-700 pt-6">
                    <h4 class="text-[11px] font-black uppercase tracking-widest text-slate-400 mb-4">
                        {{ __('Add New Question') }}</h4>
                    <form action="{{ route('admin.careers.questions.store', $career->id) }}" method="POST"
                        class="space-y-4">
                        @csrf
                        <div>
                            <textarea name="question" rows="2" required
                                placeholder="{{ __('e.g. Why do you want to join Neura Cakrawira Solusi?') }}"
                                class="w-full bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white px-5 py-4 focus:ring-2 focus:ring-amber-400 focus:border-transparent transition-all placeholder:text-slate-400 text-sm"></textarea>
                        </div>
                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" name="is_required" value="1" checked
                                    class="w-5 h-5 rounded-lg border-slate-300 text-amber-500 focus:ring-amber-400 dark:bg-slate-800">
                                <span
                                    class="text-sm font-semibold text-slate-700 dark:text-slate-300">{{ __('Mark as required') }}</span>
                            </label>
                            <button type="submit"
                                class="px-6 py-3 bg-amber-500 hover:bg-amber-600 text-white text-xs font-black uppercase tracking-widest rounded-2xl transition-all shadow-lg shadow-amber-500/20">
                                + {{ __('Add Question') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>