<x-app-layout>
    <div class="py-6" x-data="{ target: 'all' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 px-4 sm:px-0">
                <div>
                    <h3 class="text-3xl font-black text-slate-900 dark:text-white tracking-tight">{{ __('Send Notifications') }}</h3>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium mt-1">{{ __('Send real-time notifications to users.') }}</p>
                </div>
            </div>

            <!-- Send Form -->
            <div class="premium-card p-8 bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none">
                <form action="{{ route('admin.notifications.send') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label class="text-xs font-black uppercase tracking-widest text-slate-400">{{ __('Target Audience') }}</label>
                        <div class="mt-2 flex gap-4">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="target" value="all" x-model="target" class="text-blue-600 focus:ring-blue-600 border-slate-300">
                                <span class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ __('All Users') }}</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="target" value="specific" x-model="target" class="text-blue-600 focus:ring-blue-600 border-slate-300">
                                <span class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ __('Specific User') }}</span>
                            </label>
                        </div>
                    </div>

                    <div x-show="target === 'specific'" x-transition>
                        <label class="text-xs font-black uppercase tracking-widest text-slate-400">{{ __('Select User') }}</label>
                        <select name="user_id" class="w-full mt-2 p-4 bg-slate-50 dark:bg-slate-900 border-none rounded-xl focus:ring-2 focus:ring-blue-600 dark:text-white">
                            <option value="">{{ __('Select a user...') }}</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="text-xs font-black uppercase tracking-widest text-slate-400">{{ __('Title') }}</label>
                        <input type="text" name="title" required class="w-full mt-2 p-4 bg-slate-50 dark:bg-slate-900 border-none rounded-xl focus:ring-2 focus:ring-blue-600 dark:text-white" placeholder="e.g. System Maintenance">
                    </div>

                    <div>
                        <label class="text-xs font-black uppercase tracking-widest text-slate-400">{{ __('Message') }}</label>
                        <textarea name="message" required rows="4" class="w-full mt-2 p-4 bg-slate-50 dark:bg-slate-900 border-none rounded-xl focus:ring-2 focus:ring-blue-600 dark:text-white" placeholder="Write your message here..."></textarea>
                    </div>

                    <div>
                        <label class="text-xs font-black uppercase tracking-widest text-slate-400">{{ __('Notification Type') }}</label>
                        <select name="type" class="w-full mt-2 p-4 bg-slate-50 dark:bg-slate-900 border-none rounded-xl focus:ring-2 focus:ring-blue-600 dark:text-white">
                            <option value="info">{{ __('Info') }}</option>
                            <option value="success">{{ __('Success') }}</option>
                            <option value="warning">{{ __('Warning') }}</option>
                            <option value="error">{{ __('Error') }}</option>
                        </select>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="px-6 py-3.5 bg-blue-600 text-white rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-blue-700 transition-all">{{ __('Send Notification') }}</button>
                    </div>
                </form>
            </div>

            <!-- History Table -->
            <div
                class="premium-card rounded-3xl overflow-hidden bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-xl shadow-slate-200/60 dark:shadow-none transition-all duration-300">
                <!-- Card Header -->
                <div
                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <h3 class="text-sm font-bold text-slate-700 dark:text-slate-200 uppercase tracking-widest">
                            {{ __('Notification History') }}
                        </h3>
                        <span
                            class="ml-2 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300">
                            {{ locale_num($notifications->total()) }}
                        </span>
                    </div>

                    <x-table-search 
                        :action="route('admin.notifications.index')" 
                        :placeholder="__('Search notifications...')" 
                        :autocomplete-url="route('admin.notifications.index')" 
                    />
                </div>

                <!-- Table Wrapper -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left min-w-[850px]">
                        <thead>
                            <tr
                                class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 bg-slate-50/80 dark:bg-slate-900/40 border-b border-slate-100 dark:border-slate-700">
                                <th class="px-6 py-4">{{ __('User') }}</th>
                                <th class="px-6 py-4">{{ __('Title') }}</th>
                                <th class="px-6 py-4">{{ __('Type') }}</th>
                                <th class="px-6 py-4">{{ __('Status') }}</th>
                                <th class="px-6 py-4 text-right">{{ __('Sent At') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50 dark:divide-slate-700/50">
                            @forelse($notifications as $notif)
                                <tr
                                    class="group hover:bg-gradient-to-r hover:from-slate-50 hover:to-transparent dark:hover:from-slate-900/50 dark:hover:to-transparent transition-all duration-200">
                                    <!-- User -->
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 flex items-center justify-center text-xs font-black text-slate-700 dark:text-slate-300 shadow-xs">
                                                {{ strtoupper(substr($notif->user->name ?? '?', 0, 2)) }}
                                            </div>
                                            <div>
                                                <div
                                                    class="font-bold text-slate-900 dark:text-white text-sm leading-tight group-hover:text-slate-700 dark:group-hover:text-slate-200 transition-colors">
                                                    {{ $notif->user->name ?? 'Unknown' }}
                                                </div>
                                                <div class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">
                                                    {{ $notif->user->email ?? 'N/A' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Title -->
                                    <td class="px-6 py-5 max-w-xs">
                                        <p class="font-bold text-slate-800 dark:text-slate-200 text-sm line-clamp-1">
                                            {{ $notif->title }}
                                        </p>
                                    </td>

                                    <!-- Type -->
                                    <td class="px-6 py-5">
                                        @php
                                            $typeColor = match ($notif->type) {
                                                'success' =>
                                                    'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-300 dark:border-emerald-800',
                                                'warning' =>
                                                    'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-900/30 dark:text-amber-300 dark:border-amber-800',
                                                'error' =>
                                                    'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-900/30 dark:text-rose-300 dark:border-rose-800',
                                                default =>
                                                    'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-900/30 dark:text-blue-300 dark:border-blue-800',
                                            };
                                        @endphp
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-lg text-[9px] font-black tracking-widest uppercase border {{ $typeColor }}">
                                            {{ $notif->type }}
                                        </span>
                                    </td>

                                    <!-- Status -->
                                    <td class="px-6 py-5">
                                        @if ($notif->read)
                                            <span
                                                class="inline-flex items-center px-2.5 py-1 rounded-lg text-[9px] font-black tracking-widest uppercase border bg-slate-100 text-slate-600 border-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:border-slate-600">
                                                {{ __('Read') }}
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[9px] font-black tracking-widest uppercase border bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-900/30 dark:text-blue-300 dark:border-blue-800">
                                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                                {{ __('Unread') }}
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Sent At -->
                                    <td
                                        class="px-6 py-5 text-right text-xs font-semibold text-slate-500 dark:text-slate-400 whitespace-nowrap">
                                        {{ $notif->created_at->format('d M Y, H:i') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-14 md:py-16 text-center">
                                        <div class="flex flex-col items-center gap-3 py-4">
                                            <div
                                                class="w-14 h-14 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-300 dark:text-slate-600 shadow-sm">
                                                <svg class="w-7 h-7" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                                                    </path>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-slate-600 dark:text-slate-300">
                                                    {{ __('No notifications sent yet.') }}</p>
                                                <p class="text-xs text-slate-400 dark:text-slate-500 mt-1 font-medium">
                                                    {{ __('Sent user notifications will be archived here.') }}</p>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                <div
                    class="flex flex-col sm:flex-row items-center justify-between gap-4 px-6 py-4 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50">
                    <div class="text-xs font-semibold text-slate-400 dark:text-slate-500">
                        {{ __('Showing') }}
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($notifications->firstItem() ?? 0) }}</span>
                        -
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($notifications->lastItem() ?? 0) }}</span>
                        {{ __('of') }}
                        <span class="font-bold text-slate-700 dark:text-slate-300">{{ locale_num($notifications->total()) }}</span>
                        {{ __('notifications') }}
                    </div>
                    <div class="pagination-wrapper">
                        {{ $notifications->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
