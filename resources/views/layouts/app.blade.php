<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sikker Varsling - Beskyttelse for Varslere')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'trust-blue': '#1e40af',
                        'secure-green': '#059669',
                        'warning-orange': '#d97706'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-gradient-to-r from-slate-800 to-slate-900 shadow-2xl sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-shield-alt text-white text-lg"></i>
                        </div>
                        <span class="text-white font-bold text-xl">SikkerVarsling</span>
                    </a>
                </div>
                
                <!-- Desktop Navigation -->
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <a href="{{ route('home') }}" class="text-gray-300 hover:text-white hover:bg-slate-700 px-3 py-2 rounded-md text-sm font-medium transition-all duration-300">Hjem</a>
                        <a href="{{ route('report') }}" class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-lg">Send Varsel</a>
                        <a href="{{ route('privacy') }}" class="text-gray-300 hover:text-white hover:bg-slate-700 px-3 py-2 rounded-md text-sm font-medium transition-all duration-300">Personvern</a>
                        <a href="{{ route('contact') }}" class="text-gray-300 hover:text-white hover:bg-slate-700 px-3 py-2 rounded-md text-sm font-medium transition-all duration-300">Kontakt</a>
                        <a href="{{ route('admin.login') }}" class="text-gray-400 hover:text-gray-300 px-3 py-2 rounded-md text-xs transition-all duration-300">Admin</a>
                    </div>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button id="mobile-menu-btn" class="text-gray-400 hover:text-white focus:outline-none focus:text-white">
                        <i class="fas fa-bars text-lg"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation -->
        <div id="mobile-menu" class="md:hidden hidden bg-slate-800">
            <div class="px-2 pt-2 pb-3 space-y-1">
                <a href="{{ route('home') }}" class="text-gray-300 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Hjem</a>
                <a href="{{ route('report') }}" class="bg-gradient-to-r from-blue-600 to-blue-700 text-white block px-3 py-2 rounded-md text-base font-medium">Send Varsel</a>
                <a href="{{ route('privacy') }}" class="text-gray-300 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Personvern</a>
                <a href="{{ route('contact') }}" class="text-gray-300 hover:text-white block px-3 py-2 rounded-md text-base font-medium">Kontakt</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-slate-900 to-slate-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div class="space-y-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-shield-alt text-white text-sm"></i>
                        </div>
                        <span class="font-bold text-lg">SikkerVarsling</span>
                    </div>
                    <p class="text-gray-300 text-sm">Beskytter varslere og fremmer åpenhet i norske virksomheter. GDPR-kompatibel og sikker varsling.</p>
                </div>

                <!-- Quick Links -->
                <div class="space-y-4">
                    <h4 class="font-semibold text-lg">Hurtiglenker</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('report') }}" class="text-gray-300 hover:text-blue-400 text-sm transition-colors duration-300">Send Varsel</a></li>
                        <li><a href="{{ route('privacy') }}" class="text-gray-300 hover:text-blue-400 text-sm transition-colors duration-300">Personvern</a></li>
                        <li><a href="#" onclick="alert('Kommer snart!')" class="text-gray-300 hover:text-blue-400 text-sm transition-colors duration-300">Veiledning</a></li>
                        <li><a href="#" onclick="alert('Kommer snart!')" class="text-gray-300 hover:text-blue-400 text-sm transition-colors duration-300">FAQ</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div class="space-y-4">
                    <h4 class="font-semibold text-lg">Tjenester</h4>
                    <ul class="space-y-2">
                        <li><span class="text-gray-300 text-sm">Anonym varsling</span></li>
                        <li><span class="text-gray-300 text-sm">GDPR-kompatibel</span></li>
                        <li><span class="text-gray-300 text-sm">Sikker kommunikasjon</span></li>
                        <li><span class="text-gray-300 text-sm">24/7 tilgjengelighet</span></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="space-y-4">
                    <h4 class="font-semibold text-lg">Kontakt</h4>
                    <div class="space-y-2">
                        <p class="text-gray-300 text-sm flex items-center"><i class="fas fa-phone w-4 mr-2"></i> +47 22 00 00 00</p>
                        <p class="text-gray-300 text-sm flex items-center"><i class="fas fa-envelope w-4 mr-2"></i> varsling@bedrift.no</p>
                        <p class="text-gray-300 text-sm flex items-center"><i class="fas fa-map-marker-alt w-4 mr-2"></i> Oslo, Norge</p>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-slate-700 mt-8 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 text-sm">© {{ date('Y') }} SikkerVarsling. Alle rettigheter reservert.</p>
                <p class="text-gray-500 text-xs mt-2 md:mt-0">Made with ❤️ by LaraCopilot</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        $('#mobile-menu-btn').click(function() {
            $('#mobile-menu').toggleClass('hidden');
        });

        // Smooth scrolling for anchor links
        $('a[href^="#"]').click(function(e) {
            e.preventDefault();
            var target = $(this.getAttribute('href'));
            if(target.length) {
                $('html, body').stop().animate({
                    scrollTop: target.offset().top - 70
                }, 1000);
            }
        });

        // Add loading animation for form submissions
        $('form').submit(function() {
            $(this).find('button[type="submit"]').addClass('opacity-50').prop('disabled', true);
        });
    </script>
</body>
</html>