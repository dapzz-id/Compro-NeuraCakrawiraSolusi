<x-app-layout>
    <x-slot name="header">
        Tiket #{{ $ticket->ticket_id }}
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-8">
        <div class="premium-card bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none p-8 rounded-[2rem] flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest {{ $ticket->priority == 'high' ? 'bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400' : 'bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400' }} mb-2">
                    Priority: {{ $ticket->priority }}
                </span>
                <h2 class="text-2xl font-black text-slate-900 dark:text-white tracking-tight">{{ $ticket->subject }}</h2>
                <p class="text-slate-400 dark:text-slate-500 text-xs font-bold mt-1 uppercase tracking-widest">Dibuat pada {{ $ticket->created_at->format('d M Y, H:i') }}</p>
            </div>
            <div class="flex items-center gap-4">
                <span class="px-4 py-2 bg-slate-100 dark:bg-slate-700/50 text-slate-600 dark:text-slate-300 text-[10px] font-black rounded-xl uppercase tracking-widest">
                    Status: {{ $ticket->status }}
                </span>
            </div>
        </div>

        <div class="p-6 md:p-8 space-y-6 max-h-[500px] overflow-y-auto bg-slate-50 dark:bg-slate-900/50 rounded-2xl mb-6">
            @foreach($ticket->messages as $msg)
                <div class="flex {{ $msg->user_id == auth()->id() ? 'justify-end' : 'justify-start' }} mb-4">
                    <div class="flex flex-col {{ $msg->user_id == auth()->id() ? 'items-end' : 'items-start' }} max-w-[75%]">
                        @if($msg->user_id != auth()->id())
                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 dark:text-slate-500 mb-1 ml-2">
                                {{ $msg->user->name }} (Support)
                            </span>
                        @endif
                        <div class="p-4 {{ $msg->user_id == auth()->id() ? 'bg-blue-600 text-white rounded-2xl rounded-br-none' : 'bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 text-slate-900 dark:text-white rounded-2xl rounded-bl-none' }} shadow-sm">
                            @if($msg->replyTo)
                                <div class="mb-2 p-2 bg-black/5 dark:bg-white/5 rounded-lg text-xs border-l-2 border-blue-500">
                                    <span class="font-black {{ $msg->user_id == auth()->id() ? 'text-blue-200' : 'text-blue-600' }}">{{ $msg->replyTo->user->name ?? 'Unknown' }}</span>
                                    <p class="truncate text-slate-500 dark:text-slate-400">{{ $msg->replyTo->message }}</p>
                                </div>
                            @endif
                            <p class="text-sm leading-relaxed font-medium">{{ $msg->message }}</p>
                            
                            @if($msg->attachment_path)
                                <div class="mt-2">
                                    <a href="{{ asset('storage/' . $msg->attachment_path) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $msg->attachment_path) }}" alt="Attachment" class="rounded-lg max-w-full h-auto max-h-60">
                                    </a>
                                </div>
                            @endif
                            
                            <div class="flex justify-between items-center mt-1">
                                <button type="button" onclick="setReply('{{ $msg->id }}', '{{ $msg->user->name }}', '{{ addslashes(Str::limit($msg->message, 50)) }}')" class="text-[10px] {{ $msg->user_id == auth()->id() ? 'text-blue-200 hover:text-white' : 'text-slate-400 hover:text-slate-600' }} transition-colors">
                                    {{ __('Reply') }}
                                </button>
                                <div class="text-[10px] {{ $msg->user_id == auth()->id() ? 'text-blue-100' : 'text-slate-400' }}">
                                    {{ $msg->created_at->format('H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($ticket->status !== 'closed')
            <div class="premium-card bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-xl shadow-slate-200/50 dark:shadow-none p-4 rounded-[2rem]">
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

                <form action="{{ route('client.tickets.reply', $ticket->id) }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-4">
                    @csrf
                    <input type="hidden" id="reply_to_id" name="reply_to_id">
                    
                    <!-- Attachment Button -->
                    <div class="relative">
                        <label for="attachment" class="cursor-pointer flex items-center justify-center w-10 h-10 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-600 dark:text-slate-300 rounded-full transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                        </label>
                        <input type="file" id="attachment" name="attachment" class="hidden" onchange="document.getElementById('file-name').textContent = this.files[0] ? this.files[0].name : ''">
                    </div>
                    
                    <!-- Text Input -->
                    <div class="flex-1 flex flex-col">
                        <textarea name="message" rows="1" required placeholder="Tulis pesan..." class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900 border-none rounded-2xl font-medium text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-600 focus:ring-2 focus:ring-blue-600/10 transition-all resize-none" style="min-height: 44px;"></textarea>
                        <span id="file-name" class="text-xs text-slate-400 ml-2 mt-1"></span>
                    </div>
                    
                    <!-- Send Button -->
                    <button type="submit" class="flex items-center justify-center w-10 h-10 bg-blue-600 hover:bg-blue-700 text-white rounded-full transition-all shadow-lg shadow-blue-600/20 flex-shrink-0">
                        <svg class="w-5 h-5 transform rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    </button>
                </form>
            </div>
        @endif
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
