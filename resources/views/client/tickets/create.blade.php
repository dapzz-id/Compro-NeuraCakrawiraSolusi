<x-app-layout>
    <x-slot name="header">
        {{ __('Open New Support Ticket') }}
    </x-slot>

    <div class="max-w-3xl mx-auto py-10">
        <div class="premium-card p-12 rounded-[3rem] bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-2xl shadow-slate-200/50 dark:shadow-none">
            <div class="mb-12">
                <h3 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Submit Ticket') }}</h3>
                <p class="text-slate-500 dark:text-slate-400 text-xs font-bold mt-1 italic">{{ __('Our team will respond to your request as soon as possible.') }}</p>
            </div>

            <form action="{{ route('client.tickets.store') }}" method="POST" class="space-y-10">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="space-y-3">
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 ml-1">{{ __('Issue Subject') }}</label>
                        <input type="text" name="subject" value="{{ request('subject') }}" required placeholder="{{ __('e.g. Service Activation Issue') }}" class="w-full px-6 py-5 bg-slate-50 dark:bg-slate-900 border-none rounded-2xl font-bold text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-600/10 transition-all placeholder-slate-300 dark:placeholder-slate-700">
                    </div>
                    <div class="space-y-3">
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 ml-1">{{ __('Priority') }}</label>
                        <select name="priority" class="w-full px-6 py-5 bg-slate-50 dark:bg-slate-900 border-none rounded-2xl font-bold text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-600/10 transition-all appearance-none cursor-pointer">
                            <option value="low">{{ __('Low') }}</option>
                            <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>{{ __('Medium') }}</option>
                            <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>{{ __('High') }}</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 ml-1">{{ __('Detailed Message') }}</label>
                    <textarea name="message" rows="6" required placeholder="{{ __('Explain your issue in detail so our team can help you faster...') }}" class="w-full px-6 py-6 bg-slate-50 dark:bg-slate-900 border-none rounded-[2rem] font-medium text-slate-900 dark:text-white focus:ring-4 focus:ring-blue-600/10 transition-all placeholder-slate-300 dark:placeholder-slate-700">{{ request('message') }}</textarea>
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-end gap-6 pt-6">
                    <a href="{{ route('client.tickets.index') }}" class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-widest hover:text-slate-900 dark:hover:text-white transition-colors">
                        {{ __('Cancel') }}
                    </a>
                    <button type="submit" class="w-full sm:w-auto px-12 py-5 bg-slate-900 dark:bg-blue-600 text-white rounded-[1.5rem] font-black text-[10px] uppercase tracking-[0.2em] hover:bg-blue-600 dark:hover:bg-blue-700 transition-all shadow-2xl shadow-slate-900/10 dark:shadow-blue-600/20">
                        {{ __('Send Ticket') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
