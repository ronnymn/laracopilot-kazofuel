<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Side ikke funnet - SikkerVarsling</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-slate-800 via-slate-900 to-indigo-900 min-h-screen flex items-center justify-center">
    <div class="text-center px-4">
        <!-- Error Illustration -->
        <div class="mb-8">
            <div class="w-32 h-32 mx-auto bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full flex items-center justify-center mb-6 shadow-2xl">
                <i class="fas fa-exclamation-triangle text-white text-5xl"></i>
            </div>
        </div>

        <!-- Error Message -->
        <div class="max-w-md mx-auto">
            <h1 class="text-6xl font-bold text-white mb-4">404</h1>
            <h2 class="text-2xl font-semibold text-blue-200 mb-4">Side ikke funnet</h2>
            <p class="text-blue-100 mb-8 leading-relaxed">
                Beklager, siden du leter etter finnes ikke. Den kan ha blitt flyttet, slettet eller du har skrevet inn feil adresse.
            </p>
            
            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('home') }}" class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-8 py-4 rounded-xl font-semibold hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-xl transform hover:scale-105">
                    <i class="fas fa-home mr-2"></i>Tilbake til Hjem
                </a>
                <a href="{{ route('report') }}" class="border-2 border-white text-white px-8 py-4 rounded-xl font-semibold hover:bg-white hover:text-slate-900 transition-all duration-300">
                    <i class="fas fa-shield-alt mr-2"></i>Send Varsel
                </a>
            </div>
        </div>

        <!-- Additional Help -->
        <div class="mt-12 max-w-lg mx-auto">
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
                <h3 class="text-white font-semibold mb-4 flex items-center justify-center">
                    <i class="fas fa-question-circle text-blue-400 mr-2"></i>Trenger du hjelp?
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <a href="{{ route('contact') }}" class="text-blue-200 hover:text-white transition-colors duration-300 flex items-center justify-center p-3 bg-white/5 rounded-lg">
                        <i class="fas fa-envelope mr-2"></i>Kontakt oss
                    </a>
                    <a href="{{ route('privacy') }}" class="text-blue-200 hover:text-white transition-colors duration-300 flex items-center justify-center p-3 bg-white/5 rounded-lg">
                        <i class="fas fa-info-circle mr-2"></i>Personvern
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-8 text-center">
            <p class="text-blue-300 text-sm">© {{ date('Y') }} SikkerVarsling. Alle rettigheter reservert.</p>
        </div>
    </div>
</body>
</html>