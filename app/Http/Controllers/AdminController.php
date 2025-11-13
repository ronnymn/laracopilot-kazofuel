<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        // Check admin authentication
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
    }

    public function dashboard()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $stats = [
            'nye_varsler' => 23,
            'under_behandling' => 45,
            'avsluttede_saker' => 167,
            'kritiske_saker' => 8,
            'gjennomsnitt_behandlingstid' => '2.3 dager',
            'anonyme_varsler' => '94%'
        ];

        $recent_reports = [
            [
                'id' => 'VAR-2024-0847',
                'kategori' => 'Korrupsjon',
                'dato' => '2024-01-15',
                'status' => 'Ny',
                'prioritet' => 'Høy',
                'anonymt' => true
            ],
            [
                'id' => 'VAR-2024-0846',
                'kategori' => 'Diskriminering',
                'dato' => '2024-01-14',
                'status' => 'Under behandling',
                'prioritet' => 'Medium',
                'anonymt' => false
            ],
            [
                'id' => 'VAR-2024-0845',
                'kategori' => 'Miljøbrudd',
                'dato' => '2024-01-13',
                'status' => 'Avsluttet',
                'prioritet' => 'Lav',
                'anonymt' => true
            ]
        ];

        return view('admin.dashboard', compact('stats', 'recent_reports'));
    }

    public function reports()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $reports = [
            [
                'id' => 'VAR-2024-0847',
                'kategori' => 'Korrupsjon',
                'dato' => '2024-01-15 14:30',
                'status' => 'Ny',
                'prioritet' => 'Høy',
                'anonymt' => true,
                'beskrivelse' => 'Bekymring for uregelmessigheter i anskaffelsesprosess...',
                'behandler' => null
            ],
            [
                'id' => 'VAR-2024-0846',
                'kategori' => 'Diskriminering',
                'dato' => '2024-01-14 09:15',
                'status' => 'Under behandling',
                'prioritet' => 'Medium',
                'anonymt' => false,
                'beskrivelse' => 'Opplevd diskriminering på arbeidsplassen...',
                'behandler' => 'HR-ansvarlig'
            ],
            [
                'id' => 'VAR-2024-0845',
                'kategori' => 'Miljøbrudd',
                'dato' => '2024-01-13 16:45',
                'status' => 'Avsluttet',
                'prioritet' => 'Lav',
                'anonymt' => true,
                'beskrivelse' => 'Observert feil håndtering av avfall...',
                'behandler' => 'Miljøansvarlig'
            ]
        ];

        return view('admin.reports', compact('reports'));
    }

    public function viewReport($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $report = [
            'id' => $id,
            'kategori' => 'Korrupsjon',
            'dato' => '2024-01-15 14:30:25',
            'status' => 'Under behandling',
            'prioritet' => 'Høy',
            'anonymt' => true,
            'beskrivelse' => 'Jeg har observert at det foregår uregelmessigheter i anskaffelsesprosessen for IT-utstyr. Det ser ut til at visse leverandører får fordelaktig behandling uten at dette er begrunnet i kvalitet eller pris.',
            'vedlegg' => ['dokument1.pdf', 'bilde1.jpg'],
            'behandler' => 'Admin Adminsen',
            'notater' => [
                ['dato' => '2024-01-15 15:00', 'bruker' => 'Admin Adminsen', 'notat' => 'Sak tildelt for videre undersøkelse'],
                ['dato' => '2024-01-16 10:30', 'bruker' => 'Admin Adminsen', 'notat' => 'Kontaktet innkjøpsavdelingen for informasjon']
            ]
        ];

        return view('admin.report-view', compact('report'));
    }

    public function updateStatus(Request $request, $id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        // Simulate status update
        return response()->json(['success' => true, 'message' => 'Status oppdatert']);
    }

    public function categories()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $categories = [
            ['navn' => 'Korrupsjon', 'antall' => 45, 'aktiv' => true],
            ['navn' => 'Diskriminering', 'antall' => 32, 'aktiv' => true],
            ['navn' => 'Økonomisk misligheter', 'antall' => 28, 'aktiv' => true],
            ['navn' => 'Miljøbrudd', 'antall' => 19, 'aktiv' => true],
            ['navn' => 'Personvernbrudd', 'antall' => 15, 'aktiv' => true],
            ['navn' => 'Arbeidsrettigheter', 'antall' => 23, 'aktiv' => true]
        ];

        return view('admin.categories', compact('categories'));
    }

    public function statistics()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $stats = [
            'monthly_reports' => [
                'Januar' => 23, 'Februar' => 19, 'Mars' => 31, 'April' => 28,
                'Mai' => 35, 'Juni' => 22, 'Juli' => 18, 'August' => 29,
                'September' => 33, 'Oktober' => 27, 'November' => 24, 'Desember' => 21
            ],
            'category_distribution' => [
                'Korrupsjon' => 35, 'Diskriminering' => 28, 'Økonomi' => 22,
                'Miljø' => 15, 'Personvern' => 12, 'Arbeidsrett' => 18
            ],
            'resolution_times' => [
                '-1 dag' => 15, '2-3 dager' => 45, '4-7 dager' => 35,
                '1-2 uker' => 25, '2-4 uker' => 12, 'Over 1 måned' => 8
            ]
        ];

        return view('admin.statistics', compact('stats'));
    }

    public function settings()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        return view('admin.settings');
    }

    public function users()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $users = [
            ['navn' => 'Admin Adminsen', 'epost' => 'admin@bedrift.no', 'rolle' => 'Administrator', 'aktiv' => true],
            ['navn' => 'Leder Ledersen', 'epost' => 'leder@bedrift.no', 'rolle' => 'Leder', 'aktiv' => true],
            ['navn' => 'HR Hrsen', 'epost' => 'hr@bedrift.no', 'rolle' => 'HR', 'aktiv' => true]
        ];

        return view('admin.users', compact('users'));
    }

    public function logs()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $logs = [
            ['dato' => '2024-01-15 14:30', 'bruker' => 'admin@bedrift.no', 'handling' => 'Nytt varsel mottatt', 'ip' => '192.168.1.100'],
            ['dato' => '2024-01-15 14:25', 'bruker' => 'leder@bedrift.no', 'handling' => 'Status oppdatert på VAR-2024-0846', 'ip' => '192.168.1.101'],
            ['dato' => '2024-01-15 14:20', 'bruker' => 'hr@bedrift.no', 'handling' => 'Logget inn', 'ip' => '192.168.1.102']
        ];

        return view('admin.logs', compact('logs'));
    }
}