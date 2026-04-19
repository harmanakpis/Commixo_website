@extends('layouts.admin')

@section('content')

<style>
.card-hover:hover {
    transform: translateY(-3px);
    transition: 0.2s;
}
.stat-card {
    border-radius: 12px;
    color: #fff;
}
.bg-blue { background: linear-gradient(45deg,#4facfe,#00f2fe); }
.bg-green { background: linear-gradient(45deg,#43e97b,#38f9d7); }
.bg-orange { background: linear-gradient(45deg,#fa709a,#fee140); }
.bg-dark { background: linear-gradient(45deg,#434343,#000); }
</style>

<div class="container-fluid">

    <h3 class="fw-bold mb-4">📊 Admin Dashboard</h3>

    <!-- 🔥 STATS -->
    <div class="row mb-4">

        <div class="col-md-3">
            <div class="card stat-card bg-blue p-3 text-center card-hover">
                <h6>Total Traffic</h6>
                <h2>{{ $totalTraffic }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card bg-green p-3 text-center card-hover">
                <h6>Mobile Users</h6>
                <h2>{{ $devices->where('device','Mobile')->sum('total') }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card bg-orange p-3 text-center card-hover">
                <h6>Desktop Users</h6>
                <h2>{{ $devices->where('device','Desktop')->sum('total') }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card stat-card bg-dark p-3 text-center card-hover">
                <h6>Top Country</h6>
                <h5>{{ $countries->first()->country ?? 'N/A' }}</h5>
            </div>
        </div>

    </div>

    <div class="row">

        <!-- 📈 Traffic Chart -->
        <div class="col-md-8">
            <div class="card shadow border-0 mb-4">
                <div class="card-body">
                    <h5>📈 Daily Traffic</h5>
                    <canvas id="trafficChart"></canvas>
                </div>
            </div>
        </div>

        <!-- 📱 Device Chart -->
        <div class="col-md-4">
            <div class="card shadow border-0 mb-4">
                <div class="card-body">
                    <h5>📱 Devices</h5>
                    <canvas id="deviceChart"></canvas>
                </div>
            </div>
        </div>

    </div>

    <div class="row">

        <!-- 🌍 Sources -->
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-body">
                    <h5>🌐 Traffic Sources</h5>
                    <canvas id="sourceChart"></canvas>
                </div>
            </div>
        </div>

        <!-- 🌎 Countries -->
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-body">
                    <h5>🌎 Top Countries</h5>
                    <canvas id="countryChart"></canvas>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Chart JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Traffic Chart
new Chart(document.getElementById('trafficChart'), {
    type: 'line',
    data: {
        labels: @json($chartData->pluck('date')),
        datasets: [{
            label: 'Daily Traffic',
            data: @json($chartData->pluck('total')),
            borderWidth: 2,
            fill: false
        }]
    }
});

// Device Chart
new Chart(document.getElementById('deviceChart'), {
    type: 'pie',
    data: {
        labels: @json($devices->pluck('device')),
        datasets: [{
            data: @json($devices->pluck('total'))
        }]
    }
});

// Source Chart
new Chart(document.getElementById('sourceChart'), {
    type: 'bar',
    data: {
        labels: @json($sources->pluck('source')),
        datasets: [{
            label: 'Sources',
            data: @json($sources->pluck('total')),
        }]
    }
});

// Country Chart
new Chart(document.getElementById('countryChart'), {
    type: 'bar',
    data: {
        labels: @json($countries->pluck('country')),
        datasets: [{
            label: 'Countries',
            data: @json($countries->pluck('total')),
        }]
    }
});
</script>

@endsection