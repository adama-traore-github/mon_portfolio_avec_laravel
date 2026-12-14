@php
    $ownerData = $owner ?? config('portfolio.owner', []);
    $ownerEmail = $ownerData['email'] ?? 'traoreadama.dev@gmail.com';
@endphp

<section id="contact" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 min-h-screen flex flex-col justify-center scroll-mt-20">
    <div class="text-center mb-16">
        <h2 class="text-4xl md:text-5xl font-bold text-white mb-4">
            {!! __('Lets Talk') !!}
        </h2>
        <p class="text-slate-400 max-w-2xl mx-auto text-base">{{ __('Contact Subtitle') }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Coordonnées directes -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-slate-800/80 backdrop-blur-md rounded-3xl p-8 border border-slate-700/80 shadow-xl space-y-6">
                <h3 class="text-2xl font-bold text-white">{{ __("Let's discuss your project") }}</h3>
                <p class="text-slate-300 text-sm leading-relaxed">
                    {{ __('Contact Lead') }}
                </p>

                <div class="space-y-4 pt-2">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-cyan-500/10 text-cyan-400 flex items-center justify-center text-xl border border-cyan-500/20">
                            <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block font-medium">{{ __('Direct Email') }}</span>
                            <a href="mailto:{{ $ownerEmail }}" class="text-sm font-bold text-white hover:text-cyan-400 transition-colors">
                                {{ $ownerEmail }}
                            </a>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-green-500/10 text-green-400 flex items-center justify-center text-xl border border-green-500/20">
                            <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block font-medium">{{ __('Current Status') }}</span>
                            <span class="text-sm font-bold text-white">{{ __($ownerData['availability_key'] ?? 'owner_availability') }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-purple-500/10 text-purple-400 flex items-center justify-center text-xl border border-purple-500/20">
                            <i class="fa-solid fa-globe" aria-hidden="true"></i>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block font-medium">{{ __('Location') }}</span>
                            <span class="text-sm font-bold text-white">{{ __($ownerData['location_key'] ?? 'owner_location') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Liens sociaux -->
                <div class="pt-4 border-t border-slate-700/60 flex items-center gap-3">
                    <a href="{{ $ownerData['github'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="GitHub" class="w-10 h-10 rounded-xl bg-slate-900 flex items-center justify-center text-slate-300 hover:text-white border border-slate-700 hover:border-cyan-500 transition-all">
                        <i class="fa-brands fa-github text-base" aria-hidden="true"></i>
                    </a>
                    <a href="{{ $ownerData['linkedin'] ?? '#' }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="w-10 h-10 rounded-xl bg-slate-900 flex items-center justify-center text-slate-300 hover:text-white border border-slate-700 hover:border-cyan-500 transition-all">
                        <i class="fa-brands fa-linkedin-in text-base" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Formulaire de contact (FormSubmit) -->
        <div class="lg:col-span-7 bg-slate-800/80 backdrop-blur-md rounded-3xl p-8 md:p-10 border border-slate-700/80 shadow-xl">
            <div id="form-message" role="status" aria-live="polite" class="mb-4 text-center text-sm font-medium rounded-xl px-4 py-3 hidden"></div>

            <form
                id="contact-form"
                action="https://formsubmit.co/ajax/{{ $ownerEmail }}"
                method="POST"
                class="space-y-5"
                data-sending-label="{{ __('Sending...') }}"
                data-send-label="{{ __('Send Message') }}"
                data-success-label="{{ __('Message sent!') }}"
                data-error-label="{{ __('Error occurred') }}"
            >
                <input type="hidden" name="_subject" value="Nouveau message depuis votre portfolio">
                <input type="hidden" name="_template" value="table">
                <input type="hidden" name="_next" value="{{ url('/#contact') }}" id="form-submit-success">
                <input type="hidden" name="_captcha" value="false">
                <input type="hidden" name="_autoresponse" value="Merci pour votre message. Je vous répondrai dès que possible !">
                <input type="text" name="_honey" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="name" class="block text-slate-300 mb-2 text-sm font-medium">{{ __('Name') }}</label>
                        <input type="text" id="name" name="name" required minlength="2" maxlength="120" class="w-full bg-slate-900/90 border border-slate-700/80 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-colors text-sm" placeholder="{{ __('Name Placeholder') }}">
                    </div>
                    <div>
                        <label for="email" class="block text-slate-300 mb-2 text-sm font-medium">{{ __('Email') }}</label>
                        <input type="email" id="email" name="email" required maxlength="180" class="w-full bg-slate-900/90 border border-slate-700/80 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-colors text-sm" placeholder="{{ __('Email Placeholder') }}">
                    </div>
                </div>

                <div>
                    <label for="subject" class="block text-slate-300 mb-2 text-sm font-medium">{{ __('Subject') }}</label>
                    <select id="subject" name="subject" required class="w-full bg-slate-900/90 border border-slate-700/80 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-colors text-sm">
                        <option value="Proposition de projet">{{ __('Project Proposal') }}</option>
                        <option value="Opportunité d'emploi">{{ __('Job Opportunity') }}</option>
                        <option value="Partenariat">{{ __('Partnership') }}</option>
                        <option value="Autre">{{ __('Other') }}</option>
                    </select>
                </div>

                <div>
                    <label for="message" class="block text-slate-300 mb-2 text-sm font-medium">{{ __('Message') }}</label>
                    <textarea id="message" name="message" rows="4" required minlength="10" maxlength="4000" class="w-full bg-slate-900/90 border border-slate-700/80 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-colors text-sm" placeholder="{{ __('Message Placeholder') }}"></textarea>
                </div>

                <button type="submit" class="w-full bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-bold py-3.5 rounded-xl hover:shadow-lg hover:shadow-cyan-500/20 transform hover:-translate-y-0.5 transition-all text-sm inline-flex items-center justify-center gap-2 shadow-md disabled:opacity-60 disabled:cursor-not-allowed">
                    <i class="fa-solid fa-paper-plane" aria-hidden="true"></i>
                    <span>{{ __('Send Message') }}</span>
                </button>
            </form>
        </div>
    </div>
</section>
