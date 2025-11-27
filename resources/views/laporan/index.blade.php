{{-- resources/views/laporan/index.blade.php --}}
@extends('layout.app')

@section('title', 'Laporan')

@section('content')

    <style>
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 1000px;
            margin: auto;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        h2 {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            margin-top: 20px;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }

        .row {
            display: flex;
            gap: 20px;
        }

        .row .col {
            flex: 1;
        }

        button {
            padding: 10px 20px;
            background: #333;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 15px;
        }

        button:hover {
            opacity: 0.9;
        }

        .btn-add {
            margin-top: 20px;
            background-color: #22262f;
        }

        .btn-submit {
            width: 100%;
            margin-top: 40px;
            padding: 15px;
            font-size: 16px;
            background-color: #22262f;
        }
    </style>

<div class="mb-6">
    <h1 class="text-2xl font-bold">Laporan</h1>
</div>

<div class="card bg-white rounded-lg shadow" style="max-width: 100%;">
    <!-- TANGGAL -->
    <label>BULAN AWAL</label>

    <div class="row">
        <input type="month" id="startMonth" style="margin-left: 12px;height: 40px; width: 280px;">

        <div class="col" style="margin-top: -50px;">
            <label>BULAN AKHIR</label>
            <input type="month" id="endMonth" style="height: 40px; width: 280px;">
        </div>
    </div>

    <div style="display: flex; gap: 10px;">
        <button id="downloadBtn" style="margin-top: 15px; height: 40px; width: 140px; font-size: 14px; padding:0;">Download Chart</button>
        <button id="filterBtn" style="margin-top: 15px; height: 40px; width: 140px; font-size: 14px; padding:0;">Filter Data</button>
    </div>

</div><br>

<!-- Modal for chart selection -->
<div id="downloadModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center;">
    <div style="background: white; padding: 30px; border-radius: 10px; max-width: 400px; width: 90%;">
        <h3 style="margin-bottom: 20px; font-size: 18px; font-weight: bold;">Pilih Chart untuk Download</h3>

        <button id="downloadLeft" style="width: 100%; margin-bottom: 10px; background: #22262f; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px;">
            📈 Peminjaman per Bulan (Line Chart)
        </button>

        <button id="downloadRight" style="width: 100%; margin-bottom: 10px; background: #22262f; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px;">
            📊 Top Peminjam (Bar Chart)
        </button>

        <button id="downloadBoth" style="width: 100%; margin-bottom: 20px; background: #4CAF50; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px;">
            📥 Download Kedua Chart
        </button>

        <button id="closeModal" style="width: 100%; background: #999; color: white; padding: 10px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px;">
            Batal
        </button>
    </div>
