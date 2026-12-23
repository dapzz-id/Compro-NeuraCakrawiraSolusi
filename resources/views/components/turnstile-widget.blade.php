@props([
    'buttonId' => null,
    'action' => 'submit',
    'name' => 'cf-turnstile-response',
    'theme' => 'auto',
    'size' => 'normal',
    'loadingText' => __('Memverifikasi Keamanan...'),
    'siteKey' => config('services.turnstile.site_key'),
])

@php
    $widgetId = 'turnstile_' . \Illuminate\Support\Str::random(10);
    $isConfigured = !empty($siteKey);
    $isLocalOrTesting = app()->environment(['local', 'testing']);
    $failOpen = (bool) config('services.turnstile.fail_open', false);
@endphp

<div class="turnstile-container my-4" id="{{ $widgetId }}-container" data-turnstile-wrapper>
    {{-- Hidden token input --}}
    <input type="hidden" name="{{ $name }}" id="{{ $widgetId }}-input" value="{{ (!$isConfigured && ($isLocalOrTesting || $failOpen)) ? 'local-dev-bypass-token' : '' }}">
    
    {{-- Also include underscore variant for broad controller compatibility --}}
    @if($name === 'cf-turnstile-response')
        <input type="hidden" name="cf_turnstile_response" id="{{ $widgetId }}-input-alias" value="{{ (!$isConfigured && ($isLocalOrTesting || $failOpen)) ? 'local-dev-bypass-token' : '' }}">
    @endif

    @if($isConfigured)
        {{-- Cloudflare Turnstile Target Container --}}
        <div id="{{ $widgetId }}" class="flex justify-center my-2"></div>
        
        {{-- Error / Notice Feedback Container --}}
        <div id="{{ $widgetId }}-feedback" class="hidden mt-2 p-2.5 rounded-xl bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 text-amber-700 dark:text-amber-400 text-xs font-medium text-center">
            <span id="{{ $widgetId }}-feedback-text"></span>
        </div>
    @elseif($isLocalOrTesting || $failOpen)
        {{-- Local development or testing bypass indicator --}}
        <div class="p-3 bg-slate-50 dark:bg-slate-900/60 border border-slate-200 dark:border-slate-800 rounded-2xl flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="font-medium">Cloudflare Turnstile (Local Sandbox / Dev Mode)</span>
            </div>
            <span class="text-[10px] font-mono uppercase bg-slate-200 dark:bg-slate-800 px-2 py-0.5 rounded text-slate-600 dark:text-slate-300">Bypassed</span>
        </div>
    @else
        <div class="p-3 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-2xl text-xs text-red-600 dark:text-red-400 font-medium text-center">
            {{ __('Konfigurasi Cloudflare Turnstile (TURNSTILE_SITE_KEY) belum disetel.') }}
        </div>
    @endif
</div>

