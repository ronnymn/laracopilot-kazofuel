<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'total_reports' => 847,
            'resolved_cases' => 623,
            'response_time' => '2.3 dager',
            'anonymity_rate' => '98.7%'
        ];

        return view('welcome', compact('stats'));
    }

    public function report()
    {
        $categories = [
            'korrupsjon' => 'Korrupsjon og bestikkelser',
            'diskriminering' => 'Diskriminering og mobbing',
            'okonomi' => 'Økonomisk misligheter',
            'miljo' => 'Miljøbrudd og sikkerhet',
            'personvern' => 'Personvernbrudd',
            'arbeidsrett' => 'Arbeidsrettigheter',
            'annet' => 'Andre bekymringer'
        ];

        return view('report', compact('categories'));
    }

    public function submitReport(Request $request)
    {
        // Generate unique case ID
        $caseId = 'VAR-' . date('Y') . '-' . sprintf('%04d', rand(1000, 9999));
        
        // Simulate secure storage
        session()->flash('success', "Varselet ditt er mottatt. Referansenummer: {$caseId}");
        session()->flash('case_id', $caseId);
        
        return redirect()->route('report');
    }

    public function privacy()
    {
        return view('privacy');
    }

    public function contact()
    {
        $contact_info = [
            'phone' => '+47 22 00 00 00',
            'email' => 'varsling@bedrift.no',
            'address' => 'Storgata 1, 0155 Oslo',
            'hours' => 'Mandag-Fredag: 08:00-16:00'
        ];

        return view('contact', compact('contact_info'));
    }
}