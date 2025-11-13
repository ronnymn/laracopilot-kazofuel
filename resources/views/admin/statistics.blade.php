@extends('layouts.admin')

@section('title', 'Statistikk - Admin Panel')
@section('page-title', 'Statistikk og Rapporter')
@section('page-description', 'Detaljert analyse av varslingssystemet')

@section('content')
<div class="space-y-8">
    
    <!-- Time Period Selector -->
    <div class="bg-white rounded-2xl shadow-xl p-6">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
            <h3 class="text-xl font-bold text-gray-900">Statistikk Dashboard</h3>
            <div class="flex gap-4">
                <select class="px-4 py-2 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-0">
                    <option value="7">Siste 7 dager</option>
                    <option value="30" selected>Siste 30 dager</option>
                    <option value="90">Siste 90 dager</option>
                    <option value="365">Siste år</option>
                </select>
                <button class="bg-gradient-to-r from-green-600 to-green-700 text-white px-4 py-2 rounded-lg hover:from-green-700 hover:to-green-800 transition-all duration-300">
                    <i class="fas fa-download mr-2"></i>Eksporter
                </button>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Monthly Reports -->
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-chart-line text-blue-600 mr-3"></i>Månedlige Varsler
            </h3>
            <div class="h-80">
                <canvas id="monthlyReportsChart" width="400" height="320"></canvas>
            </div>
        </div>

        <!-- Category Distribution -->
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-chart-pie text-green-600 mr-3"></i>Kategorifordeling
            </h3>
            <div class="h-80">
                <canvas id="categoryChart" width="400" height="320"></canvas>
            </div>
        </div>

        <!-- Resolution Times -->
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-clock text-purple-600 mr-3"></i>Behandlingstider
            </h3>
            <div class="h-80">
                <canvas id="resolutionChart" width="400" height="320"></canvas>
            </div>
        </div>

        <!-- Status Overview -->
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                <i class="fas fa-tasks text-orange-600 mr-3"></i>Status Oversikt
            </h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 bg-blue-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-blue-500 rounded-full mr-3"></div>
                        <span class="text-gray-700">Nye varsler</span>
                    </div>
                    <span class="font-bold text-blue-600">23</span>
                </div>
                <div class="flex items-center justify-between p-4 bg-orange-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-orange-500 rounded-full mr-3"></div>
                        <span class="text-gray-700">Under behandling</span>
                    </div>
                    <span class="font-bold text-orange-600">45</span>
                </div>
                <div class="flex items-center justify-between p-4 bg-green-50 rounded-lg">
                    <div class="flex items-center">
                        <div class="w-4 h-4 bg-green-500 rounded-full mr-3"></div>
                        <span class="text-gray-700">Avsluttede</span>
                    </div>
                    <span class="font-bold text-green-600">167</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Response Times -->
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <h4 class="font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-tachometer-alt text-blue-600 mr-2"></i>Responstider
            </h4>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Gjennomsnitt:</span>
                    <span class="font-medium text-gray-900">2.3 dager</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Median:</span>
                    <span class="font-medium text-gray-900">1.8 dager</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Raskeste:</span>
                    <span class="font-medium text-green-600">4 timer</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Tregeste:</span>
                    <span class="font-medium text-red-600">12 dager</span>
                </div>
            </div>
        </div>

        <!-- User Engagement -->
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <h4 class="font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-users text-green-600 mr-2"></i>Brukerengasjement
            </h4>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Anonyme varsler:</span>
                    <span class="font-medium text-gray-900">94%</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Gjentatte varslere:</span>
                    <span class="font-medium text-gray-900">12%</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Med vedlegg:</span>
                    <span class="font-medium text-gray-900">67%</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Oppfølgingskontakt:</span>
                    <span class="font-medium text-gray-900">23%</span>
                </div>
            </div>
        </div>

        <!-- System Performance -->
        <div class="bg-white rounded-2xl shadow-xl p-6">
            <h4 class="font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-server text-purple-600 mr-2"></i>Systemytelse
            </h4>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Oppetid:</span>
                    <span class="font-medium text-green-600">99.9%</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Gjennomsnittlig responstid:</span>
                    <span class="font-medium text-gray-900">245ms</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Feilrate:</span>
                    <span class="font-medium text-green-600">0.01%</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-gray-600">Sikkerhetshendelser:</span>
                    <span class="font-medium text-green-600">0</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Trends and Insights -->
    <div class="bg-white rounded-2xl shadow-xl p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
            <i class="fas fa-lightbulb text-yellow-600 mr-3"></i>Trender og Innsikter
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <div class="p-4 bg-green-50 border-l-4 border-green-500 rounded-r-lg">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-arrow-up text-green-600 mr-2"></i>
                        <h4 class="font-medium text-green-800">Positiv Trend</h4>
                    </div>
                    <p class="text-sm text-green-700">Behandlingstiden har blitt redusert med 15% siste måned.</p>
                </div>
                
                <div class="p-4 bg-blue-50 border-l-4 border-blue-500 rounded-r-lg">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                        <h4 class="font-medium text-blue-800">Observasjon</h4>
                    </div>
                    <p class="text-sm text-blue-700">Korrupsjonsvarsler utgjør 35% av alle innkommende saker.</p>
                </div>
            </div>
            
            <div class="space-y-4">
                <div class="p-4 bg-orange-50 border-l-4 border-orange-500 rounded-r-lg">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-exclamation-triangle text-orange-600 mr-2"></i>
                        <h4 class="font-medium text-orange-800">Oppmerksomhet</h4>
                    </div>
                    <p class="text-sm text-orange-700">8 kritiske saker venter på behandling og bør prioriteres.</p>
                </div>
                
                <div class="p-4 bg-purple-50 border-l-4 border-purple-500 rounded-r-lg">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-chart-line text-purple-600 mr-2"></i>
                        <h4 class="font-medium text-purple-800">Prognose</h4>
                    </div>
                    <p class="text-sm text-purple-700">Forventet økning på 20% i varsler neste kvartal.</p>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
