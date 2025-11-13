<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serverfeil - SikkerVarsling</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-red-800 via-red-900 to-pink-900 min-h-screen flex items-center justify-center">
    <div class="text-center px-4">
        <!-- Error Illustration -->
        <div class="mb-8">
            <div class="w-32 h-32 mx-auto bg-gradient-to-r from-red-500 to-pink-600 rounded-full flex items-center justify-center mb-6 shadow-2xl">
                <i class="fas fa-server text-white text-5xl"></i>
            </div>
        </div>

        <!-- Error Message -->
        <div class="max-w-md mx-auto">
            <h1 class="text-6xl font-bold text-white mb-4">500</h1>
            <h2 class="text-2xl font-semibold text-pink-200 mb-4">Intern Serverfeil</h2>
            <p class="text-pink-100 mb-8 leading-relaxed">
                Beklager, det har oppstått en uventet feil på serveren. Vårt tekniske team har blitt varslet og jobber med å løse problemet.
            </p>
            
            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button onclick="location.reload()" class="bg-gradient-to-r from-red-600 to-red-700 text-white px-8 py-4 rounded-xl font-semibold hover:from-red-700 hover:to-red-800 transition-all duration-300 shadow-xl transform hover:scale-105">
                    <i class="fas fa-redo mr-2"></i>Prøv Igjen
                </button>
                <a href="{{ route('home') }}" class="border-2 border-white text-white px-8 py-4 rounded-xl font-semibold hover:bg-white hover:text-red-900 transition-all duration-300">
                    <i class="fas fa-home mr-2"></i>Tilbake til Hjem
                </a>
            </div>
        </div>

        <!-- Status Information -->
        <div class="mt-12 max-w-lg mx-auto">
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
                <h3 class="text-white font-semibold mb-4 flex items-center justify-center">
                    <i class="fas fa-info-circle text-yellow-400 mr-2"></i>Hva skjer nå?
                </h3>
                <div class="space-y-3 text-sm text-pink-100">
                    <div class="flex items-center">
                        <i class="fas fa-check text-green-400 mr-3 w-4"></i>
                        <span>Feilen er automatisk rapportert til vårt team</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-tools text-blue-400 mr-3 w-4"></i>
                        <span>Teknisk personell arbeider med løsningen</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-clock text-yellow-400 mr-3 w-4"></i>
                        <span>Forventet løsningstid: 15-30 minutter</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Information -->
        <div class="mt-8 max-w-lg mx-auto">
            <div class="bg-white/5 rounded-xl p-4">
                <p class="text-pink-200 text-sm mb-3">Hvis problemet vedvarer, kontakt oss:</p>
                <div class="flex flex-col sm:flex-row gap-2 justify-center text-sm">
                    <a href="mailto:support@bedrift.no" class="text-pink-200 hover:text-white transition-colors duration-300">
                        <i class="fas fa-envelope mr-2"></i>support@bedrift.no
                    </a>
                    <span class="text-pink-400 hidden sm:inline">|</span>
                    <a href="tel:+4722000000" class="text-pink-200 hover:text-white transition-colors duration-300">
                        <i class="fas fa-phone mr-2"></i>+47 22 00 00 00
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-8 text-center">
            <p class="text-pink-300 text-sm">© {{ date('Y') }} SikkerVarsling. Alle rettigheter reservert.</p>
        </div>
    </div>

    <script>
        // Auto-refresh every 30 seconds
        setTimeout(function() {
            location.reload();
        }, 30000);
    </script>
</body>
</html>