@extends('layouts.app')

@section('title', 'SikkerVarsling - Beskyttet Varsling for Norske Virksomheter')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-slate-800 via-slate-900 to-indigo-900 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-8">
                <div class="space-y-4">
                    <h1 class="text-5xl font-bold leading-tight">
                        Sikker og <span class="bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">Anonym Varsling</span>
                    </h1>
                    <p class="text-xl text-gray-300 leading-relaxed">Beskytter varslere og fremmer åpenhet i norske virksomheter. GDPR-kompatibel løsning som sikrer konfidensialitet og trygghet.</p>
                </div>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('report') }}" class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-8 py-4 rounded-lg font-semibold hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-2xl transform hover:scale-105 text-center">
                        <i class="fas fa-shield-alt mr-2"></i>Send Varsel Nå
                    </a>
                    <a href="{{ route('privacy') }}" class="border-2 border-white text-white px-8 py-4 rounded-lg font-semibold hover:bg-white hover:text-slate-900 transition-all duration-300 text-center">
                        <i class="fas fa-info-circle mr-2"></i>Les om Personvern
                    </a>
                </div>

                <!-- Trust Indicators -->
                <div class="grid grid-cols-2 gap-6 pt-8">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-lock text-green-400 text-2xl"></i>
                        <span class="text-gray-300">GDPR-kompatibel</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-user-secret text-blue-400 text-2xl"></i>
                        <span class="text-gray-300">100% Anonym</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-clock text-yellow-400 text-2xl"></i>
                        <span class="text-gray-300">24/7 Tilgjengelig</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-shield-check text-purple-400 text-2xl"></i>
                        <span class="text-gray-300">Sikker Kryptering</span>
                    </div>
                </div>
            </div>
            
            <div class="relative">
                <div class="bg-gradient-to-r from-blue-500/20 to-purple-500/20 rounded-3xl p-8 backdrop-blur-sm border border-white/10">
                    <div class="grid grid-cols-2 gap-6">
                        <div class="bg-white/10 rounded-xl p-6 text-center backdrop-blur-sm">
                            <div class="text-3xl font-bold text-blue-400">{{ $stats['total_reports'] }}</div>
                            <div class="text-sm text-gray-300">Totale Varsler</div>
                        </div>
                        <div class="bg-white/10 rounded-xl p-6 text-center backdrop-blur-sm">
                            <div class="text-3xl font-bold text-green-400">{{ $stats['resolved_cases'] }}</div>
                            <div class="text-sm text-gray-300">Løste Saker</div>
                        </div>
                        <div class="bg-white/10 rounded-xl p-6 text-center backdrop-blur-sm">
                            <div class="text-3xl font-bold text-yellow-400">{{ $stats['response_time'] }}</div>
                            <div class="text-sm text-gray-300">Svartid</div>
                        </div>
                        <div class="bg-white/10 rounded-xl p-6 text-center backdrop-blur-sm">
                            <div class="text-3xl font-bold text-purple-400">{{ $stats['anonymity_rate'] }}</div>
                            <div class="text-sm text-gray-300">Anonymitet</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-gradient-to-b from-white to-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Hvorfor Velge SikkerVarsling?</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">Vi tilbyr den mest sikre og brukervennlige løsningen for varsling i Norge, i samsvar med alle relevante lover og forskrifter.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mb-6">
                    <i class="fas fa-user-secret text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Fullstendig Anonymitet</h3>
                <p class="text-gray-600">Ingen IP-logging, ingen sporbare data. Din identitet forblir 100% beskyttet gjennom hele prosessen.</p>
            </div>

            <div class="bg-white rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-green-600 rounded-xl flex items-center justify-center mb-6">
                    <i class="fas fa-gavel text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">GDPR-kompatibel</h3>
                <p class="text-gray-600">Fullt i samsvar med norsk og europeisk personvernlovgivning. Trygg databehandling garantert.</p>
            </div>

            <div class="bg-white rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl flex items-center justify-center mb-6">
                    <i class="fas fa-lock text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Sikker Kryptering</h3>
                <p class="text-gray-600">End-to-end kryptering sikrer at kun autorisert personell kan lese ditt varsel.</p>
            </div>

            <div class="bg-white rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="w-16 h-16 bg-gradient-to-r from-orange-500 to-orange-600 rounded-xl flex items-center justify-center mb-6">
                    <i class="fas fa-clock text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Rask Behandling</h3>
                <p class="text-gray-600">Gjennomsnittlig behandlingstid på kun 2-3 dager. Vi tar alle varsler på alvor.</p>
            </div>

            <div class="bg-white rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="w-16 h-16 bg-gradient-to-r from-teal-500 to-teal-600 rounded-xl flex items-center justify-center mb-6">
                    <i class="fas fa-headset text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Profesjonell Støtte</h3>
                <p class="text-gray-600">Erfarne saksbehandlere følger opp alle varsler med høy kompetanse og empati.</p>
            </div>

            <div class="bg-white rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                <div class="w-16 h-16 bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center mb-6">
                    <i class="fas fa-file-alt text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Dokumentert Prosess</h3>
                <p class="text-gray-600">Alle saker dokumenteres grundig og følges opp systematisk for best mulig resultat.</p>
            </div>
        </div>
    </div>
