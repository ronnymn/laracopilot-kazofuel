@extends('layouts.admin')

@section('title', 'Varsler - Admin Panel')
@section('page-title', 'Varsler')
@section('page-description', 'Administrer alle innkomne varsler')

@section('content')
<div class="space-y-6">
    
    <!-- Filters and Search -->
    <div class="bg-white rounded-2xl shadow-xl p-6">
        <div class="flex flex-col lg:flex-row gap-4 items-center justify-between">
            <div class="flex flex-col sm:flex-row gap-4">
                <div>
                    <select class="px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-0">
                        <option value="">Alle Statuser</option>
                        <option value="new">Nye</option>
                        <option value="processing">Under behandling</option>
                        <option value="closed">Avsluttede</option>
                    </select>
                </div>
                <div>
                    <select class="px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-0">
                        <option value="">Alle Kategorier</option>
                        <option value="corruption">Korrupsjon</option>
                        <option value="discrimination">Diskriminering</option>
                        <option value="financial">Økonomi</option>
                        <option value="environment">Miljø</option>
                    </select>
                </div>
                <div>
                    <select class="px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-0">
                        <option value="">Alle Prioriteter</option>
                        <option value="high">Høy</option>
                        <option value="medium">Medium</option>
                        <option value="low">Lav</option>
                    </select>
                </div>
            </div>
            
            <div class="flex gap-4">
                <div class="relative">
                    <input 
                        type="text" 
                        placeholder="Søk i varsler..." 
                        class="pl-10 pr-4 py-2 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-0"
                    >
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
                <button class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-2 rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300 font-medium">
                    <i class="fas fa-filter mr-2"></i>Filtrer
                </button>
            </div>
        </div>
    </div>

    <!-- Reports Table -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-gray-900">Alle Varsler ({{ count($reports) }})</h3>
                <div class="flex space-x-2">
                    <button class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors duration-300 text-sm">
                        <i class="fas fa-download mr-2"></i>Eksporter
                    </button>
                </div>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" class="rounded border-gray-300">
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Referanse</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dato/Tid</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prioritet</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Behandler</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Handlinger</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($reports as $report)
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <input type="checkbox" class="rounded border-gray-300">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <span class="text-sm font-medium text-blue-600">{{ $report['id'] }}</span>
                                @if($report['anonymt'])
                                    <i class="fas fa-user-secret text-gray-400 ml-2" title="Anonymt varsel"></i>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm text-gray-900">{{ $report['kategori'] }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm text-gray-600">{{ $report['dato'] }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <select class="status-update text-xs px-3 py-1 rounded-full border-0 font-medium
                                @if($report['status'] === 'Ny') bg-blue-100 text-blue-800
                                @elseif($report['status'] === 'Under behandling') bg-orange-100 text-orange-800
                                @else bg-green-100 text-green-800
                                @endif" 
                                data-report-id="{{ $report['id'] }}">
                                <option value="new" @if($report['status'] === 'Ny') selected @endif>Ny</option>
                                <option value="processing" @if($report['status'] === 'Under behandling') selected @endif>Under behandling</option>
                                <option value="closed" @if($report['status'] === 'Avsluttet') selected @endif>Avsluttet</option>
                            </select>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 text-xs font-medium rounded-full
                                @if($report['prioritet'] === 'Høy') bg-red-100 text-red-800
                                @elseif($report['prioritet'] === 'Medium') bg-yellow-100 text-yellow-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ $report['prioritet'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-xs text-gray-500">
                                @if($report['anonymt'])
                                    <i class="fas fa-user-secret mr-1"></i>Anonymt
                                @else
                                    <i class="fas fa-user mr-1"></i>Identifisert
                                @endif
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm text-gray-600">{{ $report['behandler'] ?? 'Ikke tildelt' }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.reports.view', $report['id']) }}" class="text-blue-600 hover:text-blue-900" title="Se detaljer">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <button class="text-green-600 hover:text-green-900" title="Rediger" onclick="alert('Rediger funksjon kommer snart!')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="text-red-600 hover:text-red-900 confirm-action" title="Slett" onclick="alert('Slett funksjon kommer snart!')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-600">
                    Viser 1-{{ count($reports) }} av {{ count($reports) }} varsler
                </div>
                <div class="flex space-x-2">
                    <button class="px-4 py-2 text-sm text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50" disabled>
                        Forrige
                    </button>
                    <button class="px-4 py-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        1
                    </button>
                    <button class="px-4 py-2 text-sm text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50" disabled>
                        Neste
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Actions -->
    <div class="bg-white rounded-2xl shadow-xl p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Massehandlinger</h3>
        <div class="flex flex-wrap gap-4">
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-300" onclick="alert('Masseoppdatering kommer snart!')">
                <i class="fas fa-edit mr-2"></i>Oppdater Status
            </button>
            <button class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors duration-300" onclick="alert('Tilordning kommer snart!')">
                <i class="fas fa-user-plus mr-2"></i>Tilordne Behandler
            </button>
            <button class="bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700 transition-colors duration-300" onclick="alert('Eksport kommer snart!')">
                <i class="fas fa-download mr-2"></i>Eksporter Valgte
            </button>
            <button class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors duration-300 confirm-action" onclick="alert('Sletting kommer snart!')">
                <i class="fas fa-trash mr-2"></i>Slett Valgte
            </button>
        </div>
    </div>

</div>
@endsection