@extends('layouts.app')

@section('title', 'Send Varsel - SikkerVarsling')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if(session('success'))
        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6 rounded-xl mb-8 shadow-2xl">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-2xl mr-4"></i>
                <div>
                    <h3 class="font-bold text-lg">Varsel Sendt!</h3>
                    <p>{{ session('success') }}</p>
                    <p class="text-sm mt-2 opacity-90">Lagre dette nummeret for oppfølging: <strong>{{ session('case_id') }}</strong></p>
                </div>
            </div>
        </div>
        @endif

        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-slate-800 to-slate-900 text-white p-8">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-shield-alt text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold">Send Sikker Varsel</h1>
                        <p class="text-blue-200">Fullstendig anonymt og GDPR-kompatibelt</p>
                    </div>
                </div>
                
                <!-- Security Indicators -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                    <div class="flex items-center space-x-3 bg-white/10 rounded-lg p-3">
                        <i class="fas fa-lock text-green-400"></i>
                        <span class="text-sm">Kryptert Forbindelse</span>
                    </div>
                    <div class="flex items-center space-x-3 bg-white/10 rounded-lg p-3">
                        <i class="fas fa-user-secret text-blue-400"></i>
                        <span class="text-sm">Ingen IP-logging</span>
                    </div>
                    <div class="flex items-center space-x-3 bg-white/10 rounded-lg p-3">
                        <i class="fas fa-eye-slash text-purple-400"></i>
                        <span class="text-sm">100% Anonymt</span>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div class="p-8">
                <form action="{{ route('report.submit') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    
                    <!-- Category Selection -->
                    <div class="space-y-4">
                        <label class="block text-lg font-semibold text-gray-900">
                            <i class="fas fa-tags text-blue-600 mr-2"></i>Velg Kategori *
                        </label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach($categories as $key => $value)
                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl hover:border-blue-500 hover:bg-blue-50 transition-all duration-300 cursor-pointer">
                                <input type="radio" name="category" value="{{ $key }}" class="w-5 h-5 text-blue-600 mr-3" required>
                                <span class="font-medium text-gray-800">{{ $value }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Priority Level -->
                    <div class="space-y-4">
                        <label class="block text-lg font-semibold text-gray-900">
                            <i class="fas fa-exclamation-triangle text-orange-600 mr-2"></i>Alvorlighetsgrad *
                        </label>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl hover:border-green-500 hover:bg-green-50 transition-all duration-300 cursor-pointer">
                                <input type="radio" name="priority" value="low" class="w-5 h-5 text-green-600 mr-3" required>
                                <div>
                                    <div class="font-medium text-gray-800">Lav</div>
                                    <div class="text-sm text-gray-600">Ikke akutt</div>
                                </div>
                            </label>
                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl hover:border-yellow-500 hover:bg-yellow-50 transition-all duration-300 cursor-pointer">
                                <input type="radio" name="priority" value="medium" class="w-5 h-5 text-yellow-600 mr-3" required>
                                <div>
                                    <div class="font-medium text-gray-800">Medium</div>
                                    <div class="text-sm text-gray-600">Bør behandles</div>
                                </div>
                            </label>
                            <label class="flex items-center p-4 border-2 border-gray-200 rounded-xl hover:border-red-500 hover:bg-red-50 transition-all duration-300 cursor-pointer">
                                <input type="radio" name="priority" value="high" class="w-5 h-5 text-red-600 mr-3" required>
                                <div>
                                    <div class="font-medium text-gray-800">Høy</div>
                                    <div class="text-sm text-gray-600">Krever umiddelbar oppmerksomhet</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="space-y-4">
                        <label for="description" class="block text-lg font-semibold text-gray-900">
                            <i class="fas fa-file-alt text-purple-600 mr-2"></i>Beskrivelse av Hendelsen *
                        </label>
                        <textarea 
                            name="description" 
                            id="description" 
                            rows="8" 
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-0 resize-none"
                            placeholder="Beskriv situasjonen så detaljert som mulig. Inkluder når, hvor og hvem som var involvert (uten å avsløre din identitet)."
                            required
                        ></textarea>
                        <p class="text-sm text-gray-600">
                            <i class="fas fa-info-circle mr-1"></i>
                            Jo mer detaljert informasjon, desto bedre kan vi undersøke saken.
                        </p>
                    </div>

                    <!-- Evidence Upload -->
                    <div class="space-y-4">
                        <label class="block text-lg font-semibold text-gray-900">
                            <i class="fas fa-paperclip text-green-600 mr-2"></i>Vedlegg (Valgfritt)
                        </label>
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-blue-500 transition-all duration-300">
                            <input type="file" name="attachments[]" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" class="hidden" id="file-upload">
                            <label for="file-upload" class="cursor-pointer">
                                <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                                <p class="text-lg font-medium text-gray-600">Klikk for å laste opp filer</p>
                                <p class="text-sm text-gray-500 mt-2">PDF, JPG, PNG, DOC - Maks 10MB per fil</p>
                            </label>
                        </div>
                    </div>

                    <!-- Contact Preference -->
                    <div class="space-y-4">
                        <label class="block text-lg font-semibold text-gray-900">
                            <i class="fas fa-envelope text-indigo-600 mr-2"></i>Ønsker du oppdateringer?
                        </label>
                        <div class="space-y-3">
                            <label class="flex items-start p-4 border-2 border-gray-200 rounded-xl hover:border-blue-500 hover:bg-blue-50 transition-all duration-300 cursor-pointer">
                                <input type="radio" name="contact_preference" value="anonymous" class="w-5 h-5 text-blue-600 mt-1 mr-3" checked>
                                <div>
                                    <div class="font-medium text-gray-800">Fullt anonymt</div>
                                    <div class="text-sm text-gray-600">Ingen kontakt, men du får referansenummer for oppfølging</div>
                                </div>
                            </label>
                            <label class="flex items-start p-4 border-2 border-gray-200 rounded-xl hover:border-blue-500 hover:bg-blue-50 transition-all duration-300 cursor-pointer">
                                <input type="radio" name="contact_preference" value="email" class="w-5 h-5 text-blue-600 mt-1 mr-3">
                                <div>
                                    <div class="font-medium text-gray-800">E-post oppdateringer</div>
                                    <div class="text-sm text-gray-600">Motta statusoppdateringer på e-post (valgfritt)</div>
                                </div>
                            </label>
                        </div>
                        
                        <div id="email-field" class="hidden mt-4">
                            <input 
                                type="email" 
                                name="email" 
                                placeholder="Din e-postadresse"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-0"
                            >
                        </div>
                    </div>

                    <!-- Privacy Notice -->
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-6 border-l-4 border-blue-500">
                        <div class="flex items-start space-x-3">
                            <i class="fas fa-info-circle text-blue-600 text-xl mt-1"></i>
                            <div>
                                <h3 class="font-semibold text-gray-900 mb-2">Personverngaranti</h3>
                                <p class="text-sm text-gray-700">
                                    Vi lagrer ingen IP-adresser eller sporbare data. Alle varsler behandles i samsvar med GDPR og norsk personvernlovgivning. 
                                    <a href="{{ route('privacy') }}" class="text-blue-600 hover:underline">Les mer om vårt personvern</a>.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex flex-col sm:flex-row gap-4 pt-6">
                        <button 
                            type="submit" 
                            class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white px-8 py-4 rounded-xl font-semibold hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-xl transform hover:scale-105"
                        >
                            <i class="fas fa-paper-plane mr-2"></i>Send Sikker Varsel
                        </button>
                        <a 
                            href="{{ route('home') }}" 
                            class="flex-1 bg-gray-200 text-gray-800 px-8 py-4 rounded-xl font-semibold hover:bg-gray-300 transition-all duration-300 text-center"
                        >
                            <i class="fas fa-arrow-left mr-2"></i>Tilbake til Hjem
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Help Section -->
        <div class="mt-12 bg-white rounded-2xl shadow-xl p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">
                <i class="fas fa-question-circle text-blue-600 mr-2"></i>Trenger du hjelp?
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <h3 class="font-semibold text-gray-900">Hva skal jeg inkludere i varselet?</h3>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>• Når hendelsen skjedde</li>
                        <li>• Hvor den skjedde</li>
                        <li>• Hvem som var involvert (uten å avsløre din identitet)</li>
                        <li>• Eventuelle vitner</li>
                        <li>• Dokumentasjon hvis tilgjengelig</li>
                    </ul>
                </div>
                <div class="space-y-4">
                    <h3 class="font-semibold text-gray-900">Hva skjer etter jeg sender varselet?</h3>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li>• Du får umiddelbart en referansekode</li>
                        <li>• Saken tildeles en saksbehandler innen 24 timer</li>
                        <li>• Undersøkelse starter innen 2-3 virkedager</li>
                        <li>• Du kan følge opp med referansekoden</li>
                    </ul>
                </div>
            </div>
            
            <div class="mt-6 p-4 bg-yellow-50 rounded-lg border-l-4 border-yellow-400">
                <p class="text-sm text-yellow-800">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <strong>Akutte situasjoner:</strong> Ved fare for liv og helse, kontakt politiet på 112 eller andre nødetater umiddelbart.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Show/hide email field based on contact preference
    $('input[name="contact_preference"]').change(function() {
        if ($(this).val() === 'email') {
            $('#email-field').removeClass('hidden');
            $('#email-field input').attr('required', true);
        } else {
            $('#email-field').addClass('hidden');
            $('#email-field input').attr('required', false);
        }
    });

    // File upload handling
    $('#file-upload').change(function() {
        var files = $(this)[0].files;
        if (files.length > 0) {
            var fileNames = [];
            for (var i = 0; i < files.length; i++) {
                fileNames.push(files[i].name);
            }
            $(this).siblings('label').find('p').first().text(files.length + ' fil(er) valgt: ' + fileNames.join(', '));
        }
    });

    // Form validation
    $('form').submit(function(e) {
        var description = $('#description').val().trim();
        if (description.length < 50) {
            e.preventDefault();
            alert('Vennligst gi en mer detaljert beskrivelse (minimum 50 tegn).');
            $('#description').focus();
            return false;
        }
    });
});
</script>
@endsection