// Monthly Reports Chart
const monthlyCtx = document.getElementById('monthlyReportsChart').getContext('2d');
new Chart(monthlyCtx, {
    type: 'bar',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mai', 'Jun', 'Jul', 'Aug', 'Sep', 'Okt', 'Nov', 'Des'],
        datasets: [{
            label: 'Antall varsler',
            data: @json(array_values($stats['monthly_reports'])),
            backgroundColor: 'rgba(59, 130, 246, 0.8)',
            borderColor: 'rgb(59, 130, 246)',
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)'
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});

// Category Distribution Chart
const categoryCtx = document.getElementById('categoryChart').getContext('2d');
new Chart(categoryCtx, {
    type: 'doughnut',
    data: {
        labels: @json(array_keys($stats['category_distribution'])),
        datasets: [{
            data: @json(array_values($stats['category_distribution'])),
            backgroundColor: [
                'rgba(239, 68, 68, 0.8)',
                'rgba(59, 130, 246, 0.8)',
                'rgba(34, 197, 94, 0.8)',
                'rgba(168, 85, 247, 0.8)',
                'rgba(249, 115, 22, 0.8)',
                'rgba(20, 184, 166, 0.8)'
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 15,
                    usePointStyle: true
                }
            }
        }
    }
});

// Resolution Times Chart
const resolutionCtx = document.getElementById('resolutionChart').getContext('2d');
new Chart(resolutionCtx, {
    type: 'bar',
    data: {
        labels: @json(array_keys($stats['resolution_times'])),
        datasets: [{
            label: 'Antall saker',
            data: @json(array_values($stats['resolution_times'])),
            backgroundColor: 'rgba(168, 85, 247, 0.8)',
            borderColor: 'rgb(168, 85, 247)',
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)'
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});
</script>
@endsection