</section>

<!-- Process Section -->
<section class="py-20 bg-gradient-to-r from-slate-800 to-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4">Slik Fungerer Det</h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">En enkel og sikker prosess som beskytter deg fra start til slutt.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="w-20 h-20 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl font-bold">1</div>
                <h3 class="text-xl font-bold mb-4">Send Varsel</h3>
                <p class="text-gray-300">Fyll ut vårt sikre skjema anonymt. Ingen personopplysninger kreves.</p>
            </div>

            <div class="text-center">
                <div class="w-20 h-20 bg-gradient-to-r from-green-500 to-green-600 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl font-bold">2</div>
                <h3 class="text-xl font-bold mb-4">Motta Referanse</h3>
                <p class="text-gray-300">Få en unik referansekode for å følge opp saken din trygt.</p>
            </div>

            <div class="text-center">
                <div class="w-20 h-20 bg-gradient-to-r from-purple-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl font-bold">3</div>
                <h3 class="text-xl font-bold mb-4">Profesjonell Behandling</h3>
                <p class="text-gray-300">Erfarne saksbehandlere undersøker saken grundig og konfidensielt.</p>
            </div>

            <div class="text-center">
                <div class="w-20 h-20 bg-gradient-to-r from-orange-500 to-orange-600 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl font-bold">4</div>
                <h3 class="text-xl font-bold mb-4">Oppfølging</h3>
                <p class="text-gray-300">Få oppdateringer på status og resultatet av undersøkelsen.</p>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-20 bg-gradient-to-b from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Hva Kan Du Varsle Om?</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">Vi håndterer alle typer bekymringer og uregelmessigheter på arbeidsplassen.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 border-l-4 border-red-500">
                <div class="flex items-center mb-4">
                    <i class="fas fa-exclamation-triangle text-red-500 text-xl mr-3"></i>
                    <h3 class="text-lg font-bold text-gray-900">Korrupsjon</h3>
                </div>
                <p class="text-gray-600">Bestikkelser, misligheter og andre former for korrupsjon.</p>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 border-l-4 border-blue-500">
                <div class="flex items-center mb-4">
                    <i class="fas fa-users text-blue-500 text-xl mr-3"></i>
                    <h3 class="text-lg font-bold text-gray-900">Diskriminering</h3>
                </div>
                <p class="text-gray-600">Mobbing, trakassering og diskriminering på arbeidsplassen.</p>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 border-l-4 border-green-500">
                <div class="flex items-center mb-4">
                    <i class="fas fa-dollar-sign text-green-500 text-xl mr-3"></i>
                    <h3 class="text-lg font-bold text-gray-900">Økonomiske Misligheter</h3>
                </div>
                <p class="text-gray-600">Svindel, underslag og andre økonomiske uregelmessigheter.</p>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 border-l-4 border-purple-500">
                <div class="flex items-center mb-4">
                    <i class="fas fa-leaf text-purple-500 text-xl mr-3"></i>
                    <h3 class="text-lg font-bold text-gray-900">Miljøbrudd</h3>
                </div>
                <p class="text-gray-600">Brudd på miljøregler og sikkerhetsbestemmelser.</p>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 border-l-4 border-orange-500">
                <div class="flex items-center mb-4">
                    <i class="fas fa-shield-alt text-orange-500 text-xl mr-3"></i>
                    <h3 class="text-lg font-bold text-gray-900">Personvernbrudd</h3>
                </div>
                <p class="text-gray-600">Ulovlig behandling av personopplysninger og GDPR-brudd.</p>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 border-l-4 border-teal-500">
                <div class="flex items-center mb-4">
                    <i class="fas fa-balance-scale text-teal-500 text-xl mr-3"></i>
                    <h3 class="text-lg font-bold text-gray-900">Arbeidsrettigheter</h3>
                </div>
                <p class="text-gray-600">Brudd på arbeidsmiljøloven og ansattes rettigheter.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-800 text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold mb-6">Klar til å Sende et Varsel?</h2>
        <p class="text-xl mb-8 text-blue-100">Din stemme er viktig. Vi er her for å beskytte deg og sikre at dine bekymringer blir tatt på alvor.</p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('report') }}" class="bg-white text-blue-700 px-8 py-4 rounded-lg font-bold hover:bg-gray-100 transition-all duration-300 shadow-2xl transform hover:scale-105">
                <i class="fas fa-paper-plane mr-2"></i>Send Varsel Nå
            </a>
            <a href="{{ route('contact') }}" class="border-2 border-white text-white px-8 py-4 rounded-lg font-bold hover:bg-white hover:text-blue-700 transition-all duration-300">
                <i class="fas fa-phone mr-2"></i>Kontakt Oss
            </a>
        </div>
    </div>
</section>
@endsection