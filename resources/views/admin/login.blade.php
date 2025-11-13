<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Pålogging - SikkerVarsling</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-slate-800 via-slate-900 to-indigo-900 min-h-screen">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            
            <!-- Logo and Title -->
            <div class="text-center">
                <div class="mx-auto w-20 h-20 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center mb-6 shadow-2xl">
                    <i class="fas fa-shield-alt text-white text-3xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-white mb-2">Admin Panel</h2>
                <p class="text-blue-200">SikkerVarsling Administrasjon</p>
            </div>

            <!-- Login Form -->
            <div class="bg-white rounded-3xl shadow-2xl p-8">
                <form method="POST" action="/admin/login" class="space-y-6">
                    @csrf
                    
                    @if($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
                        <div class="flex">
                            <i class="fas fa-exclamation-triangle text-red-500 mt-1 mr-3"></i>
                            <p class="text-red-700">{{ $errors->first() }}</p>
                        </div>
                    </div>
                    @endif

                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-900 mb-2">E-postadresse</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            required 
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-0"
                            placeholder="admin@bedrift.no"
                            value="{{ old('email') }}"
                        >
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-900 mb-2">Passord</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required 
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-0"
                            placeholder="••••••••"
                        >
                    </div>

                    <button 
                        type="submit" 
                        class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-3 rounded-xl font-semibold hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-lg transform hover:scale-105"
                    >
                        <i class="fas fa-sign-in-alt mr-2"></i>Logg Inn
                    </button>
                </form>
            </div>

            <!-- Demo Credentials -->
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
                <h3 class="text-white font-semibold mb-4 flex items-center">
                    <i class="fas fa-key text-yellow-400 mr-2"></i>Demo Påloggingsdata
                </h3>
                <div class="space-y-3 text-sm">
                    @foreach($adminUsers as $user)
                    <div class="bg-white/10 rounded-lg p-3 border border-white/20">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-white font-medium">{{ $user['name'] }}</p>
                                <p class="text-blue-200 text-xs">{{ $user['role'] }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-gray-300 text-xs">{{ $user['email'] }}</p>
                                <p class="text-gray-400 text-xs">{{ $user['password'] }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Back to Website -->
            <div class="text-center">
                <a 
                    href="{{ route('home') }}" 
                    class="text-blue-300 hover:text-white transition-colors duration-300 text-sm"
                >
                    <i class="fas fa-arrow-left mr-2"></i>Tilbake til Nettside
                </a>
            </div>

        </div>
    </div>
</body>
</html>