@if($isConfigured)
    @once
        <script>
            // Inisialisasi antrean callback global Cloudflare Turnstile
            window.__turnstileReadyCallbacks = window.__turnstileReadyCallbacks || [];
            window.onTurnstileLoaded = function() {
                if (window.turnstile && typeof window.turnstile.render === 'function') {
                    window.__turnstileReadyCallbacks.forEach(function(callback) {
                        try { callback(); } catch (e) {}
                    });
                    window.__turnstileReadyCallbacks = [];
                }
            };
        </script>
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js?onload=onTurnstileLoaded&render=explicit" id="cf-turnstile-script" async defer></script>
    @endonce

    <script>
        (function() {
            const containerId = @json($widgetId);
            const siteKey = @json($siteKey);
            const action = @json($action);
            const theme = @json($theme);
            const size = @json($size);
            const customBtnId = @json($buttonId);
            const loadingText = @json($loadingText);

            let renderedWidgetId = null;

            function getSubmitButton() {
                if (customBtnId) {
                    const btn = document.getElementById(customBtnId);
                    if (btn) return btn;
                }
                const container = document.getElementById(containerId + '-container');
                if (container) {
                    const form = container.closest('form');
                    if (form) {
                        return form.querySelector('button[type="submit"]');
                    }
                }
                return null;
            }

            function setButtonLoading(btn) {
                if (!btn) return;
                if (!btn.dataset.originalHtml) {
                    btn.dataset.originalHtml = btn.innerHTML;
                }
                btn.disabled = true;
                btn.classList.add('opacity-75', 'cursor-not-allowed');

                // Render animated spin icon with loading text
                btn.innerHTML = `
                    <span class="inline-flex items-center justify-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>${loadingText}</span>
                    </span>
                `;
            }

            function restoreButtonSuccess(btn) {
                if (!btn) return;
                btn.disabled = false;
                btn.classList.remove('opacity-75', 'cursor-not-allowed');
                if (btn.dataset.originalHtml) {
                    btn.innerHTML = btn.dataset.originalHtml;
                }
            }

            function setFeedback(message) {
                const feedbackEl = document.getElementById(containerId + '-feedback');
                const textEl = document.getElementById(containerId + '-feedback-text');
                if (feedbackEl && textEl) {
                    if (message) {
                        textEl.textContent = message;
                        feedbackEl.classList.remove('hidden');
                    } else {
                        feedbackEl.classList.add('hidden');
                    }
                }
            }

            function initTurnstile() {
                const targetElement = document.getElementById(containerId);
                if (!targetElement || !window.turnstile) return;

                const btn = getSubmitButton();
                setButtonLoading(btn);
                setFeedback(null);

                try {
                    renderedWidgetId = window.turnstile.render('#' + containerId, {
                        sitekey: siteKey,
                        action: action,
                        theme: theme,
                        size: size,
                        callback: function(token) {
                            // Update hidden input fields with Turnstile verification token
                            const input = document.getElementById(containerId + '-input');
                            if (input) input.value = token;

                            const aliasInput = document.getElementById(containerId + '-input-alias');
                            if (aliasInput) aliasInput.value = token;

                            // Hapus feedback error jika ada dan aktifkan tombol submit
                            setFeedback(null);
                            restoreButtonSuccess(btn);
                        },
                        'expired-callback': function() {
                            // Token kedaluwarsa: nonaktifkan tombol dan lakukan reset
                            setButtonLoading(btn);
                            const input = document.getElementById(containerId + '-input');
                            if (input) input.value = '';
                            const aliasInput = document.getElementById(containerId + '-input-alias');
                            if (aliasInput) aliasInput.value = '';

                            setFeedback(@json(__('Sesi verifikasi kedaluwarsa. Memuat ulang verifikasi...')));
                            if (renderedWidgetId !== null && window.turnstile) {
                                window.turnstile.reset(renderedWidgetId);
                            }
                        },
                        'error-callback': function(errorCode) {
                            // Error pada Cloudflare Turnstile
                            setButtonLoading(btn);
                            const input = document.getElementById(containerId + '-input');
                            if (input) input.value = '';
                            const aliasInput = document.getElementById(containerId + '-input-alias');
                            if (aliasInput) aliasInput.value = '';

                            setFeedback(@json(__('Gagal memverifikasi keamanan browser. Silakan muat ulang halaman.')));
                        }
                    });
                } catch (e) {
                    // Fallback jika render gagal
                    restoreButtonSuccess(btn);
                }
            }

            // Kunci tombol submit sesegera mungkin saat DOM siap
            function onReady() {
                const btn = getSubmitButton();
                setButtonLoading(btn);

                if (window.turnstile && typeof window.turnstile.render === 'function') {
                    initTurnstile();
                } else {
                    window.__turnstileReadyCallbacks = window.__turnstileReadyCallbacks || [];
                    window.__turnstileReadyCallbacks.push(initTurnstile);
                }
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', onReady);
            } else {
                onReady();
            }
        })();
    </script>
@endif
