    <footer class="bg-white dark:bg-slate-950 pt-24 pb-12 border-t border-slate-100 dark:border-slate-900 text-slate-500 dark:text-slate-400">
        <div class="max-w-7xl mx-auto px-6 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-16 lg:gap-20 mb-20">
                <!-- Brand -->
                <div class="lg:col-span-1">
                    <div class="flex items-center gap-4 mb-8">
                        <img src="{{ asset('src/ncs_logo.webp') }}" alt="" class="h-12 w-auto dark:brightness-110">
                        <div>
                            <span class="text-xl md:text-2xl font-black tracking-tighter text-slate-900 dark:text-white uppercase leading-none block">Neura</span>
                            <span class="text-xs font-bold tracking-[0.2em] text-blue-600 dark:text-blue-400 uppercase leading-none mt-1 block">Cakrawira Solusi</span>
                        </div>
                    </div>
                    <p class="text-sm md:text-base font-normal leading-relaxed mb-8 text-slate-600 dark:text-slate-400">
                        {{ __('Building high-quality software infrastructure to accelerate digital transformation for all users in the world.') }}
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 bg-slate-50 dark:bg-slate-900 rounded-xl flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg></a>
                        <a href="#" class="w-10 h-10 bg-slate-50 dark:bg-slate-900 rounded-xl flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"/></svg></a>
                    </div>
                </div>

                <!-- Links 1 -->
                <div>
                    <h3 class="text-slate-900 dark:text-white font-bold uppercase tracking-wider text-xs md:text-sm mb-8">{{ __('Services') }}</h3>
                    <ul class="space-y-4 text-sm md:text-base font-medium">
                        <li><a href="{{ route('home') }}#{{ __('nav_slug_services') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">{{ __('Software as a Service (SaaS)') }}</a></li>
                        <li><a href="{{ route('home') }}#{{ __('nav_slug_services') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">{{ __('Custom System Development') }}</a></li>
                        <li><a href="{{ route('home') }}#{{ __('nav_slug_services') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">{{ __('Cloud Computing & Hosting Migration') }}</a></li>
                    </ul>
                </div>

                <!-- Links 2 -->
                <div>
                    <h3 class="text-slate-900 dark:text-white font-bold uppercase tracking-wider text-xs md:text-sm mb-8">{{ __('Company') }}</h3>
                    <ul class="space-y-4 text-sm md:text-base font-medium">
                        <li><a href="{{ route('home') }}#{{ __('nav_slug_about') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">{{ __('About Us') }}</a></li>
                        <li><a href="{{ route('careers.index') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">{{ __('Careers') }}</a></li>
                        <li><a href="{{ route('privacy') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">{{ __('Privacy Policy') }}</a></li>
                    </ul>
                </div>

                <!-- Info -->
                <div>
                    <h3 class="text-slate-900 dark:text-white font-bold uppercase tracking-wider text-xs md:text-sm mb-8">{{ __('Headquarters') }}</h3>
                    <ul class="space-y-4 text-sm md:text-base font-medium">
                        <li class="flex items-start gap-4">
                            <svg class="w-6 h-6 text-blue-600 dark:text-blue-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span class="leading-relaxed">Taman Puri Cendana<br>Grand Mawar Blok A4 No 10,<br>Bekasi - Tambun Selatan, 17510</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-slate-100 dark:border-slate-900 pt-10 flex flex-col md:flex-row justify-between items-center gap-6 text-xs md:text-sm font-medium">
                <div class="space-y-2 text-center md:text-left">
                    <p>&copy; {{ date('Y') }} Neura Cakrawira Solusi. All rights reserved.</p>
                    <p class="text-blue-600 dark:text-blue-400 opacity-80">{{ __('Note: All transactions are processed in Indonesian Rupiah (IDR).') }}</p>
                </div>
                <div class="flex gap-8">
                    <a href="{{ route('terms') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">{{ __('Terms & Conditions') }}</a>
                    <a href="{{ route('privacy') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">{{ __('Privacy Policy') }}</a>
                </div>
            </div>
        </div>
    </footer>
