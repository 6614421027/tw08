<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SpotifyController extends Controller
{
    public function index()
    {
        $songs = DB::table('spotify_most_streamed_2024')
            ->select(
                'track as song',
                'spotify_streams as streaming',
                'youtube_views as youtube',
                'tiktok_views as tiktok'
            )
            ->limit(10)
            ->get();

        // แยกข้อมูลไปใช้กับ Chart
        $labels = $songs->pluck('song');
        $spotifyData = $songs->pluck('streaming');
        $youtubeData = $songs->pluck('youtube');
        $tiktokData = $songs->pluck('tiktok');

        return view(
            'spotify.spotify_chart',
            compact('labels', 'spotifyData', 'youtubeData', 'tiktokData')
        );
    }
}
