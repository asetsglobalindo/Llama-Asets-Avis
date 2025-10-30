<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="keywords" content="Asets, properti, investasi, pengelolaan properti, solusi properti, Indonesia" />
    <meta name='dmca-site-verification' content='VElpOFl2M096NW1EWEp0Z1JoT3AwUT090' />

    <title>Asets - @yield('title')</title>

    <!-- Ganti link Google Fonts yang ada -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- Scripts -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.6/dist/cdn.min.js"></script>

    @stack('styles')
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-057LB4FWDX"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'G-057LB4FWDX');
    </script>
</head>

<body class="poppins-regular" @if(auth()->check()) data-user-id="{{ auth()->id() }}" @endif>
    <main>
        <div>
            @if (!isset($hideNavbar) || !$hideNavbar)
                <header>
                    <x-navbar />
                </header>
            @endif
            @yield('content')
            <x-footer />
        </div>
        <x-cookie-consent />
    </main>

    @if (session('successLogin'))
        <script>
            Swal.fire({
                html: `
                    <div class="welcome-popup">
                        <div class="welcome-header">
                            <button type="button" class="welcome-close-inline" aria-label="Close">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                            <div class="welcome-header-pattern"></div>
                            <!-- logo & divider removed per request -->
                            <h1 class="welcome-title">Welcome to Asets</h1>
                            <div class="welcome-title-divider"></div>
                        </div>
                        <div class="welcome-content">
                            <p class="welcome-text">Start exploring the best features we have crafted to support your digital needs.</p>
                            <div class="welcome-features">
                                <div class="welcome-feature-item">
                                    <svg class="welcome-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    <span>Smart Search</span>
                                </div>
                                <div class="welcome-feature-item">
                                    <svg class="welcome-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                    </svg>
                                    <span>AI Assistant</span>
                                </div>
                                <div class="welcome-feature-item">
                                    <svg class="welcome-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                    </svg>
                                    <span>Property Finder</span>
                                </div>
                            </div>
                        </div>
                    </div>
                `,
                showCloseButton: false,
                showConfirmButton: false,
                timer: 6000,
                width: '560px',
                padding: '0',
                background: '#ffffff',
                backdrop: false,
                allowOutsideClick: true,
                customClass: {
                    popup: 'welcome-popup-container',
                    closeButton: 'welcome-close-button'
                },
                didOpen: () => {
                    // Add animation on open
                    const popup = document.querySelector('.swal2-popup');
                    if (popup) {
                        popup.style.opacity = '0';
                        popup.style.transform = 'scale(0.8) translateY(-20px)';
                        setTimeout(() => {
                            popup.style.transition = 'all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1)';
                            popup.style.opacity = '1';
                            popup.style.transform = 'scale(1) translateY(0)';
                        }, 10);
                    }
                    const inlineClose = document.querySelector('.welcome-close-inline');
                    if (inlineClose) inlineClose.addEventListener('click', () => Swal.close());
                }
            });
        </script>
        <style>
            .welcome-popup-container {
                border-radius: 24px !important;
                overflow: hidden !important;
                box-shadow: none !important;
                background: #ffffff !important;
                max-width: 560px !important;
                border: 2px solid #3D2369 !important; /* brand border */
            }
            
            .welcome-popup {
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            }
            
            .welcome-header {
                position: relative;
                background: transparent;
                padding: 1.25rem 1.5rem 0.5rem 1.5rem;
                text-align: center;
                overflow: hidden;
            }

            .welcome-divider {
                width: 100%;
                height: 2px;
                background: #3D2369;
                opacity: 1;
                margin: 0.25rem 0 0.5rem 0;
            }

            .welcome-close-inline {
                position: absolute;
                top: 10px;
                right: 10px;
                width: 34px;
                height: 34px;
                border-radius: 8px;
                background: transparent;
                border: none;
                color: #6b7280;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                transition: background-color 0.2s ease, color 0.2s ease;
                z-index: 2;
            }

            .welcome-close-inline:hover {
                background-color: rgba(0,0,0,0.05);
                color: #111827;
            }

            .welcome-close-inline:focus {
                outline: none;
                box-shadow: none;
            }

            .welcome-close-inline svg {
                width: 18px;
                height: 18px;
            }
            
            .welcome-header-pattern {
                display: none;
            }
            
            .welcome-header-pattern::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(to bottom right, rgba(255, 255, 255, 0.2), transparent);
            }
            
            .welcome-header-pattern::after {
                content: '';
                position: absolute;
                bottom: 0;
                right: 0;
                width: 128px;
                height: 128px;
                background: rgba(255, 255, 255, 0.1);
                border-radius: 50%;
                transform: translate(50px, 50px);
            }
            
            .welcome-logo-container {
                position: relative;
                z-index: 1;
                margin-bottom: 0.5rem;
                display: flex;
                justify-content: center;
                align-items: center;
            }
            
            .welcome-logo {
                width: 180px;
                height: auto;
                filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
                animation: none;
            }
            
            @keyframes welcomeLogoFloat {
                0%, 100% {
                    transform: translateY(0px);
                }
                50% {
                    transform: translateY(-5px);
                }
            }
            
            .welcome-title {
                position: relative;
                z-index: 1;
                font-size: 2rem;
                font-weight: 700;
                margin: 0;
                letter-spacing: -0.025em;
                color: #3D2369;
                text-shadow: none;
            }

            .welcome-title-divider {
                width: 120px;
                height: 2px;
                background: #3D2369;
                margin: 0.4rem auto 0.5rem auto;
                border-radius: 2px;
            }
            
            .welcome-content {
                padding: 1rem 1.25rem 1rem 1.25rem;
                background: transparent;
            }
            
            .welcome-text {
                font-size: 0.95rem;
                line-height: 1.5;
                color: #4b5563;
                margin: 0 0 0.75rem 0;
                text-align: center;
                font-weight: 400;
            }
            
            .welcome-features {
                display: flex;
                gap: 0.75rem;
                justify-content: space-between;
                flex-wrap: nowrap;
            }
            
            .welcome-feature-item {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 0.35rem;
                padding: 0.5rem 0.75rem;
                background: transparent;
                border-radius: 12px;
                box-shadow: none;
                transition: all 0.3s ease;
                flex: 1;
                min-width: 90px;
            }
            
            .welcome-feature-item:hover {
                transform: translateY(-4px);
                box-shadow: none;
            }
            
            .welcome-icon {
                width: 20px;
                height: 20px;
                color: #3D2369;
            }
            
            .welcome-feature-item span {
                font-size: 0.8rem;
                font-weight: 600;
                color: #1f2937;
                text-align: center;
            }
            
            .welcome-close-button {
                color: #6b7280 !important;
                font-size: 1.5rem !important;
                width: 32px !important;
                height: 32px !important;
                border-radius: 8px !important;
                transition: all 0.2s ease !important;
                top: 12px !important;
                right: 12px !important;
                outline: none !important;
                box-shadow: none !important;
                border: none !important;
            }
            
            .welcome-close-button:hover {
                background-color: rgba(0, 0, 0, 0.05) !important;
                color: #1f2937 !important;
            }

            .welcome-close-button:focus,
            .swal2-close:focus {
                outline: none !important;
                box-shadow: none !important;
                border: none !important;
            }
            
            @media (max-width: 640px) {
                .welcome-popup-container {
                    width: 90% !important;
                    margin: 1rem auto !important;
                }
                
                .welcome-header {
                    padding: 1rem 1rem 0.25rem 1rem;
                }
                
                .welcome-logo {
                    width: 150px;
                }
                
                .welcome-title {
                    font-size: 1.75rem;
                }
                
                .welcome-content {
                    padding: 0.75rem 1rem 0.75rem 1rem;
                }
                
                .welcome-features {
                    flex-direction: row;
                    gap: 0.5rem;
                    flex-wrap: wrap;
                }
                
                .welcome-feature-item {
                    width: calc(50% - 0.25rem);
                    flex-direction: row;
                    justify-content: flex-start;
                    text-align: left;
                }
            }
        </style>
    @endif

    @if (session('successLogout'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Logout success',
                showConfirmButton: false,
                showCloseButton: true,
                timer: 3000,
            });
        </script>
    @endif

    @stack('scripts')
    <script src="https://images.dmca.com/Badges/DMCABadgeHelper.min.js"></script>
</body>

</html>
