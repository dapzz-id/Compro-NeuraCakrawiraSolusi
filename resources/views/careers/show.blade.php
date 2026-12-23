<x-app-layout>
    <div class="py-16">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Back Link + Header --}}
            <div class="px-4 sm:px-0">
                <a href="{{ route('careers.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-blue-600 dark:text-blue-400 hover:underline mb-4">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    {{ __('Back to Careers') }}
                </a>
                <div class="flex flex-col md:flex-row md:items-center gap-4">
                    <div class="flex-1">
                        <h1 class="text-4xl font-black text-slate-900 dark:text-white tracking-tight">{{ $career->title }}</h1>
                        <div class="flex flex-wrap items-center gap-3 mt-3">
                            <span class="px-3 py-1.5 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-xl text-[11px] font-black uppercase tracking-widest">{{ $career->type }}</span>
                            <span class="px-3 py-1.5 bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 rounded-xl text-[11px] font-black uppercase tracking-widest">{{ $career->location }}</span>
                            @if($career->salary_min || $career->salary_max)
                            <span class="px-3 py-1.5 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600 dark:text-emerald-400 rounded-xl text-[11px] font-black tracking-widest border border-emerald-200 dark:border-emerald-500/20">
                                💰 IDR {{ number_format($career->salary_min ?? 0, 0, ',', '.') }}@if($career->salary_max) – IDR {{ number_format($career->salary_max, 0, ',', '.') }}@endif
                            </span>
                            @endif
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 rounded-xl text-[11px] font-black uppercase tracking-widest border border-green-200 dark:border-green-500/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>{{ __('Open') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Job Detail Card --}}
            <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] border border-slate-100 dark:border-slate-700 mx-4 sm:mx-0 p-8 space-y-6">
                <div>
                    <h2 class="text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-3">{{ __('Job Description') }}</h2>
                    <div class="text-slate-700 dark:text-slate-300 leading-relaxed whitespace-pre-line">{{ $career->description }}</div>
                </div>
                @if($career->requirements)
                <div class="border-t border-slate-100 dark:border-slate-700 pt-6">
                    <h2 class="text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-3">{{ __('Requirements') }}</h2>
                    <div class="text-slate-700 dark:text-slate-300 leading-relaxed whitespace-pre-line">{{ $career->requirements }}</div>
                </div>
                @endif
                @if($career->questions->count() > 0)
                <div class="border-t border-slate-100 dark:border-slate-700 pt-6">
                    <h2 class="text-[11px] font-black uppercase tracking-widest text-amber-500 mb-4">{{ __('Company Questions') }}</h2>
                    <div class="space-y-2">
                        @foreach($career->questions as $q)
                        <div class="flex items-start gap-2 text-sm text-slate-600 dark:text-slate-300">
                            <span class="text-amber-500 font-black">Q{{ $loop->iteration }}.</span>
                            {{ $q->question }}@if($q->is_required)<span class="text-rose-500 ml-1">*</span>@endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Application Form --}}
            <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] border border-slate-100 dark:border-slate-700 mx-4 sm:mx-0 p-8 md:p-10">
                <h2 class="text-2xl font-black text-slate-900 dark:text-white mb-1">{{ __('Apply for this Position') }}</h2>
                <p class="text-slate-500 dark:text-slate-400 text-sm font-medium mb-8">{{ __('Please fill in all required fields carefully.') }}</p>

                @if($errors->any())
                    <div class="mb-8 p-5 bg-rose-50 dark:bg-rose-900/20 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-400 rounded-2xl text-sm font-semibold space-y-1">
                        <div class="font-black mb-2">{{ __('Please fix the following errors:') }}</div>
                        @foreach($errors->all() as $error)
                            <div class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('careers.apply', $career->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf

                    {{-- Step 1: Personal Information --}}
                    <div>
                        <h3 class="text-[11px] font-black uppercase tracking-widest text-blue-500 dark:text-blue-400 mb-5 flex items-center gap-2">
                            <span class="w-6 h-6 bg-blue-500 text-white rounded-lg flex items-center justify-center text-xs font-black">1</span>
                            {{ __('Personal Information') }}
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label for="full_name" class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">{{ __('Full Name') }} <span class="text-rose-500">*</span></label>
                                <input type="text" name="full_name" id="full_name" required value="{{ old('full_name', auth()->user()->name ?? '') }}" placeholder="{{ __('Your legal full name') }}" class="w-full bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder:text-slate-400 @error('full_name') border-rose-500 @enderror">
                                <x-input-error :messages="$errors->get('full_name')" class="mt-2 text-xs text-rose-500 font-bold" />
                            </div>
                            <div>
                                <label for="npwp" class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">{{ __('NPWP') }} <span class="text-slate-400">({{ __('Optional') }})</span></label>
                                <input type="text" name="npwp" id="npwp" value="{{ old('npwp') }}" placeholder="00.000.000.0-000.000" class="w-full bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder:text-slate-400">
                            </div>
                            <div>
                                <label for="blood_type" class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">{{ __('Blood Type') }} <span class="text-rose-500">*</span></label>
                                <select name="blood_type" id="blood_type" required class="w-full bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('blood_type') border-rose-500 @enderror">
                                    <option value="">-- {{ __('Select Blood Type') }} --</option>
                                    @foreach(['A', 'B', 'AB', 'O', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bt)
                                        <option value="{{ $bt }}" {{ old('blood_type') == $bt ? 'selected' : '' }}>{{ $bt }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('blood_type')" class="mt-2 text-xs text-rose-500 font-bold" />
                            </div>
                            <div class="md:col-span-2">
                                <label for="address" class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">{{ __('Full Address') }} <span class="text-rose-500">*</span></label>
                                <textarea name="address" id="address" rows="3" required placeholder="{{ __('Your complete residential address') }}" class="w-full bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder:text-slate-400 @error('address') border-rose-500 @enderror">{{ old('address') }}</textarea>
                                <x-input-error :messages="$errors->get('address')" class="mt-2 text-xs text-rose-500 font-bold" />
                            </div>
                        </div>
                    </div>

                    {{-- Step 2: Contact --}}
                    <div class="border-t border-slate-100 dark:border-slate-700 pt-8">
                        <h3 class="text-[11px] font-black uppercase tracking-widest text-blue-500 dark:text-blue-400 mb-5 flex items-center gap-2">
                            <span class="w-6 h-6 bg-blue-500 text-white rounded-lg flex items-center justify-center text-xs font-black">2</span>
                            {{ __('Contact Information') }}
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="phone" class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">{{ __('Phone Number') }} <span class="text-rose-500">*</span></label>
                                <input type="tel" name="phone" id="phone" required value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" class="w-full bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder:text-slate-400 @error('phone') border-rose-500 @enderror">
                                <x-input-error :messages="$errors->get('phone')" class="mt-2 text-xs text-rose-500 font-bold" />
                            </div>
                            <div>
                                <label for="email" class="block text-[11px] font-black uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">{{ __('Email Address') }} <span class="text-rose-500">*</span></label>
                                <input type="email" name="email" id="email" required value="{{ old('email', auth()->user()->email ?? '') }}" placeholder="you@example.com" class="w-full bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white px-5 py-4 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all placeholder:text-slate-400 @error('email') border-rose-500 @enderror">
                                <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-rose-500 font-bold" />
                            </div>
                        </div>
                    </div>

                    {{-- Step 3: Documents --}}
                    <div class="border-t border-slate-100 dark:border-slate-700 pt-8">
                        <h3 class="text-[11px] font-black uppercase tracking-widest text-blue-500 dark:text-blue-400 mb-5 flex items-center gap-2">
                            <span class="w-6 h-6 bg-blue-500 text-white rounded-lg flex items-center justify-center text-xs font-black">3</span>
                            {{ __('Application Documents') }}
                        </h3>
                        <div class="space-y-6">
                            <div>
                                <x-file-upload 
                                    name="cv" 
                                    id="cv" 
                                    accept=".pdf,.doc,.docx" 
                                    :maxSize="5" 
                                    :label="__('CV / Resume')" 
                                    :hint="__('PDF, DOC, DOCX (Maks. 5MB)')" 
                                    :required="true"
                                />
                                <x-input-error :messages="$errors->get('cv')" class="mt-2 text-xs text-rose-500 font-bold" />
                            </div>
                            <div>
                                <x-file-upload 
                                    name="cover_letter" 
                                    id="cover_letter" 
                                    accept=".pdf,.doc,.docx" 
                                    :maxSize="5" 
                                    :label="__('Cover Letter') . ' (' . __('Optional') . ')'" 
                                    :hint="__('PDF, DOC, DOCX (Maks. 5MB)')" 
                                />
                                <x-input-error :messages="$errors->get('cover_letter')" class="mt-2 text-xs text-rose-500 font-bold" />
                            </div>
                        </div>
                    </div>

                    {{-- Step 4: Company Q&A --}}
                    @if($career->questions->count() > 0)
                    <div class="border-t border-slate-100 dark:border-slate-700 pt-8">
                        <h3 class="text-[11px] font-black uppercase tracking-widest text-amber-500 mb-5 flex items-center gap-2">
                            <span class="w-6 h-6 bg-amber-500 text-white rounded-lg flex items-center justify-center text-xs font-black">4</span>
                            {{ __('Company Questions') }}
                        </h3>
                        <div class="space-y-6">
                            @foreach($career->questions as $q)
                            <div>
                                <label for="question_{{ $q->id }}" class="block text-sm font-bold text-slate-700 dark:text-slate-200 mb-2">
                                    {{ $loop->iteration }}. {{ $q->question }}
                                    @if($q->is_required)<span class="text-rose-500 ml-1">*</span>@else<span class="text-slate-400 text-xs font-normal ml-2">({{ __('Optional') }})</span>@endif
                                </label>
                                <textarea name="question_{{ $q->id }}" id="question_{{ $q->id }}" rows="3" {{ $q->is_required ? 'required' : '' }} placeholder="{{ __('Your answer...') }}" class="w-full bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white px-5 py-4 focus:ring-2 focus:ring-amber-400 focus:border-transparent transition-all placeholder:text-slate-400 @error('question_'.$q->id) border-rose-500 @enderror">{{ old('question_' . $q->id) }}</textarea>
                                <x-input-error :messages="$errors->get('question_'.$q->id)" class="mt-2 text-xs text-rose-500 font-bold" />
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Submit --}}
                    <div class="pt-6 border-t border-slate-100 dark:border-slate-700 flex flex-col md:flex-row items-center justify-between gap-4">
                        <p class="text-xs text-slate-400 font-medium max-w-md">{{ __('By submitting this application, you confirm that all information provided is accurate and complete.') }}</p>
                        <button type="submit" class="w-full md:w-auto px-10 py-4 bg-blue-600 text-white rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-blue-700 hover:shadow-xl hover:shadow-blue-600/20 transition-all whitespace-nowrap">
                            {{ __('Submit Application') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
