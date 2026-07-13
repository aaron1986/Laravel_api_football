<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class apiController extends Controller
{


public function footballApi()
{
    $response = Http::get('https://sportscore.com/api/widget/team/?sport=football&slug=dundee-united&limit=50');

    $data = $response->json();

    $team = $data['team'];

    $fixtures = collect($data['matches'])->map(function ($match) {
        return [
            'home' => $match['home'],
            'away' => $match['away'],
            'home_logo' => $match['home_logo'],
            'away_logo' => $match['away_logo'],
            'home_score' => $match['home_score'],
            'away_score' => $match['away_score'],
            'status' => $match['status_text'],
            'competition' => $match['competition'],
            'competition_logo' => $match['competition_logo'],
            'time' => Carbon::parse($match['time'])->format('d M Y H:i'),
        ];
    });

    return view('partials.football', compact('team', 'fixtures'));
}
}
