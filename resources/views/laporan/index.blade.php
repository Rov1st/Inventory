{{-- resources/views/laporan/index.blade.php --}}
@extends('layout.app')

@section('title', 'Laporan')

@section('content')

    <style>
        .card {
            background: white;
            border-radius: 10px;
            max-width: 1000px;
            margin: auto;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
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

        input,
        select,
        textarea {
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

        /* Button styling - lebih spesifik agar tidak kena navbar */
        .container-fluid .btn-asabri,
        #downloadModal > div > button,
        #downloadExcelModal > div > button {
            padding: 10px 20px;
            background: #333;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .container-fluid .btn-asabri:hover,
        #downloadModal > div > button:hover,
        #downloadExcelModal > div > button:hover {
            opacity: 0.9;
        }

        /* Chart Container */
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }
    </style>

    <div class="container-fluid px-4 py-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="text-3xl font-bold" style="color: #1f2937;">Laporan Barang Permintaan dan Peminjaman</h1>
                <p class="text-muted">Analisis dan statistik Barang Permintaan dan Peminjaman</p>
            </div>
            <div class="d-flex gap-2">
                <div style="display: flex; gap: 10px;">
                    <button id="downloadBtn" class="btn btn-asabri"
                        style="margin-top: 15px; height: 40px; width: 140px; font-size: 14px; padding:0;">
                        <i class="bi bi-download mr-1" style="font-size: 17px;"></i>
                        Chart PNG
                    </button>
                    <button id="downloadExcelBtn" class="btn btn-asabri"
                        style="margin-top: 15px; height: 40px; width: 140px; font-size: 14px; padding:0;">
                        <i class="bi bi-download mr-1" style="font-size: 17px;"></i>
                        Chart Excel
                    </button>
                </div>
            </div>
        </div>


        <div class="card bg-white rounded-lg"
            style="max-width: 100%; padding-left: 20px; padding-right: 20px; padding-bottom: 20px; border: 1px solid white;">

            <!-- TANGGAL -->
            <label>BULAN AWAL</label>

            <div class="row">
                <input type="month" id="startMonth" style="margin-left: 12px;height: 40px; width: 280px;">

                <div class="col" style="margin-top: -50px;">
                    <label>BULAN AKHIR</label>
                    <input type="month" id="endMonth" style="height: 40px; width: 280px;">
                </div>
            </div>

        </div><br>


        <!-- Modal for chart selection -->
        <div id="downloadModal"
            style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center;">
            <div style="background: white; padding: 30px; border-radius: 10px; max-width: 400px; width: 90%;">
                <h3 style="margin-bottom: 20px; font-size: 18px; font-weight: bold;">Download Chart format PNG</h3>

                <button id="downloadCenter"
                    style="width: 100%; margin-bottom: 10px; background: #22262f; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px;">
                    <i class="bi bi-bar-chart-line mr-1" style="font-size: 17px;"></i>
                    Top Barang Populer
                </button>

                <button id="downloadLeft"
                    style="width: 100%; margin-bottom: 10px; background: #22262f; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px;">
                    <i class="bi bi-graph-up mr-1" style="font-size: 17px;"></i>
                    Peminjaman per Bulan
                </button>

                <button id="downloadRight"
                    style="width: 100%; margin-bottom: 10px; background: #22262f; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px;">
                    <i class="bi bi-bar-chart-line mr-1" style="font-size: 17px;"></i>
                    Top Peminjam-Peminta
                </button>

                <button id="downloadAll"
                    style="width: 100%; margin-bottom: 20px; background: #4CAF50; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px;">
                    <i class="bi bi-file-earmark-bar-graph mr-1" style="font-size: 17px;"></i>
                    Download Semua Chart
                </button>

                <button id="closeModal"
                    style="width: 100%; background: #999; color: white; padding: 10px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px;">
                    Batal
                </button>
            </div>
        </div>

        <!-- Modal for chart excel selection -->
        <div id="downloadExcelModal"
            style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center;">
            <div style="background: white; padding: 30px; border-radius: 10px; max-width: 400px; width: 90%;">
                <h3 style="margin-bottom: 20px; font-size: 18px; font-weight: bold;">Download Chart format Excel</h3>

                <button id="downloadExcelCenter"
                    style="width: 100%; margin-bottom: 10px; background: #22262f; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px;">
                    <i class="bi bi-bar-chart-line mr-1" style="font-size: 17px;"></i>
                    Top Barang Populer
                </button>

                <button id="downloadExcelLeft"
                    style="width: 100%; margin-bottom: 10px; background: #22262f; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px;">
                    <i class="bi bi-graph-up mr-1" style="font-size: 17px;"></i>
                    Peminjaman per Bulan
                </button>

                <button id="downloadExcelRight"
                    style="width: 100%; margin-bottom: 10px; background: #22262f; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px;">
                    <i class="bi bi-bar-chart-line mr-1" style="font-size: 17px;"></i>
                    Top Peminjam-Peminta
                </button>

                <button id="downloadExcelAll"
                    style="width: 100%; margin-bottom: 20px; background: #4CAF50; color: white; padding: 12px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px;">
                    <i class="bi bi-file-earmark-bar-graph mr-1" style="font-size: 17px;"></i>
                    Download Semua Chart
                </button>

                <button id="closeExcelModal"
                    style="width: 100%; background: #999; color: white; padding: 10px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px;">
                    Batal
                </button>
            </div>
        </div>
        <br>

        <!-- Card tengah -->
        <div class="bg-white p-6 rounded-lg shadow" style="height: 400px;">
            <h2 class="text-xl font-semibold mb-4">Top Barang Populer</h2>
            <div class="chart-container">
                <canvas id="chartCenter"></canvas>
            </div>
        </div><br>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Card kiri -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-semibold mb-4">Peminjaman per Bulan</h2>
                <div class="chart-container">
                    <canvas id="chartLeft"></canvas>
                </div>
            </div>

            <!-- Card kanan -->
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-semibold mb-4">Karyawan Terbanyak Meminjam-Meminta</h2>
                <div class="chart-container">
                    <canvas id="chartRight"></canvas>
                </div>
            </div>

        </div>

    </div>


    <script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // WRAP EVERYTHING IN DOMContentLoaded
        document.addEventListener('DOMContentLoaded', function() {
            // Data from Laravel backend - with fallback
            @php
                $defaultData = [
                    'months' => [],
                    'peminjaman' => [],
                    'topPeminjam' => [
                        'labels' => [],
                        'data' => [],
                    ],
                    'topBarang' => [
                        'labels' => [],
                        'data' => [],
                    ],
                ];
            @endphp

            const chartData = {!! json_encode($chartData ?? $defaultData) !!};

            // Debug: Check what data we received
            console.log('Chart Data:', chartData);
            console.log('Months:', chartData.months);
            console.log('Peminjaman:', chartData.peminjaman);
            console.log('Top Peminjam:', chartData.topPeminjam);
            console.log('Top Barang:', chartData.topBarang);

            // Check if Chart.js is loaded
            if (typeof Chart === 'undefined') {
                console.error('Chart.js is not loaded!');
                alert('Error: Chart.js library tidak ter-load. Cek koneksi internet Anda.');
                return;
            }

            // Check if canvas elements exist
            const leftCanvas = document.getElementById('chartLeft');
            const rightCanvas = document.getElementById('chartRight');
            const centerCanvas = document.getElementById('chartCenter');

            if (!leftCanvas || !rightCanvas || !centerCanvas) {
                console.error('Canvas elements not found!');
                return;
            }

            console.log('Canvas elements found:', leftCanvas, rightCanvas, centerCanvas);

            let chartLeft, chartRight, chartCenter;

            // Initialize charts
            function initCharts(labels, peminjamanData, topPeminjamData, topBarangData) {
                console.log('Initializing charts with:', {labels, peminjamanData, topPeminjamData, topBarangData});

                const leftCtx = leftCanvas.getContext('2d');
                const rightCtx = rightCanvas.getContext('2d');
                const centerCtx = centerCanvas.getContext('2d');

                // Destroy existing charts if they exist
                if (chartLeft) {
                    chartLeft.destroy();
                    console.log('Destroyed existing left chart');
                }
                if (chartRight) {
                    chartRight.destroy();
                    console.log('Destroyed existing right chart');
                }
                if (chartCenter) {
                    chartCenter.destroy();
                    console.log('Destroyed existing center chart');
                }

                // Line chart for peminjaman per bulan
                chartLeft = new Chart(leftCtx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Jumlah Peminjaman',
                            data: peminjamanData,
                            backgroundColor: 'rgba(54, 162, 235, 0.2)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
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

                console.log('Left chart created');

                // Bar chart for Top Peminjam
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
                        maintainAspectRatio: false,
                        scales: {
                            y: {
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

                console.log('Right chart created');

                // Bar chart for Top Barang Populer
                chartCenter = new Chart(centerCtx, {
                    type: 'bar',
                    data: {
                        labels: topBarangData.labels,
                        datasets: [{
                            label: 'Jumlah Peminjaman Barang',
                            data: topBarangData.data,
                            backgroundColor: [
                                'rgba(75, 192, 192, 0.6)',
                                'rgba(255, 159, 64, 0.6)',
                                'rgba(153, 102, 255, 0.6)',
                                'rgba(255, 99, 132, 0.6)',
                                'rgba(54, 162, 235, 0.6)'
                            ],
                            borderColor: [
                                'rgba(75, 192, 192, 1)',
                                'rgba(255, 159, 64, 1)',
                                'rgba(153, 102, 255, 1)',
                                'rgba(255, 99, 132, 1)',
                                'rgba(54, 162, 235, 1)'
                            ],
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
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

                console.log('Center chart created');
            }


            // Set default values to current month range (last 6 months)
            const today = new Date();
            const currentYear = today.getFullYear();
            const currentMonth = today.getMonth();

            const sixMonthsAgo = new Date(currentYear, currentMonth - 5, 1);
            const startMonthValue = sixMonthsAgo.toISOString().slice(0, 7);
            const endMonthValue = today.toISOString().slice(0, 7);

            document.getElementById('startMonth').value = startMonthValue;
            document.getElementById('endMonth').value = endMonthValue;

            // Function to load chart data
            function loadChartData(startMonth, endMonth) {
                console.log('Loading chart with:', {
                    start_month: startMonth,
                    end_month: endMonth
                });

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

                        initCharts(data.months, data.peminjaman, data.topPeminjam, data.topBarang);
                    })
                    .catch(error => {
                        console.error('Error details:', error);
                        alert('Terjadi kesalahan saat memfilter data: ' + error.message);
                    });
            }

            // Auto-update chart when date changes
            document.getElementById('startMonth').addEventListener('change', function() {
                const startMonth = this.value;
                const endMonth = document.getElementById('endMonth').value;

                if (!startMonth || !endMonth) return;

                const startDate = new Date(startMonth + '-01');
                const endDate = new Date(endMonth + '-01');

                if (startDate > endDate) {
                    alert('Bulan awal harus sebelum bulan akhir');
                    return;
                }

                loadChartData(startMonth, endMonth);
            });

            document.getElementById('endMonth').addEventListener('change', function() {
                const startMonth = document.getElementById('startMonth').value;
                const endMonth = this.value;

                if (!startMonth || !endMonth) return;

                const startDate = new Date(startMonth + '-01');
                const endDate = new Date(endMonth + '-01');

                if (startDate > endDate) {
                    alert('Bulan awal harus sebelum bulan akhir');
                    return;
                }

                loadChartData(startMonth, endMonth);
            });

            // Initialize charts on page load
            console.log('Initializing charts on page load...');

            // Check if data exists and is not empty
            if (chartData.months && chartData.months.length > 0) {
                console.log('Using data from controller');
                initCharts(chartData.months, chartData.peminjaman, chartData.topPeminjam, chartData.topBarang);
            } else {
                console.log('No data from controller, loading via AJAX...');
                loadChartData(startMonthValue, endMonthValue);
            }

            // Download functionality with white background
            const modal = document.getElementById('downloadModal');
            const downloadBtn = document.getElementById('downloadBtn');
            const closeModalBtn = document.getElementById('closeModal');
            const downloadCenter = document.getElementById('downloadCenter');
            const downloadLeft = document.getElementById('downloadLeft');
            const downloadRight = document.getElementById('downloadRight');
            const downloadAll = document.getElementById('downloadAll');

            downloadBtn.addEventListener('click', function(e) {
                e.preventDefault();
                modal.style.display = 'flex';
            });

            closeModalBtn.addEventListener('click', function() {
                modal.style.display = 'none';
            });

            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.style.display = 'none';
                }
            });

            function downloadChart(chart, filename) {
                // Create a temporary canvas with white background
                const sourceCanvas = chart.canvas;
                const tempCanvas = document.createElement('canvas');
                tempCanvas.width = sourceCanvas.width;
                tempCanvas.height = sourceCanvas.height;

                const ctx = tempCanvas.getContext('2d');

                // Fill with white background
                ctx.fillStyle = '#FFFFFF';
                ctx.fillRect(0, 0, tempCanvas.width, tempCanvas.height);

                // Draw the chart on top
                ctx.drawImage(sourceCanvas, 0, 0);

                // Convert to image and download
                const url = tempCanvas.toDataURL('image/png');
                const link = document.createElement('a');
                link.download = filename;
                link.href = url;
                link.click();
            }

            downloadCenter.addEventListener('click', function() {
                downloadChart(chartCenter, 'Top_Barang_Populer.png');
                modal.style.display = 'none';
            });

            downloadLeft.addEventListener('click', function() {
                downloadChart(chartLeft, 'Peminjaman_per_Bulan.png');
                modal.style.display = 'none';
            });

            downloadRight.addEventListener('click', function() {
                downloadChart(chartRight, 'Top_Peminjam.png');
                modal.style.display = 'none';
            });

            downloadAll.addEventListener('click', function() {
                downloadChart(chartCenter, 'Top_Barang_Populer.png');
                setTimeout(function() {
                    downloadChart(chartLeft, 'Peminjaman_per_Bulan.png');
                }, 500);
                setTimeout(function() {
                    downloadChart(chartRight, 'Top_Peminjam.png');
                }, 1000);
                modal.style.display = 'none';
            });

            // Excel Modal Elements
            const excelModal = document.getElementById('downloadExcelModal');
            const downloadExcelBtn = document.getElementById('downloadExcelBtn');
            const downloadExcelCenter = document.getElementById('downloadExcelCenter');
            const downloadExcelLeft = document.getElementById('downloadExcelLeft');
            const downloadExcelRight = document.getElementById('downloadExcelRight');
            const downloadExcelAll = document.getElementById('downloadExcelAll');
            const closeExcelModal = document.getElementById('closeExcelModal');

            downloadExcelBtn.addEventListener('click', function() {
                excelModal.style.display = 'flex';
            });

            closeExcelModal.addEventListener('click', function() {
                excelModal.style.display = 'none';
            });

            excelModal.addEventListener('click', function(e) {
                if (e.target === excelModal) {
                    excelModal.style.display = 'none';
                }
            });

            function exportChartToExcel(chart, filename) {
                const labels = chart.data.labels;
                const dataset = chart.data.datasets[0].data;

                let tableData = labels.map((label, index) => ({
                    Label: label,
                    Value: dataset[index]
                }));

                const ws = XLSX.utils.json_to_sheet(tableData);
                const wb = XLSX.utils.book_new();

                XLSX.utils.book_append_sheet(wb, ws, "Sheet1");

                XLSX.writeFile(wb, filename);
            }

            downloadExcelCenter.addEventListener('click', function() {
                exportChartToExcel(chartCenter, 'Top_Barang_Populer.xlsx');
                excelModal.style.display = 'none';
            });

            downloadExcelLeft.addEventListener('click', function() {
                exportChartToExcel(chartLeft, 'Peminjaman_per_Bulan.xlsx');
                excelModal.style.display = 'none';
            });

            downloadExcelRight.addEventListener('click', function() {
                exportChartToExcel(chartRight, 'Top_Peminjam.xlsx');
                excelModal.style.display = 'none';
            });

            downloadExcelAll.addEventListener('click', function() {
                exportChartToExcel(chartCenter, 'Top_Barang_Populer.xlsx');

                setTimeout(() => {
                    exportChartToExcel(chartLeft, 'Peminjaman_per_Bulan.xlsx');
                }, 500);

                setTimeout(() => {
                    exportChartToExcel(chartRight, 'Top_Peminjam.xlsx');
                }, 1000);

                excelModal.style.display = 'none';
            });

        }); // END DOMContentLoaded
    </script>

@endsection
