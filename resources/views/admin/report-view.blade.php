@extends('layouts.admin')

@section('title', 'Varsel Detaljer - Admin Panel')
@section('page-title', 'Varsel: ' . $report['id'])
@section('page-description', 'Detaljert visning av varsel')

@section('content')
<div class="space-y-6">
    
    <!-- Back Button -->
    <div>
        <a href="{{ route('admin.reports') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 transition-colors duration-300">
            <i class="fas fa-arrow-left mr-2"></i>Tilbake til Varsler
        </a>
    </div>

    <!-- Report Header -->
    <div class="bg-white rounded-2xl shadow-xl p-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div>
                <div class="flex items-center space-x-4 mb-2">
                    <h1 class="text-2xl font-bold text-gray-900">{{ $report['id'] }}</h1>
                    @if($report['anonymt'])
                        <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-medium">
                            <i class="fas fa-user-secret mr-1"></i>Anonymt Varsel
                        </span>
                    @endif
                </div>
                <p class="text-gray-600">Mottatt: {{ $report['dato'] }}</p>
            </div>
            
            <div class="flex flex-wrap gap-3">
                <span class="px-4 py-2 rounded-lg font-medium
                    @if($report['status'] === 'Ny') bg-blue-100 text-blue-800
                    @elseif($report['status'] === 'Under behandling') bg-orange-100 text-orange-800
                    @else bg-green-100 text-green-800
                    @endif">
                    {{ $report['status'] }}
                </span>
                
                <span class="px-4 py-2 rounded-lg font-medium
                    @if($report['prioritet'] === 'Høy') bg-red-100 text-red-800
                    @elseif($report['prioritet'] === 'Medium') bg-yellow-100 text-yellow-800
                    @else bg-gray-100 text-gray-800
                    @endif">
                    {{ $report['prioritet'] }} Prioritet
                </span>
                
                <span class="bg-indigo-100 text-indigo-800 px-4 py-2 rounded-lg font-medium">
                    {{ $report['kategori'] }}
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Report Description -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-file-alt text-blue-600 mr-2"></i>Beskrivelse av Hendelsen
                </h3>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-700 leading-relaxed">{{ $report['beskrivelse'] }}</p>
                </div>
            </div>

            <!-- Attachments -->
            @if(!empty($report['vedlegg']))
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-paperclip text-green-600 mr-2"></i>Vedlegg
                </h3>
                <div class="space-y-3">
                    @foreach($report['vedlegg'] as $attachment)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-file text-gray-400"></i>
                            <span class="text-sm font-medium text-gray-900">{{ $attachment }}</span>
                        </div>
                        <div class="flex space-x-2">
                            <button class="text-blue-600 hover:text-blue-800 text-sm" onclick="alert('Nedlasting kommer snart!')">
                                <i class="fas fa-download mr-1"></i>Last ned
                            </button>
                            <button class="text-green-600 hover:text-green-800 text-sm" onclick="alert('Forhåndsvisning kommer snart!')">
                                <i class="fas fa-eye mr-1"></i>Forhåndsvis
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Case Notes -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-sticky-note text-orange-600 mr-2"></i>Saksnotater
                </h3>
                
                <!-- Existing Notes -->
                <div class="space-y-4 mb-6">
                    @foreach($report['notater'] as $note)
                    <div class="border-l-4 border-blue-500 pl-4 py-3 bg-blue-50 rounded-r-lg">
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-sm font-medium text-gray-900">{{ $note['bruker'] }}</span>
                            <span class="text-xs text-gray-500">{{ $note['dato'] }}</span>
                        </div>
                        <p class="text-sm text-gray-700">{{ $note['notat'] }}</p>
                    </div>
                    @endforeach
                </div>

                <!-- Add New Note -->
                <div class="border-t border-gray-200 pt-6">
                    <h4 class="font-medium text-gray-900 mb-3">Legg til nytt notat:</h4>
                    <div class="space-y-4">
                        <textarea 
                            rows="4" 
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-0 resize-none"
                            placeholder="Skriv ditt notat her..."
                        ></textarea>
                        <button class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-2 rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300" onclick="alert('Notat-funksjon kommer snart!')">
                            <i class="fas fa-plus mr-2"></i>Legg til Notat
                        </button>
                    </div>
                </div>
            </div>

        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            
            <!-- Case Management -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-cogs text-purple-600 mr-2"></i>Saksbehandling
                </h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select class="w-full px-3 py-2 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-0">
                            <option value="new" @if($report['status'] === 'Ny') selected @endif>Ny</option>
                            <option value="processing" @if($report['status'] === 'Under behandling') selected @endif>Under behandling</option>
                            <option value="investigating">Under undersøkelse</option>
                            <option value="pending">Venter på informasjon</option>
                            <option value="resolved">Løst</option>
                            <option value="closed" @if($report['status'] === 'Avsluttet') selected @endif>Avsluttet</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prioritet</label>
                        <select class="w-full px-3 py-2 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-0">
                            <option value="low" @if($report['prioritet'] === 'Lav') selected @endif>Lav</option>
                            <option value="medium" @if($report['prioritet'] === 'Medium') selected @endif>Medium</option>
                            <option value="high" @if($report['prioritet'] === 'Høy') selected @endif>Høy</option>
                            <option value="critical">Kritisk</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Behandler</label>
                        <select class="w-full px-3 py-2 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-0">
                            <option value="">Ikke tildelt</option>
                            <option value="admin" @if($report['behandler'] === 'Admin Adminsen') selected @endif>Admin Adminsen</option>
                            <option value="hr">HR Hrsen</option>
                            <option value="legal">Legal Legalsen</option>
                            <option value="security">Sikkerhet Sikkersen</option>
                        </select>
                    </div>

                    <button class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white px-4 py-2 rounded-lg hover:from-green-700 hover:to-green-800 transition-all duration-300" onclick="alert('Oppdatering kommer snart!')">
                        <i class="fas fa-save mr-2"></i>Oppdater Sak
                    </button>
                </div>
            </div>

            <!-- Case Information -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-info-circle text-indigo-600 mr-2"></i>Saksinformasjon
                </h3>
                
                <div class="space-y-4">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Referanse:</span>
                        <span class="text-sm font-medium text-gray-900">{{ $report['id'] }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Kategori:</span>
                        <span class="text-sm font-medium text-gray-900">{{ $report['kategori'] }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Mottatt:</span>
                        <span class="text-sm font-medium text-gray-900">{{ $report['dato'] }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Type:</span>
                        <span class="text-sm font-medium text-gray-900">
                            @if($report['anonymt'])
                                Anonymt
                            @else
                                Identifisert
                            @endif
                        </span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Behandler:</span>
                        <span class="text-sm font-medium text-gray-900">{{ $report['behandler'] ?? 'Ikke tildelt' }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Vedlegg:</span>
                        <span class="text-sm font-medium text-gray-900">{{ count($report['vedlegg'] ?? []) }} filer</span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-2xl shadow-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-tools text-red-600 mr-2"></i>Handlinger
                </h3>
                
                <div class="space-y-3">
                    <button class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-300 text-sm" onclick="alert('E-post funksjon kommer snart!')">
                        <i class="fas fa-envelope mr-2"></i>Send E-post
                    </button>
                    
                    <button class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors duration-300 text-sm" onclick="alert('Eksport funksjon kommer snart!')">
                        <i class="fas fa-download mr-2"></i>Eksporter Sak
                    </button>
                    
                    <button class="w-full bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700 transition-colors duration-300 text-sm" onclick="alert('Arkiver funksjon kommer snart!')">
                        <i class="fas fa-archive mr-2"></i>Arkiver
                    </button>
                    
                    <button class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors duration-300 text-sm confirm-action" onclick="alert('Slett funksjon kommer snart!')">
                        <i class="fas fa-trash mr-2"></i>Slett Sak
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection