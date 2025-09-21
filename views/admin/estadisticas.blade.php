<!-- @extends('admin.dashboard')

@section('dashboard-section')
    <div class="section-title">Estadísticas Generales</div>
    <div class="stats-boxes">
        <div class="stat-box">Usuarios totales: <span class="stat-number">{{ $stats['total'] }}</span></div>
        <div class="stat-box">Usuarios activos: <span class="stat-number">{{ $stats['activos'] }}</span></div>
        <div class="stat-box">Administradores: <span class="stat-number">{{ $stats['admins'] }}</span></div>
        <div class="stat-box">Desarrolladores: <span class="stat-number">{{ $stats['devs'] }}</span></div>
        <div class="stat-box">Promedio de racha activa: <span class="stat-highlight">{{ $stats['promedio_racha'] }} días</span></div>
    </div>
    <div class="chart-container" style="background:#fffbea; border-radius:16px; padding:24px;">
        {{-- Aquí puedes insertar un gráfico usando Chart.js u otra librería --}}
        <canvas id="estadisticasChart"></canvas>
    </div>
    @section('extra-head')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var ctx = document.getElementById('estadisticasChart').getContext('2d');
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: {!! json_encode($stats['chart_labels']) !!},
                        datasets: [{
                            data: {!! json_encode($stats['chart_data']) !!},
                            backgroundColor: ['#ffce1a', '#ff4d4d']
                        }]
                    }
                });
            });
        </script>
    @endsection
@endsection -->

<!DOCTYPE html>
<html>
<head>
    <title>Estadísticas</title>
</head>
<body>
    <h1>Estadísticas</h1>
    <p>Total usuarios: {{ $stats['total'] }}</p>
    <p>Usuarios activos: {{ $stats['activos'] }}</p>
    <p>Admins: {{ $stats['admins'] }}</p>
    <p>Desarrolladores: {{ $stats['devs'] }}</p>
    <p>Promedio racha activa: {{ $stats['promedio_racha'] }}</p>
</body>
</html>