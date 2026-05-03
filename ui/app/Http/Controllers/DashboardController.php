<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        $response1 = Http::get('http://api1:8001/api/domains');
        $network1Domains = $response1->successful() ? $response1->json() : [];

        $network1Domains = array_map(function ($domain) {
            $domain['network'] = 1;
            return $domain;
        }, $network1Domains);

        $response2 = Http::get('http://api2:8002/api/domains');
        $network2Domains = $response2->successful() ? $response2->json() : [];

        $network2Domains = array_map(function ($domain) {
            $domain['network'] = 2;
            return $domain;
        }, $network2Domains);

        $allDomains = array_merge($network1Domains, $network2Domains);

        return view('dashboard', compact('allDomains'));
    }

    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'content_text' => 'required|string',
            'domains' => 'required|array',
        ]);

        $userId = Auth::id();
        $contentText = $request->input('content_text');
        $selectedDomains = $request->input('domains');

        $errors = [];
        $successCount = 0;

        foreach ($selectedDomains as $domainInfo) {
            list($domainId, $networkId) = explode('_', $domainInfo);

            $apiUrl = $networkId == 1 ? 'http://api1:8001' : 'http://api2:8002';
            $endpoint = "{$apiUrl}/api/domains/{$domainId}/content";

            $response = Http::post($endpoint, [
                'user_id' => $userId,
                'content_text' => $contentText
            ]);

            if ($response->successful()) {
                $successCount++;
            } else {
                $errors[] = "Грешка при обновяване на домейн ID {$domainId} в мрежа {$networkId}";
            }
        }

        if (count($errors) > 0) {
            return redirect()->back()->with('error', "Успешно обновени: {$successCount}. Грешки:\n" . implode("\n", $errors));
        }

        return redirect()->back()->with('success', "Успешно обновени: {$successCount} домейна.");
    }
}