</div>
<br>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <!-- Card kiri -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-semibold mb-4">Peminjaman per Bulan</h2>
        <canvas id="chartLeft" height="140"></canvas>
    </div>

    <!-- Card kanan -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h2 class="text-xl font-semibold mb-4">Karyawan Terbanyak Meminjam-Meminta</h2>
        <canvas id="chartRight" height="140"></canvas>
    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Data from Laravel backend - with fallback
    @php
        $defaultData = [
            'months' => [],
            'peminjaman' => [],
            'topPeminjam' => [
                'labels' => [],
                'data' => []
            ]
        ];
    @endphp

    const chartData = {!! json_encode($chartData ?? $defaultData) !!};

    // Debug: Check what data we received
    console.log('Chart Data:', chartData);
    console.log('Months:', chartData.months);
    console.log('Peminjaman:', chartData.peminjaman);
    console.log('Top Peminjam:', chartData.topPeminjam);

    let chartLeft, chartRight;

    // Initialize charts
    function initCharts(labels, peminjamanData, topPeminjamData) {
        const leftCtx = document.getElementById('chartLeft').getContext('2d');
        const rightCtx = document.getElementById('chartRight').getContext('2d');

        // Destroy existing charts if they exist
        if (chartLeft) chartLeft.destroy();
        if (chartRight) chartRight.destroy();

        // Bar chart for peminjaman per bulan
        chartLeft = new Chart(leftCtx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Peminjaman',
                    data: peminjamanData,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Horizontal Bar chart for Top Peminjam
        chartRight = new Chart(rightCtx, {
            type: 'bar',
            data: {
                labels: topPeminjamData.labels,
                datasets: [{
                    label: 'Jumlah Peminjaman',
                    data: topPeminjamData.data,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.6)',
                        'rgba(54, 162, 235, 0.6)',
                        'rgba(255, 206, 86, 0.6)',
                        'rgba(75, 192, 192, 0.6)',
                        'rgba(153, 102, 255, 0.6)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                indexAxis: 'x', // Horizontal bar
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }

    // Initialize with full data
    initCharts(chartData.months, chartData.peminjaman, chartData.topPeminjam);

    // Filter functionality
    document.getElementById('filterBtn').addEventListener('click', function() {
        const startMonth = document.getElementById('startMonth').value;
        const endMonth = document.getElementById('endMonth').value;

        if (!startMonth || !endMonth) {
            alert('Silakan pilih bulan awal dan bulan akhir');
            return;
        }

        const startDate = new Date(startMonth + '-01');
        const endDate = new Date(endMonth + '-01');

        if (startDate > endDate) {
            alert('Bulan awal harus sebelum bulan akhir');
            return;
        }

        // Show loading indicator
        console.log('Sending request with:', { start_month: startMonth, end_month: endMonth });

        fetch('/laporan/filter', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                start_month: startMonth,
                end_month: endMonth
            })
        })
        .then(response => response.json())
        .then(data => {
            console.log('Received data:', data);

            // Cek kalau ada error
            if (data.error) {
                alert('Error: ' + data.message + '\nFile: ' + data.file + '\nLine: ' + data.line);
                return;
            }

            initCharts(data.months, data.peminjaman, data.topPeminjam);
        })
        .catch(error => {
            console.error('Error details:', error);
            alert('Terjadi kesalahan saat memfilter data: ' + error.message);
        });
    });

    // Set default values to current month range (last 6 months)
    const today = new Date();
    const currentYear = today.getFullYear();
    const currentMonth = today.getMonth();

    const sixMonthsAgo = new Date(currentYear, currentMonth - 5, 1);
    const startMonthValue = sixMonthsAgo.toISOString().slice(0, 7);
    const endMonthValue = today.toISOString().slice(0, 7);

    document.getElementById('startMonth').value = startMonthValue;
    document.getElementById('endMonth').value = endMonthValue;

    // Download functionality
    const modal = document.getElementById('downloadModal');
    const downloadBtn = document.getElementById('downloadBtn');
    const closeModal = document.getElementById('closeModal');
    const downloadLeft = document.getElementById('downloadLeft');
    const downloadRight = document.getElementById('downloadRight');
    const downloadBoth = document.getElementById('downloadBoth');

    // Show modal when download button is clicked
    downloadBtn.addEventListener('click', function(e) {
        e.preventDefault();
        modal.style.display = 'flex';
    });

    // Close modal
    closeModal.addEventListener('click', function() {
        modal.style.display = 'none';
    });

    // Close modal when clicking outside
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });

    // Function to download chart as image
    function downloadChart(chart, filename) {
        const url = chart.toBase64Image();
        const link = document.createElement('a');
        link.download = filename;
        link.href = url;
        link.click();
    }

    // Download left chart
    downloadLeft.addEventListener('click', function() {
        downloadChart(chartLeft, 'Peminjaman_per_Bulan.png');
        modal.style.display = 'none';
    });

    // Download right chart
    downloadRight.addEventListener('click', function() {
        downloadChart(chartRight, 'Top_Peminjam.png');
        modal.style.display = 'none';
    });

    // Download both charts
    downloadBoth.addEventListener('click', function() {
        downloadChart(chartLeft, 'Peminjaman_per_Bulan.png');
        setTimeout(function() {
            downloadChart(chartRight, 'Top_Peminjam.png');
        }, 500);
        modal.style.display = 'none';
    });
</script>

@endsection
