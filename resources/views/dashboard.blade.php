@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-blue-50 p-4 rounded-xl">
            <p class="text-sm text-gray-500">Total Transaksi</p>
            <p class="text-2xl font-bold text-blue-600">
                {{ $transactions->sum() }}
            </p>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border">
        <h3 class="font-semibold text-gray-700 mb-4">Grafik Transaksi Bulanan</h3>
        <canvas id="chart"></canvas>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        new Chart(document.getElementById('chart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($transactions->keys()) !!},
                datasets: [{
                    label: 'Jumlah Transaksi',
                    data: {!! json_encode($transactions->values()) !!},
                }]
            }
        });
    </script>
@endsection
