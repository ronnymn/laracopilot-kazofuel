@extends('layouts.admin')

@section('title', 'Brukere - Admin Panel')
@section('page-title', 'Brukeradministrasjon')
@section('page-description', 'Administrer systembrukere og tilganger')

@section('content')
<div class="space-y-6">
    
    <!-- Users Table -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-gray-900">Systembrukere ({{ count($users) }})</h3>
                <button class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-4 py-2 rounded-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300" onclick="alert('Ny bruker kommer snart!')">
                    <i class="fas fa-user-plus mr-2"></i>Ny Bruker
                </button>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bruker</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">E-post</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rolle</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Handlinger</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($users as $user)
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center mr-4">
                                    <span class="text-white font-medium">{{ substr($user['navn'], 0, 2) }}</span>
                                </div>
                                <span class="text-sm font-medium text-gray-900">{{ $user['navn'] }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm text-gray-600">{{ $user['epost'] }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 text-xs font-medium rounded-full 
                                @if($user['rolle'] === 'Administrator') bg-red-100 text-red-800
                                @elseif($user['rolle'] === 'Leder') bg-blue-100 text-blue-800
                                @else bg-green-100 text-green-800
                                @endif">
                                {{ $user['rolle'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 text-xs font-medium rounded-full 
                                @if($user['aktiv']) bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif">
                                @if($user['aktiv']) Aktiv @else Inaktiv @endif
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex space-x-2">
                                <button class="text-blue-600 hover:text-blue-900" title="Rediger" onclick="alert('Rediger funksjon kommer snart!')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="text-green-600 hover:text-green-900" title="Tilganger" onclick="alert('Tilganger kommer snart!')">
                                    <i class="fas fa-key"></i>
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