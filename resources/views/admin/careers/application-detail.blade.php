<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Header --}}
            <div class="flex items-center justify-between px-4 sm:px-0">
                <div>
                    <a href="{{ route('admin.careers.applications', $application->career_id) }}" class="inline-flex items-center gap-2 text-sm font-bold text-blue-600 dark:text-blue-400 hover:underline mb-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        {{ __('Back to Applicants') }}
                    </a>
                    <h3 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ $application->full_name }}</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium mt-1">{{ $application->career->title ?? '—' }}</p>
                </div>
                @php
                    $sc = ['pending'=>'amber','reviewed'=>'blue','accepted'=>'green','rejected'=>'rose'];
                    $c = $sc[$application->status] ?? 'slate';
                @endphp
                <span class="px-4 py-2 bg-{{ $c }}-50 dark:bg-{{ $c }}-900/20 text-{{ $c }}-600 dark:text-{{ $c }}-400 rounded-xl text-xs font-black uppercase tracking-widest border border-{{ $c }}-200 dark:border-{{ $c }}-500/20">
                    {{ __(ucfirst($application->status)) }}
                </span>
            </div>

            {{-- Status Update --}}
            <div class="bg-white dark:bg-slate-800 rounded-[2rem] border border-slate-100 dark:border-slate-700 mx-4 sm:mx-0 p-6">
                <h4 class="text-[11px] font-black uppercase tracking-widest text-slate-400 mb-4">{{ __('Update Application Status') }}</h4>
                <form action="{{ route('admin.applications.status', $application->id) }}" method="POST" class="flex flex-wrap items-center gap-3">
                    @csrf @method('PATCH')
                    <select name="status" class="flex-1 min-w-[200px] bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-2xl text-slate-900 dark:text-white px-5 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm font-semibold">
                        @foreach(['pending','reviewed','accepted','rejected'] as $s)
                            <option value="{{ $s }}" {{ $application->status === $s ? 'selected' : '' }}>{{ __(ucfirst($s)) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white text-xs font-black uppercase tracking-widest rounded-2xl transition-all shadow-lg shadow-blue-600/20">
                        {{ __('Update Status') }}
                    </button>
                </form>
                @if(session('success'))
                <p class="mt-3 text-sm text-green-600 dark:text-green-400 font-semibold">{{ session('success') }}</p>
                @endif
            </div>

            {{-- Personal Info --}}
            <div class="bg-white dark:bg-slate-800 rounded-[2rem] border border-slate-100 dark:border-slate-700 mx-4 sm:mx-0 p-8">
                <h4 class="text-[11px] font-black uppercase tracking-widest text-blue-500 mb-5">{{ __('Personal Information') }}</h4>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                    @foreach([
                        ['label' => __('Full Name'),   'value' => $application->full_name],
                        ['label' => __('Email'),        'value' => $application->email],
                        ['label' => __('Phone'),        'value' => $application->phone],
                        ['label' => __('Blood Type'),   'value' => $application->blood_type],
                        ['label' => __('NPWP'),         'value' => $application->npwp ?: '—'],
                        ['label' => __('Applied At'),   'value' => $application->created_at->format('d M Y, H:i')],
                    ] as $info)
                    <div>
                        <div class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">{{ $info['label'] }}</div>
                        <div class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $info['value'] }}</div>
                    </div>
                    @endforeach
                    <div class="col-span-2 md:col-span-3">
                        <div class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">{{ __('Full Address') }}</div>
                        <div class="text-sm font-semibold text-slate-800 dark:text-slate-200">{{ $application->address }}</div>
                    </div>
                </div>
            </div>

            {{-- Documents --}}
            <div class="bg-white dark:bg-slate-800 rounded-[2rem] border border-slate-100 dark:border-slate-700 mx-4 sm:mx-0 p-8">
                <h4 class="text-[11px] font-black uppercase tracking-widest text-blue-500 mb-5">{{ __('Application Documents') }}</h4>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ asset('storage/' . $application->cv_path) }}" target="_blank" class="inline-flex items-center gap-3 px-5 py-3 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-500/20 text-blue-700 dark:text-blue-400 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-blue-100 dark:hover:bg-blue-900/40 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        {{ __('CV / Resume') }}
                    </a>
                    @if($application->cover_letter_path)
                    <a href="{{ asset('storage/' . $application->cover_letter_path) }}" target="_blank" class="inline-flex items-center gap-3 px-5 py-3 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-slate-100 dark:hover:bg-slate-700 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        {{ __('Cover Letter') }}
                    </a>
                    @endif
                </div>
            </div>

            {{-- Q&A Answers --}}
            @if($application->answers->count() > 0)
            <div class="bg-white dark:bg-slate-800 rounded-[2rem] border border-slate-100 dark:border-slate-700 mx-4 sm:mx-0 p-8">
                <h4 class="text-[11px] font-black uppercase tracking-widest text-amber-500 mb-5">{{ __('Company Questions & Answers') }}</h4>
                <div class="space-y-6">
                    @foreach($application->answers as $answer)
                    <div>
                        <div class="flex items-start gap-2 mb-2">
                            <span class="w-6 h-6 bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 rounded-lg flex items-center justify-center text-xs font-black shrink-0">Q</span>
                            <p class="text-sm font-bold text-slate-800 dark:text-slate-200">{{ $answer->question->question ?? '—' }}</p>
                        </div>
                        <div class="ml-8 p-4 bg-slate-50 dark:bg-slate-900/50 rounded-xl border border-slate-100 dark:border-slate-700">
                            <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed">{{ $answer->answer }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>
