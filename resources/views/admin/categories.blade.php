@extends('layouts.admin')

@section('title', 'Kategorier - Admin Panel')
@section('page-title', 'Kategorier')
@section('page-description', 'Administrer varselkategorier')

@section('content')
<div class="space-y-6">
    
    <!-- Categories Overview -->
    <div class="bg-white rounded-2xl shadow-xl p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-bold text-gray-900">Varselkategorier</h3>
            <button class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-4 py-2 rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300" onclick="alert('Ny kategori kommer snart!')">
                <i class="fas fa-plus mr-2"></i>Ny Kategori
            </button>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Antall Varsler</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Handlinger</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($categories as $category)
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-tag text-white"></i>
                                </div>
                                <span class="text-sm font-medium text-gray-900">{{ $category['navn'] }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm text-gray-600">{{ $category['antall'] }} varsler</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 text-xs font-medium rounded-full 
                                @if($category['aktiv']) bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif">
                                @if($category['aktiv']) Aktiv @else Inaktiv @endif
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex space-x-2">
                                <button class="text-blue-600 hover:text-blue-900" title="Rediger" onclick="alert('Rediger funksjon kommer snart!')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="text-green-600 hover:text-green-900" title="Statistikk" onclick="alert('Statistikk kommer snart!')">
                                    <i class="fas fa-chart-bar"></i>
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
    </div>

</div>
@endsection