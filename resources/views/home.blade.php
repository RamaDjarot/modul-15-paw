@extends('layouts.app')

@section('content')
    @include('default')
    <div class="container mt-4 mb-5">
        <div class="row">
            <div class="col-md-8 mb-4">
                <div class="border rounded-3 p-3 bg-white h-100">
                    <h5>Jumlah Karyawan per Posisi</h5>
                    <canvas id="employeeChart"></canvas>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="border rounded-3 p-3 bg-white h-100">
                    <h5>Jumlah Karyawan per Kelompok Umur</h5>
                    <canvas id="ageChart"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script type="module">
    document.addEventListener('DOMContentLoaded', function () {
        fetch('/chart-data')
            .then(response => response.json())
            .then(data => {
                // 1. Bar Chart: Jumlah Karyawan per Posisi
                const ctxPosition = document.getElementById('positionChart');
                if (ctxPosition) {
                    new Chart(ctxPosition, {
                        type: 'bar',
                        data: {
                            labels: data.positions.labels,
                            datasets: [{
                                label: 'Jumlah Karyawan',
                                data: data.positions.counts,
                                backgroundColor: [
                                    'rgba(54, 162, 235, 0.7)',
                                    'rgba(255, 99, 132, 0.7)',
                                    'rgba(255, 206, 86, 0.7)',
                                    'rgba(75, 192, 192, 0.7)'
                                ],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: { beginAtZero: true }
                            }
                        }
                    });
                }

                // 2. Doughnut Chart: Jumlah Karyawan per Kelompok Umur
                const ctxAge = document.getElementById('ageChart');
                if (ctxAge) {
                    new Chart(ctxAge, {
                        type: 'doughnut',
                        data: {
                            labels: data.ages.labels,
                            datasets: [{
                                label: 'Jumlah Karyawan',
                                data: data.ages.counts,
                                backgroundColor: [
                                    'rgba(54, 162, 235, 0.8)',
                                    'rgba(255, 206, 86, 0.8)',
                                    'rgba(75, 192, 192, 0.8)'
                                ],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true
                        }
                    });
                }
            })
            .catch(error => console.error('Gagal ngambil data chart:', error));
    });
</script>
@endpush
