@extends('layouts.admin')

@section('title', 'Innstillinger - Admin Panel')
@section('page-title', 'Systeminnstillinger')
@section('page-description', 'Konfigurer varslingssystemet')

@section('content')
<div class="space-y-8">
    
    <!-- General Settings -->
    <div class="bg-white rounded-2xl shadow-xl p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
            <i class="fas fa-cog text-blue-600 mr-3"></i>Generelle Innstillinger
        </h3>
        
        <form class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Systemtittel</label>
                    <input type="text" value="SikkerVarsling" class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-0">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Organisasjon</label>
                    <input type="text" value="Bedrift AS" class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-0">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kontakt E-post</label>
                    <input type="email" value="varsling@bedrift.no" class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-0">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Maksimal filstørrelse (MB)</label>
                    <input type="number" value="10" class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-0">
                </div>
            </div>
            
            <button type="submit" class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-2 rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300" onclick="alert('Lagring kommer snart!')">
                <i class="fas fa-save mr-2"></i>Lagre Innstillinger
            </button>
        </form>
    </div>

    <!-- Security Settings -->
    <div class="bg-white rounded-2xl shadow-xl p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
            <i class="fas fa-shield-alt text-green-600 mr-3"></i>Sikkerhetsinnstillinger
        </h3>
        
        <div class="space-y-6">
            <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg">
                <div>
                    <h4 class="font-medium text-gray-900">Kryptering Aktivert</h4>
                    <p class="text-sm text-gray-600">All data krypteres med AES-256</p>
                </div>
                <div class="text-green-600">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
            </div>
            
            <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg">
                <div>
                    <h4 class="font-medium text-gray-900">IP-logging Deaktivert</h4>
                    <p class="text-sm text-gray-600">Ingen IP-adresser lagres</p>
                </div>
                <div class="text-green-600">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
            </div>
            
            <div class="flex items-center justify-between p-4 bg-blue-50 rounded-lg">
                <div>
                    <h4 class="font-medium text-gray-900">Tofaktorautentisering</h4>
                    <p class="text-sm text-gray-600">Ekstra sikkerhet for admin-kontoer</p>
                </div>
                <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-300" onclick="alert('2FA setup kommer snart!')">
                    Konfigurer
                </button>
            </div>
        </div>
    </div>

    <!-- Notification Settings -->
    <div class="bg-white rounded-2xl shadow-xl p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
            <i class="fas fa-bell text-orange-600 mr-3"></i>Varslingsinnstillinger
        </h3>
        
        <div class="space-y-4">
            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                <div>
                    <h4 class="font-medium text-gray-900">E-post ved nye varsler</h4>
                    <p class="text-sm text-gray-600">Send e-post til administratorer</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" checked class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label>
            </div>
            
            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                <div>
                    <h4 class="font-medium text-gray-900">SMS-varsling for kritiske saker</h4>
                    <p class="text-sm text-gray-600">Umiddelbar varsling ved høy prioritet</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label>
            </div>
        </div>
    </div>

    <!-- Data Retention -->
    <div class="bg-white rounded-2xl shadow-xl p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
            <i class="fas fa-database text-purple-600 mr-3"></i>Datalagring og GDPR</h3>
        
        <div class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Lagringstid aktive saker (måneder)</label>
                    <input type="number" value="36" class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-0">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Lagringstid lukkede saker (måneder)</label>
                    <input type="number" value="12" class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-0">
                </div>
            </div>
            
            <div class="p-4 bg-yellow-50 border-l-4 border-yellow-400 rounded-r-lg">
                <div class="flex">
                    <i class="fas fa-exclamation-triangle text-yellow-400 mt-1 mr-3"></i>
                    <div>
                        <h4 class="font-medium text-yellow-800">GDPR Compliance</h4>
                        <p class="text-sm text-yellow-700 mt-1">Data slettes automatisk etter angitt periode i samsvar med personvernlovgivningen.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Maintenance -->
    <div class="bg-white rounded-2xl shadow-xl p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
            <i class="fas fa-tools text-red-600 mr-3"></i>Systemvedlikehold
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <button class="w-full bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors duration-300" onclick="alert('Backup kommer snart!')">
                    <i class="fas fa-download mr-2"></i>Lag Sikkerhetskopi
                </button>
                
                <button class="w-full bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700 transition-colors duration-300" onclick="alert('Systemsjekk kommer snart!')">
                    <i class="fas fa-check-circle mr-2"></i>Kjør Systemsjekk
                </button>
            </div>
            
            <div class="space-y-4">
                <button class="w-full bg-orange-600 text-white px-4 py-3 rounded-lg hover:bg-orange-700 transition-colors duration-300" onclick="alert('Cache clearing kommer snart!')">
                    <i class="fas fa-broom mr-2"></i>Rens Cache
                </button>
                
                <button class="w-full bg-red-600 text-white px-4 py-3 rounded-lg hover:bg-red-700 transition-colors duration-300 confirm-action" onclick="alert('Gjenopprett kommer snart!')">
                    <i class="fas fa-undo mr-2"></i>Gjenopprett fra Backup
                </button>
            </div>
        </div>
    </div>

</div>
@endsection