@extends('../layouts.app')

@section('content')
<div class="container mx-auto">
    <h1 class="text-xl font-bold mb-4">
        Top 10 Most Streamed Songs (2024)
    </h1>

    <canvas id="myChart" height="200"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script type="text/javascript">
    const labels = {{ Js::from($labels) }};
    const spotifyData = {{ Js::from($spotifyData) }};
    const youtubeData = {{ Js::from($youtubeData) }};
    const tiktokData = {{ Js::from($tiktokData) }};

    const data = {
        labels: labels,
        datasets: [
            {
                label: 'Spotify Streams',
                data: spotifyData,
                backgroundColor: 'rgba(29, 185, 84, 0.6)',
            },
            {
                label: 'YouTube Views',
                data: youtubeData,
                backgroundColor: 'rgba(255, 0, 0, 0.6)',
            },
            {
                label: 'TikTok Views',
                data: tiktokData,
                backgroundColor: 'rgba(0, 0, 0, 0.6)',
            }
        ]
    };

    const config = {
        type: 'bar',
        data: data,
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    };

    new Chart(
        document.getElementById('myChart'),
        config
    );
</script>
@endsection
