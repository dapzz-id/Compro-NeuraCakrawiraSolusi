<x-app-layout>
    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Header Section -->
            <div class="flex items-center justify-between px-4 sm:px-0">
                <a href="{{ route('admin.tickets.index') }}" class="flex items-center gap-2 text-slate-500 hover:text-slate-900 dark:hover:text-white transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    <span class="text-sm font-bold">{{ __('Back to Tickets') }}</span>
                </a>
            </div>

            <!-- Process Extension Card -->
            <div class="premium-card bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none overflow-hidden p-8 md:p-12 mb-8">
                <h4 class="text-lg font-black text-slate-900 dark:text-white mb-4">{{ __('Process Service Extension') }}</h4>
                <form action="{{ route('admin.tickets.extend', $ticket->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="text-xs font-black uppercase tracking-widest text-slate-400">{{ __('Select Service Account') }}</label>
                        <select name="akun_service_id" required class="w-full mt-2 p-4 bg-slate-50 dark:bg-slate-900 border-none rounded-xl focus:ring-2 focus:ring-blue-600 dark:text-white">
                            <option value="">{{ __('Select a service...') }}</option>
                            @foreach($akunServices as $akun)
                                <option value="{{ $akun->id }}">{{ $akun->service->name ?? 'Service' }} ({{ $akun->username }}) - Exp: {{ \Carbon\Carbon::parse($akun->active_until)->format('d M Y') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-black uppercase tracking-widest text-slate-400">{{ __('Select Plan') }}</label>
                        <select name="service_plan_id" required class="w-full mt-2 p-4 bg-slate-50 dark:bg-slate-900 border-none rounded-xl focus:ring-2 focus:ring-blue-600 dark:text-white">
                            <option value="">{{ __('Select a plan...') }}</option>
                            @foreach($plans as $plan)
                                <option value="{{ $plan->id }}">{{ $plan->service->name ?? 'Service' }} - {{ $plan->name }} (Rp {{ number_format($plan->price, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="px-6 py-3.5 bg-green-600 text-white rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-green-700 transition-all">{{ __('Approve & Generate Invoice') }}</button>
                    </div>
                </form>
            </div>

            <!-- Ticket Detail Card -->
            <div class="premium-card bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-[2.5rem] shadow-xl shadow-slate-200/50 dark:shadow-none overflow-hidden">
                <div class="p-8 md:p-12 border-b border-slate-100 dark:border-slate-700">
                    <div class="flex flex-col md:flex-row justify-between gap-6">
                        <div>
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Ticket') }} #{{ $ticket->ticket_id }}</span>
                            <h3 class="text-2xl md:text-3xl font-black text-slate-900 dark:text-white mt-1">{{ $ticket->subject }}</h3>
                            <div class="mt-2 text-sm text-slate-500">
                                <span>{{ __('By') }} <span class="font-bold text-slate-700 dark:text-slate-200">{{ $ticket->user->name ?? 'Unknown' }}</span></span>
                                <span class="mx-2">•</span>
                                <span>{{ $ticket->created_at->format('d M Y H:i') }}</span>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ __('Status') }}</span>
                            <div class="mt-1">
                                <span class="text-xs font-black uppercase tracking-widest px-3 py-1.5 rounded-full @if($ticket->status==='open') bg-amber-100 text-amber-700 @elseif($ticket->status==='answered') bg-blue-100 text-blue-700 @else bg-slate-100 text-slate-600 @endif">
                                    {{ $ticket->status }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Messages -->
                <div class="p-8 md:p-12 space-y-6 max-h-[500px] overflow-y-auto bg-slate-50 dark:bg-slate-900/50">
                    @forelse($ticket->messages as $message)
                        <div class="flex {{ $message->user_id === auth()->id() ? 'justify-end' : 'justify-start' }} mb-4">
                            <div class="flex flex-col {{ $message->user_id === auth()->id() ? 'items-end' : 'items-start' }} max-w-[75%]">
                                @if($message->user_id !== auth()->id())
                                    <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 mb-1 ml-2">
                                        {{ $message->user->name ?? 'Unknown' }}
                                    </span>
                                @endif
                                <div class="p-4 {{ $message->user_id === auth()->id() ? 'bg-blue-600 text-white rounded-2xl rounded-br-none' : 'bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 text-slate-800 dark:text-slate-200 rounded-2xl rounded-bl-none' }} shadow-sm">
                                    @if($message->replyTo)
                                        <div class="mb-2 p-2 bg-black/5 dark:bg-white/5 rounded-lg text-xs border-l-2 border-blue-500">
                                            <span class="font-black {{ $message->user_id === auth()->id() ? 'text-blue-200' : 'text-blue-600' }}">{{ $message->replyTo->user->name ?? 'Unknown' }}</span>
                                            <p class="truncate text-slate-500 dark:text-slate-400">{{ $message->replyTo->message }}</p>
                                        </div>
                                    @endif
                                    <div class="text-sm leading-relaxed font-medium">
                                        {{ $message->message }}
                                    </div>
                                    @if($message->attachment_path)
                                        <div class="mt-2">
                                            <a href="{{ asset('storage/' . $message->attachment_path) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $message->attachment_path) }}" alt="Attachment" class="rounded-lg max-w-full h-auto max-h-60">
                                            </a>
                                        </div>
                                    @endif
                                    <div class="flex justify-between items-center mt-1">
                                        <button type="button" onclick="setReply('{{ $message->id }}', '{{ $message->user->name ?? 'Unknown' }}', '{{ addslashes(Str::limit($message->message, 50)) }}')" class="text-[10px] {{ $message->user_id === auth()->id() ? 'text-blue-200 hover:text-white' : 'text-slate-400 hover:text-slate-600' }} transition-colors">
                                            {{ __('Reply') }}
                                        </button>
                                        <div class="text-[10px] {{ $message->user_id === auth()->id() ? 'text-blue-100' : 'text-slate-400' }}">
                                            {{ $message->created_at->format('H:i') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-slate-400 italic text-center">{{ __('No messages yet.') }}</p>
                    @endforelse
                </div>

                <!-- Reply Form -->
                <div class="p-4 border-t border-slate-100 dark:border-slate-700">
                    <!-- Reply Preview -->
                    <div id="reply-preview" class="hidden mb-2 p-3 bg-slate-50 dark:bg-slate-900 rounded-xl border-l-4 border-blue-600 flex justify-between items-center">
                        <div>
                            <span id="reply-preview-name" class="text-xs font-black text-blue-600"></span>
                            <p id="reply-preview-message" class="text-xs text-slate-500 dark:text-slate-400 truncate"></p>
                        </div>
                        <button type="button" onclick="cancelReply()" class="text-slate-400 hover:text-slate-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <form action="{{ route('admin.tickets.reply', $ticket->id) }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-4">
                        @csrf
                        <input type="hidden" id="reply_to_id" name="reply_to_id">
                        
                        <!-- Attachment Button -->
                        <div class="relative">
                            <label for="admin_attachment" class="cursor-pointer flex items-center justify-center w-10 h-10 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-600 dark:text-slate-300 rounded-full transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                            </label>
                            <input type="file" id="admin_attachment" name="attachment" class="hidden" onchange="document.getElementById('admin-file-name').textContent = this.files[0] ? this.files[0].name : ''">
                        </div>
                        
                        <div class="flex-1 flex flex-col">
                            <textarea name="message" rows="1" required placeholder="{{ __('Type your reply here...') }}" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border-none rounded-2xl font-medium text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-600 focus:ring-2 focus:ring-blue-600/10 transition-all resize-none" style="min-height: 44px;"></textarea>
                            <span id="admin-file-name" class="text-xs text-slate-400 ml-2 mt-1"></span>
                        </div>
                        <button type="submit" class="flex items-center justify-center w-10 h-10 bg-blue-600 hover:bg-blue-700 text-white rounded-full transition-all shadow-lg shadow-blue-600/20 flex-shrink-0">
                            <svg class="w-5 h-5 transform rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
    
    <script>
        function setReply(id, name, message) {
            document.getElementById('reply_to_id').value = id;
            document.getElementById('reply-preview-name').textContent = name;
            document.getElementById('reply-preview-message').textContent = message;
            document.getElementById('reply-preview').classList.remove('hidden');
        }
        function cancelReply() {
            document.getElementById('reply_to_id').value = '';
            document.getElementById('reply-preview').classList.add('hidden');
        }
    </script>
</x-app-layout>
