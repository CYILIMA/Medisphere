<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f8f8f3">
    <meta name="description" content="@yield('meta_description', 'Explore thoughtful health information and care services with MediSphere.')">
    <title>@yield('title', 'MediSphere — care, made more human')</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <div class="announcement">
        <span class="announcement-dot" aria-hidden="true"></span>
        A more thoughtful way to find your next step in care
    </div>
    <header class="site-header">
        <div class="container header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="MediSphere home">
                @if ($siteLogoPath)
                    <img class="brand-logo" src="{{ asset('storage/'.$siteLogoPath) }}" alt="">
                @else
                    <span class="brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 42 42" fill="none">
                            <path d="M21 5v32M5 21h32" stroke="currentColor" stroke-width="7" stroke-linecap="round"/>
                            <circle cx="21" cy="21" r="17" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </span>
                @endif
                <span class="brand-name">medi<span>sphere</span></span>
            </a>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" data-menu-toggle>
                <span></span><span></span>
                <span class="sr-only">Toggle navigation</span>
            </button>
            <nav class="primary-navigation" id="primary-navigation" aria-label="Main navigation">
                <details class="nav-dropdown">
                    <summary>Medicine <span class="chevron" aria-hidden="true"></span></summary>
                    <div class="dropdown-menu medicine-menu">
                        <span class="dropdown-heading">Explore specialties</span>
                        <a href="{{ route('medicines.index') }}">Medicine library</a>
                        <div class="dropdown-grid">
                            @foreach (config('health.specialties') as $slug => $specialty)
                                <a href="{{ route('medicine.show', ['specialty' => $slug]) }}">{{ $specialty['title'] }}</a>
                            @endforeach
                        </div>
                    </div>
                </details>
                <a href="{{ route('service.show', ['service' => 'psychologists']) }}">Psychologists</a>
                <a href="{{ route('service.show', ['service' => 'pharmacy']) }}">Pharmacy</a>
                <a href="{{ route('service.show', ['service' => 'food-fruits']) }}">Food & fruits</a>
                <details class="nav-dropdown">
                    <summary>More <span class="chevron" aria-hidden="true"></span></summary>
                    <div class="dropdown-menu more-menu">
                        <a href="{{ route('about') }}">About us</a>
                        <a href="{{ route('about.show', ['topic' => 'mission']) }}">Our mission</a>
                        <a href="{{ route('about.show', ['topic' => 'vision']) }}">Our vision</a>
                    </div>
                </details>
            </nav>
            <a class="button button-small header-cta" href="{{ route('home') }}#services">
                Find care <span aria-hidden="true">→</span>
            </a>
        </div>
    </header>

    <main id="main-content">
        @yield('content')
    </main>

    <section class="ora-chat" aria-label="Chat with ORA">
        <div class="ora-panel" id="ora-panel" hidden>
            <div class="ora-panel-header">
                <div class="ora-profile">
                    @if ($oraAvatarPath)
                        <img class="ora-avatar" src="{{ asset('storage/'.$oraAvatarPath) }}" alt="">
                    @endif
                    <div><span class="ora-name">ORA</span><span class="ora-status">Here to help you find your next step</span></div>
                </div>
                <button class="ora-close" type="button" aria-label="Close ORA chat" data-ora-close>&times;</button>
            </div>
            <div class="ora-messages" aria-live="polite" data-ora-messages>
                <p class="ora-message ora-message-assistant">Hi, I’m ORA. Ask a quick question about MediSphere care, medicine information, wellbeing, or support.</p>
            </div>
            <form class="ora-form" data-ora-form>
                <label class="sr-only" for="ora-message">Your question</label>
                <input id="ora-message" name="message" type="text" maxlength="500" placeholder="Write your question..." autocomplete="off" required data-ora-input>
                <button type="submit">Send <span class="sr-only">your question to ORA</span></button>
            </form>
            <p class="ora-disclaimer">ORA shares general information, not medical advice. In an emergency, contact local emergency services.</p>
        </div>
        <button class="ora-trigger" type="button" aria-expanded="false" aria-controls="ora-panel" data-ora-trigger>
            @if ($oraAvatarPath)
                <img class="ora-trigger-avatar" src="{{ asset('storage/'.$oraAvatarPath) }}" alt="">
            @else
                <span class="ora-trigger-mark" aria-hidden="true">✦</span>
            @endif
            Chat with ORA
        </button>
    </section>

    <footer class="site-footer">
        <div class="container footer-main">
            <div class="footer-brand">
                <a class="brand brand-light" href="{{ route('home') }}">
                    @if ($siteLogoPath)
                        <img class="brand-logo" src="{{ asset('storage/'.$siteLogoPath) }}" alt="">
                    @else
                        <span class="brand-mark" aria-hidden="true">
                            <svg viewBox="0 0 42 42" fill="none">
                                <path d="M21 5v32M5 21h32" stroke="currentColor" stroke-width="7" stroke-linecap="round"/>
                                <circle cx="21" cy="21" r="17" stroke="currentColor" stroke-width="2"/>
                            </svg>
                        </span>
                    @endif
                    <span class="brand-name">medi<span>sphere</span></span>
                </a>
                <p>Care, made more human. Find thoughtful health information and a clearer path to support.</p>
                @if ($socialLinks->isNotEmpty())
                    <ul class="footer-social" aria-label="MediSphere on social media">
                        @if ($link = $socialLinks->get('facebook'))
                            <li><a href="{{ $link }}" target="_blank" rel="noopener noreferrer" aria-label="MediSphere on Facebook"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M22 12c0-5.5-4.5-10-10-10S2 6.5 2 12c0 5 3.7 9.1 8.4 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.4h-1.2c-1.2 0-1.6.8-1.6 1.6V12h2.7l-.4 2.9h-2.3v7C18.3 21.1 22 17 22 12Z"/></svg></a></li>
                        @endif
                        @if ($link = $socialLinks->get('instagram'))
                            <li><a href="{{ $link }}" target="_blank" rel="noopener noreferrer" aria-label="MediSphere on Instagram"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.4" cy="6.6" r="1.2" fill="currentColor"/></svg></a></li>
                        @endif
                        @if ($link = $socialLinks->get('x'))
                            <li><a href="{{ $link }}" target="_blank" rel="noopener noreferrer" aria-label="MediSphere on X"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M17.7 3h3.3l-7.2 8.2L22.3 21h-6.6l-5.2-6.1L4.6 21H1.3l7.7-8.8L1.5 3h6.8l4.7 5.5L17.7 3Zm-1.2 16h1.8L7.5 4.9H5.6L16.5 19Z"/></svg></a></li>
                        @endif
                        @if ($link = $socialLinks->get('youtube'))
                            <li><a href="{{ $link }}" target="_blank" rel="noopener noreferrer" aria-label="MediSphere on YouTube"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M22.5 7.4a2.8 2.8 0 0 0-2-2C18.7 5 12 5 12 5s-6.7 0-8.5.4a2.8 2.8 0 0 0-2 2C1 9.2 1 12 1 12s0 2.8.5 4.6a2.8 2.8 0 0 0 2 2C5.3 19 12 19 12 19s6.7 0 8.5-.4a2.8 2.8 0 0 0 2-2c.5-1.8.5-4.6.5-4.6s0-2.8-.5-4.6ZM9.8 15.1V8.9l5.7 3.1-5.7 3.1Z"/></svg></a></li>
                        @endif
                        @if ($link = $socialLinks->get('whatsapp'))
                            <li><a href="{{ $link }}" target="_blank" rel="noopener noreferrer" aria-label="MediSphere on WhatsApp"><svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M12 2a10 10 0 0 0-8.5 15.2L2 22l4.9-1.4A10 10 0 1 0 12 2Zm0 18a8 8 0 0 1-4.1-1.1l-.3-.2-2.9.8.8-2.8-.2-.3A8 8 0 1 1 12 20Zm4.4-5.9c-.2-.1-1.4-.7-1.6-.8-.2-.1-.4-.1-.5.1-.2.2-.6.8-.8.9-.1.2-.3.2-.5.1-.2-.1-1-.4-1.9-1.2-.7-.6-1.2-1.4-1.3-1.6-.1-.2 0-.4.1-.5l.4-.5c.1-.2.2-.3.3-.5.1-.2 0-.3 0-.5s-.6-1.4-.8-1.9c-.2-.5-.4-.4-.5-.4h-.5c-.2 0-.5.1-.7.3-.2.2-.9.9-.9 2.2s.9 2.5 1 2.7c.1.2 1.8 2.7 4.3 3.8.6.3 1.1.4 1.5.5.6.2 1.2.2 1.6.1.5-.1 1.4-.6 1.6-1.1.2-.6.2-1 .2-1.1-.1-.1-.2-.2-.4-.3Z"/></svg></a></li>
                        @endif
                    </ul>
                @endif
            </div>
            <div class="footer-links">
                <div>
                    <h2>Explore care</h2>
                    <a href="{{ route('medicine.show', ['specialty' => 'internal']) }}">Internal medicine</a>
                    <a href="{{ route('service.show', ['service' => 'psychologists']) }}">Psychologists</a>
                    <a href="{{ route('service.show', ['service' => 'pharmacy']) }}">Pharmacy</a>
                    <a href="{{ route('service.show', ['service' => 'food-fruits']) }}">Food & fruits</a>
                </div>
                <div>
                    <h2>Get to know us</h2>
                    <a href="{{ route('about') }}">About MediSphere</a>
                    <a href="{{ route('about.show', ['topic' => 'mission']) }}">Our mission</a>
                    <a href="{{ route('about.show', ['topic' => 'vision']) }}">Our vision</a>
                </div>
            </div>
        </div>
        <div class="container footer-bottom">
            <span>© {{ date('Y') }} MediSphere. Made with care.</span>
            <span>Health information is for learning and does not replace professional medical advice.</span>
        </div>
    </footer>
</body>
</html>
