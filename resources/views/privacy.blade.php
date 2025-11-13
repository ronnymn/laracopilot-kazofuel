@extends('layouts.app')

@section('title', 'Personvern - SikkerVarsling')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-slate-800 to-slate-900 text-white p-8">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-teal-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-shield-alt text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold">Personvern og Datasikkerhet</h1>
                        <p class="text-blue-200">GDPR-kompatibel beskyttelse av dine data</p>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="p-8 space-y-8">
                
                <!-- Key Points -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 p-6 rounded-xl border-l-4 border-green-500">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-user-secret text-green-600 text-2xl mr-3"></i>
                            <h3 class="font-bold text-gray-900">100% Anonymt</h3>
                        </div>
                        <p class="text-sm text-gray-700">Vi lagrer ingen personidentifiserbare opplysninger eller IP-adresser.</p>
                    </div>

                    <div class="bg-gradient-to-br from-blue-50 to-cyan-50 p-6 rounded-xl border-l-4 border-blue-500">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-lock text-blue-600 text-2xl mr-3"></i>
                            <h3 class="font-bold text-gray-900">Sikker Kryptering</h3>
                        </div>
                        <p class="text-sm text-gray-700">All kommunikasjon krypteres med industristandarder (TLS 1.3).</p>
                    </div>

                    <div class="bg-gradient-to-br from-purple-50 to-indigo-50 p-6 rounded-xl border-l-4 border-purple-500">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-gavel text-purple-600 text-2xl mr-3"></i>
                            <h3 class="font-bold text-gray-900">GDPR-kompatibel</h3>
                        </div>
                        <p class="text-sm text-gray-700">Fullt i samsvar med norsk og europeisk personvernlovgivning.</p>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="prose max-w-none">
                    
                    <section class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-info-circle text-blue-600 mr-3"></i>Innledning
                        </h2>
                        <p class="text-gray-700 leading-relaxed">
                            SikkerVarsling er forpliktet til å beskytte ditt personvern og sikre at alle varsler behandles konfidensielt og trygt. 
                            Denne personvernerklæringen forklarer hvordan vi håndterer informasjon i samsvar med Personvernforordningen (GDPR) 
                            og norsk personvernlovgivning.
                        </p>
                    </section>

                    <section class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-database text-green-600 mr-3"></i>Hvilke Data Vi Samler Inn
                        </h2>
                        <div class="bg-gray-50 rounded-xl p-6">
                            <h3 class="font-semibold text-gray-900 mb-3">Obligatoriske Opplysninger:</h3>
                            <ul class="list-disc list-inside text-gray-700 space-y-2 mb-4">
                                <li>Kategori av varsel (f.eks. korrupsjon, diskriminering)</li>
                                <li>Beskrivelse av hendelsen</li>
                                <li>Alvorlighetsgrad</li>
                                <li>Tidsstempel for innsending</li>
                            </ul>
                            
                            <h3 class="font-semibold text-gray-900 mb-3">Valgfrie Opplysninger:</h3>
                            <ul class="list-disc list-inside text-gray-700 space-y-2">
                                <li>E-postadresse (kun hvis du ønsker oppdateringer)</li>
                                <li>Vedlegg og dokumentasjon</li>
                            </ul>
                        </div>
                    </section>

                    <section class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-eye-slash text-red-600 mr-3"></i>Hva Vi IKKE Samler Inn
                        </h2>
                        <div class="bg-red-50 rounded-xl p-6 border-l-4 border-red-500">
                            <ul class="list-disc list-inside text-gray-700 space-y-2">
                                <li><strong>IP-adresser:</strong> Vi logger ikke din IP-adresse eller nettverksidentitet</li>
                                <li><strong>Nettleserinformasjon:</strong> Ingen sporing av nettlesertype, versjon eller fingerprinting</li>
                                <li><strong>Cookies:</strong> Vi bruker ikke sporende cookies eller analyseverktøy</li>
                                <li><strong>Personidentifikasjon:</strong> Ingen navn, fødselsnummer eller andre identifikatorer</li>
                                <li><strong>Geolokasjon:</strong> Vi sporer ikke din geografiske posisjon</li>
                            </ul>
                        </div>
                    </section>

                    <section class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-shield-check text-purple-600 mr-3"></i>Hvordan Vi Beskytter Dine Data
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-blue-50 rounded-xl p-6">
                                <h3 class="font-semibold text-gray-900 mb-3 flex items-center">
                                    <i class="fas fa-lock text-blue-600 mr-2"></i>Teknisk Sikkerhet
                                </h3>
                                <ul class="text-sm text-gray-700 space-y-1">
                                    <li>• TLS 1.3 kryptering for all kommunikasjon</li>
                                    <li>• AES-256 kryptering av lagrede data</li>
                                    <li>• Sikre servere i Norge</li>
                                    <li>• Regelmessige sikkerhetsoppdateringer</li>
                                </ul>
                            </div>
                            
                            <div class="bg-green-50 rounded-xl p-6">
                                <h3 class="font-semibold text-gray-900 mb-3 flex items-center">
                                    <i class="fas fa-users-cog text-green-600 mr-2"></i>Organisatorisk Sikkerhet
                                </h3>
                                <ul class="text-sm text-gray-700 space-y-1">
                                    <li>• Begrenset tilgang kun for autorisert personell</li>
                                    <li>• Tofaktorautentisering for alle administratorer</li>
                                    <li>• Regelmessig opplæring i datasikkerhet</li>
                                    <li>• Logging av all administrativ aktivitet</li>
                                </ul>
                            </div>
                        </div>
                    </section>

                    <section class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-cogs text-orange-600 mr-3"></i>Hvordan Vi Bruker Informasjonen
                        </h2>
                        <div class="bg-orange-50 rounded-xl p-6 border-l-4 border-orange-500">
                            <p class="text-gray-700 mb-4">Vi bruker kun informasjonen til følgende formål:</p>
                            <ul class="list-disc list-inside text-gray-700 space-y-2">
                                <li>Behandling og undersøkelse av ditt varsel</li>
                                <li>Kommunikasjon om status (kun hvis du har oppgitt e-post)</li>
                                <li>Anonymisert statistikk for å forbedre tjenesten</li>
                                <li>Overholdelse av juridiske forpliktelser</li>
                            </ul>
                            <p class="text-gray-700 mt-4 font-medium">
                                Vi deler ALDRI dine opplysninger med tredjeparter uten ditt eksplisitte samtykke eller juridisk pålegg.
                            </p>
                        </div>
                    </section>

                    <section class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-clock text-indigo-600 mr-3"></i>Lagring og Sletting av Data
                        </h2>
                        <div class="bg-indigo-50 rounded-xl p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <h3 class="font-semibold text-gray-900 mb-3">Lagringstid:</h3>
                                    <ul class="text-sm text-gray-700 space-y-1">
                                        <li>• Aktive saker: Inntil saken er lukket</li>
                                        <li>• Lukkede saker: 3 år (i henhold til arkivloven)</li>
                                        <li>• E-postadresser: Slettes etter 1 år hvis ingen aktivitet</li>
                                        <li>• Vedlegg: Samme lagringstid som hovedsaken</li>
                                    </ul>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900 mb-3">Automatisk Sletting:</h3>
                                    <ul class="text-sm text-gray-700 space-y-1">
                                        <li>• Systemet sletter automatisk utdaterte data</li>
                                        <li>• Sikker sletting med overskrivning</li>
                                        <li>• Backup-data slettes innen 30 dager</li>
                                        <li>• Ingen gjenoppretting etter sletting</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-balance-scale text-teal-600 mr-3"></i>Dine Rettigheter under GDPR
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-teal-50 rounded-xl p-6">
                                <h3 class="font-semibold text-gray-900 mb-3">Du har rett til:</h3>
                                <ul class="text-sm text-gray-700 space-y-1">
                                    <li>• Informasjon om behandling av dine data</li>
                                    <li>• Innsyn i data vi har om deg</li>
                                    <li>• Retting av feilaktige opplysninger</li>
                                    <li>• Sletting av dine data ("retten til å bli glemt")</li>
                                    <li>• Begrensning av behandling</li>
                                    <li>• Dataportabilitet</li>
                                </ul>
                            </div>
                            
                            <div class="bg-yellow-50 rounded-xl p-6">
                                <h3 class="font-semibold text-gray-900 mb-3">Viktig å vite:</h3>
                                <p class="text-sm text-gray-700 mb-3">
                                    På grunn av den anonyme naturen til tjenesten, kan det være vanskelig å identifisere 
                                    dine spesifikke data uten referansekoden din.
                                </p>
                                <p class="text-sm text-gray-700">
                                    For å utøve dine rettigheter, kontakt oss med din referansekode på: 
                                    <a href="mailto:personvern@bedrift.no" class="text-blue-600 hover:underline">personvern@bedrift.no</a>
                                </p>
                            </div>
                        </div>
                    </section>

                    <section class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-map-marker-alt text-pink-600 mr-3"></i>Databehandlingsansvarlig og Kontakt
                        </h2>
                        <div class="bg-gray-50 rounded-xl p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <h3 class="font-semibold text-gray-900 mb-3">Databehandlingsansvarlig:</h3>
                                    <p class="text-sm text-gray-700">
                                        SikkerVarsling AS<br>
                                        Org.nr: 123 456 789<br>
                                        Storgata 1<br>
                                        0155 Oslo, Norge
                                    </p>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900 mb-3">Kontaktinformasjon:</h3>
                                    <p class="text-sm text-gray-700">
                                        E-post: <a href="mailto:personvern@bedrift.no" class="text-blue-600 hover:underline">personvern@bedrift.no</a><br>
                                        Telefon: +47 22 00 00 00<br>
                                        Personvernombud: <a href="mailto:dpo@bedrift.no" class="text-blue-600 hover:underline">dpo@bedrift.no</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-exclamation-triangle text-red-600 mr-3"></i>Klagerett
                        </h2>
                        <div class="bg-red-50 rounded-xl p-6 border-l-4 border-red-500">
                            <p class="text-gray-700 mb-3">
                                Hvis du mener vi ikke behandler dine personopplysninger i samsvar med gjeldende regelverk, 
                                har du rett til å klage til Datatilsynet.
                            </p>
                            <div class="text-sm text-gray-700">
                                <strong>Datatilsynet:</strong><br>
                                Postboks 458 Sentrum, 0105 Oslo<br>
                                Telefon: 22 39 69 00<br>
                                E-post: <a href="mailto:postkasse@datatilsynet.no" class="text-blue-600 hover:underline">postkasse@datatilsynet.no</a><br>
                                Nettside: <a href="https://www.datatilsynet.no" class="text-blue-600 hover:underline" target="_blank">www.datatilsynet.no</a>
                            </div>
                        </div>
                    </section>

                    <section class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-sync-alt text-blue-600 mr-3"></i>Endringer i Personvernerklæringen
                        </h2>
                        <div class="bg-blue-50 rounded-xl p-6">
                            <p class="text-gray-700">
                                Vi kan oppdatere denne personvernerklæringen fra tid til annen for å reflektere endringer 
                                i våre praksis eller av juridiske årsaker. Vesentlige endringer vil bli kommunisert på 
                                vår nettside med minst 30 dagers varsel.
                            </p>
                            <p class="text-sm text-gray-600 mt-3">
                                <strong>Sist oppdatert:</strong> {{ date('d.m.Y') }}
                            </p>
                        </div>
                    </section>

                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('report') }}" class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white px-8 py-4 rounded-xl font-semibold hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-xl text-center">
                        <i class="fas fa-shield-alt mr-2"></i>Send Sikker Varsel
                    </a>
                    <a href="{{ route('contact') }}" class="flex-1 bg-gray-200 text-gray-800 px-8 py-4 rounded-xl font-semibold hover:bg-gray-300 transition-all duration-300 text-center">
                        <i class="fas fa-envelope mr-2"></i>Kontakt Oss
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection