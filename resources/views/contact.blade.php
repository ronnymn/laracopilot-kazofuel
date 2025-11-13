@extends('layouts.app')

@section('title', 'Kontakt Oss - SikkerVarsling')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            
            <!-- Contact Information -->
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
                <div class="bg-gradient-to-r from-slate-800 to-slate-900 text-white p-8">
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-phone text-white text-xl"></i>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold">Kontakt Oss</h1>
                            <p class="text-blue-200">Vi er her for å hjelpe deg</p>
                        </div>
                    </div>
                </div>

                <div class="p-8 space-y-8">
                    
                    <!-- Contact Methods -->
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4 p-4 bg-blue-50 rounded-xl">
                            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-phone text-white"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-1">Telefon</h3>
                                <p class="text-gray-600">{{ $contact_info['phone'] }}</p>
                                <p class="text-sm text-gray-500">{{ $contact_info['hours'] }}</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4 p-4 bg-green-50 rounded-xl">
                            <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-green-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-envelope text-white"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-1">E-post</h3>
                                <p class="text-gray-600">{{ $contact_info['email'] }}</p>
                                <p class="text-sm text-gray-500">Svar innen 24 timer</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4 p-4 bg-purple-50 rounded-xl">
                            <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-white"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-1">Adresse</h3>
                                <p class="text-gray-600">{{ $contact_info['address'] }}</p>
                                <p class="text-sm text-gray-500">Kun etter avtale</p>
                            </div>
                        </div>
                    </div>

                    <!-- Emergency Contact -->
                    <div class="bg-red-50 rounded-xl p-6 border-l-4 border-red-500">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-exclamation-triangle text-red-600 text-xl mr-3"></i>
                            <h3 class="font-bold text-red-900">Akutte Situasjoner</h3>
                        </div>
                        <p class="text-red-800 text-sm mb-3">
                            Ved umiddelbar fare for liv og helse, kontakt nødetatene direkte:
                        </p>
                        <div class="space-y-1 text-sm">
                            <p class="text-red-800"><strong>Politiet:</strong> 112</p>
                            <p class="text-red-800"><strong>Brann/Ambulanse:</strong> 110/113</p>
                            <p class="text-red-800"><strong>Giftinformasjon:</strong> 22 59 13 00</p>
                        </div>
                    </div>

                    <!-- Office Hours -->
                    <div class="bg-gray-50 rounded-xl p-6">
                        <h3 class="font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-clock text-gray-600 mr-2"></i>Åpningstider
                        </h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Mandag - Fredag:</span>
                                <span class="text-gray-900 font-medium">08:00 - 16:00</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Lørdag - Søndag:</span>
                                <span class="text-gray-500">Stengt</span>
                            </div>
                            <div class="flex justify-between border-t border-gray-200 pt-2 mt-3">
                                <span class="text-gray-600">Varslingsystem:</span>
                                <span class="text-green-600 font-medium">24/7 tilgjengelig</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Contact Form -->
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white p-8">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center">
                            <i class="fas fa-paper-plane text-white text-xl"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold">Send Oss en Melding</h2>
                            <p class="text-blue-100">Vi svarer så fort vi kan</p>
                        </div>
                    </div>
                </div>

                <div class="p-8">
                    <form class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-900 mb-2">Navn *</label>
                                <input 
                                    type="text" 
                                    id="name" 
                                    name="name" 
                                    required
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-0"
                                    placeholder="Ditt navn"
                                >
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-900 mb-2">E-post *</label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    required
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-0"
                                    placeholder="din@epost.no"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-semibold text-gray-900 mb-2">Telefon</label>
                            <input 
                                type="tel" 
                                id="phone" 
                                name="phone"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-0"
                                placeholder="+47 xxx xx xxx"
                            >
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-semibold text-gray-900 mb-2">Emne *</label>
                            <select 
                                id="subject" 
                                name="subject" 
                                required
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-0"
                            >
                                <option value="">Velg emne</option>
                                <option value="general">Generell henvendelse</option>
                                <option value="technical">Teknisk støtte</option>
                                <option value="privacy">Personvern</option>
                                <option value="complaint">Klage</option>
                                <option value="media">Media/Presse</option>
                                <option value="partnership">Samarbeid</option>
                            </select>
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-semibold text-gray-900 mb-2">Melding *</label>
                            <textarea 
                                id="message" 
                                name="message" 
                                rows="6" 
                                required
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-0 resize-none"
                                placeholder="Skriv din melding her..."
                            ></textarea>
                        </div>

                        <div class="flex items-start space-x-3">
                            <input 
                                type="checkbox" 
                                id="privacy-consent" 
                                name="privacy_consent" 
                                required
                                class="w-5 h-5 text-blue-600 mt-1"
                            >
                            <label for="privacy-consent" class="text-sm text-gray-700">
                                Jeg godtar at mine opplysninger behandles i henhold til 
                                <a href="{{ route('privacy') }}" class="text-blue-600 hover:underline">personvernerklæringen</a> *
                            </label>
                        </div>

                        <button 
                            type="submit" 
                            class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white px-8 py-4 rounded-xl font-semibold hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-xl transform hover:scale-105"
                        >
                            <i class="fas fa-paper-plane mr-2"></i>Send Melding
                        </button>
                    </form>
                </div>
            </div>

        </div>

        <!-- FAQ Section -->
        <div class="mt-12 bg-white rounded-3xl shadow-2xl overflow-hidden">
            <div class="bg-gradient-to-r from-gray-800 to-gray-900 text-white p-8">
                <h2 class="text-2xl font-bold flex items-center">
                    <i class="fas fa-question-circle mr-3"></i>Ofte Stilte Spørsmål
                </h2>
            </div>
            
            <div class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <div class="space-y-6">
                        <div class="border-l-4 border-blue-500 pl-6">
                            <h3 class="font-semibold text-gray-900 mb-2">Hvor raskt får jeg svar?</h3>
                            <p class="text-gray-600 text-sm">Vi svarer på alle henvendelser innen 24 timer på virkedager. Akutte saker behandles umiddelbart.</p>
                        </div>
                        
                        <div class="border-l-4 border-green-500 pl-6">
                            <h3 class="font-semibold text-gray-900 mb-2">Kan jeg være anonym når jeg kontakter dere?</h3>
                            <p class="text-gray-600 text-sm">Ja, du kan sende anonyme henvendelser via vårt varslingsystem. For generelle spørsmål anbefaler vi å oppgi kontaktinfo for raskere svar.</p>
                        </div>
                        
                        <div class="border-l-4 border-purple-500 pl-6">
                            <h3 class="font-semibold text-gray-900 mb-2">Hvilke språk støtter dere?</h3>
                            <p class="text-gray-600 text-sm">Vi kommuniserer primært på norsk, men kan også håndtere henvendelser på engelsk og dansk/svensk.</p>
                        </div>
                    </div>
                    
                    <div class="space-y-6">
                        <div class="border-l-4 border-orange-500 pl-6">
                            <h3 class="font-semibold text-gray-900 mb-2">Er mine opplysninger sikre?</h3>
                            <p class="text-gray-600 text-sm">Ja, alle henvendelser behandles konfidensielt og i samsvar med GDPR. Vi bruker sikker kryptering for all kommunikasjon.</p>
                        </div>
                        
                        <div class="border-l-4 border-red-500 pl-6">
                            <h3 class="font-semibold text-gray-900 mb-2">Hva gjør jeg i akutte situasjoner?</h3>
                            <p class="text-gray-600 text-sm">Ved umiddelbar fare, ring politiet (112) eller andre nødetater. Vårt system er for ikke-akutte varsler og henvendelser.</p>
                        </div>
                        
                        <div class="border-l-4 border-teal-500 pl-6">
                            <h3 class="font-semibold text-gray-900 mb-2">Kan jeg besøke kontoret deres?</h3>
                            <p class="text-gray-600 text-sm">Vi tar imot besøk etter avtale. Ring eller send e-post for å avtale møte med våre rådgivere.</p>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-8 flex flex-col sm:flex-row gap-4">
            <a href="{{ route('report') }}" class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white px-8 py-4 rounded-xl font-semibold hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-xl text-center">
                <i class="fas fa-shield-alt mr-2"></i>Send Anonymt Varsel
            </a>
            <a href="{{ route('privacy') }}" class="flex-1 bg-gray-200 text-gray-800 px-8 py-4 rounded-xl font-semibold hover:bg-gray-300 transition-all duration-300 text-center">
                <i class="fas fa-info-circle mr-2"></i>Les om Personvern
            </a>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Form submission handling
    $('form').submit(function(e) {
        e.preventDefault();
        
        // Basic validation
        var name = $('#name').val().trim();
        var email = $('#email').val().trim();
        var subject = $('#subject').val();
        var message = $('#message').val().trim();
        var consent = $('#privacy-consent').is(':checked');
        
        if (!name || !email || !subject || !message || !consent) {
            alert('Vennligst fyll ut alle obligatoriske felt og godta personvernerklæringen.');
            return false;
        }
        
        // Simulate form submission
        $(this).find('button[type="submit"]')
            .addClass('opacity-50')
            .prop('disabled', true)
            .html('<i class="fas fa-spinner fa-spin mr-2"></i>Sender...');
        
        setTimeout(function() {
            alert('Takk for din henvendelse! Vi vil svare så fort som mulig.');
            $('form')[0].reset();
            $('button[type="submit"]')
                .removeClass('opacity-50')
                .prop('disabled', false)
                .html('<i class="fas fa-paper-plane mr-2"></i>Send Melding');
        }, 2000);
    });

    // Phone number formatting
    $('#phone').on('input', function() {
        var value = $(this).val().replace(/\D/g, '');
        if (value.startsWith('47')) {
            value = '+' + value;
        } else if (value.length > 0 && !value.startsWith('+47')) {
            value = '+47 ' + value;
        }
        $(this).val(value);
    });
});
</script>
@endsection