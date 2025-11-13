<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - SikkerVarsling')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gradient-to-br from-slate-50 to-gray-100 min-h-screen">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-gradient-to-b from-slate-800 to-slate-900 text-white shadow-2xl">
            <div class="p-6">
                <div class="flex items-center space-x-3 mb-8">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-shield-alt text-white"></i>
                    </div>
                    <span class="font-bold text-xl">Admin Panel</span>
                </div>
                
                <nav class="space-y-2">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 p-3 rounded-lg bg-gradient-to-r from-blue-600 to-blue-700 text-white shadow-lg">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.reports') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-slate-700 transition-all duration-300">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>Varsler</span>
                    </a>
                    <a href="{{ route('admin.categories') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-slate-700 transition-all duration-300">
                        <i class="fas fa-tags"></i>
                        <span>Kategorier</span>
                    </a>
                    <a href="{{ route('admin.statistics') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-slate-700 transition-all duration-300">
                        <i class="fas fa-chart-bar"></i>
                        <span>Statistikk</span>
                    </a>
                    <a href="{{ route('admin.users') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-slate-700 transition-all duration-300">
                        <i class="fas fa-users"></i>
                        <span>Brukere</span>
                    </a>
                    <a href="{{ route('admin.logs') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-slate-700 transition-all duration-300">
                        <i class="fas fa-file-alt"></i>
                        <span>Logger</span>
                    </a>
                    <a href="{{ route('admin.settings') }}" class="flex items-center space-x-3 p-3 rounded-lg hover:bg-slate-700 transition-all duration-300">
                        <i class="fas fa-cog"></i>
                        <span>Innstillinger</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Top Bar -->
            <header class="bg-white shadow-lg border-b border-gray-200">
                <div class="flex justify-between items-center px-6 py-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">@yield('page-title', 'Dashboard')</h1>
                        <p class="text-gray-600 text-sm">@yield('page-description', 'Administrer varslingssystemet')</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('home') }}" class="bg-gradient-to-r from-gray-600 to-gray-700 text-white px-4 py-2 rounded-lg hover:from-gray-700 hover:to-gray-800 transition-all duration-300 shadow-md">
                            <i class="fas fa-external-link-alt mr-2"></i>Tilbake til Nettside
                        </a>
                        <div class="flex items-center space-x-3">
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-900">{{ session('admin_user.name', 'Administrator') }}</p>
                                <p class="text-xs text-gray-500">{{ session('admin_user.role', 'Admin') }}</p>
                            </div>
                            <form method="POST" action="{{ route('admin.logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="bg-gradient-to-r from-red-500 to-red-600 text-white px-4 py-2 rounded-lg hover:from-red-600 hover:to-red-700 transition-all duration-300 shadow-md">
                                    <i class="fas fa-sign-out-alt"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-6 overflow-y-auto">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Auto-refresh dashboard every 30 seconds
        if (window.location.pathname.includes('/admin/dashboard')) {
            setInterval(function() {
                location.reload();
            }, 30000);
        }

        // Confirm actions
        $('.confirm-action').click(function(e) {
            if (!confirm('Er du sikker på at du vil utføre denne handlingen?')) {
                e.preventDefault();
            }
        });

        // Status update functionality
        $('.status-update').change(function() {
            var reportId = $(this).data('report-id');
            var newStatus = $(this).val();
            
            $.post('/admin/varsler/' + reportId + '/status', {
                status: newStatus,
                _token: '{{ csrf_token() }}'
            }, function(response) {
                if (response.success) {
                    alert('Status oppdatert!');
                }
            });
        });
    </script>
</body>
</html>