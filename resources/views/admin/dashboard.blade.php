@extends('layouts.app')

@section('content')
    @if (Hash::check('password', Auth::user()->password))
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 mx-8 my-8 rounded">
            <p class="font-semibold">Peringatan!</p>
            <p>Password Anda masih menggunakan kata sandi default. Harap ubah di halaman profile untuk keamanan akun.</p>
        </div>
    @endif
    <div class="max-w-7xl mx-auto px-6">
        <div class="container mx-4 px-4 py-2">
            <p class="text-sm">Selamat Datang, {{ Auth::user()->name }}!</p>
            <h1 class="text-2xl font-bold mb-6">Dashboard Admin</h1>
        </div>
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Summary Boxes -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total Products -->
                <a href="{{ route('admin.products.index') }}">
                    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg">
                        <h3 class="text-lg font-semibold text-green-800">Total Products</h3>
                        <p class="text-3xl font-bold text-green-800 mt-2">
                            {{ $totalProducts }}
                        </p>
                    </div>
                </a>

                <!-- Total Members -->
                <a href="{{ route('admin.members.index') }}">
                    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg">
                        <h3 class="text-lg font-semibold text-green-800">Total Members</h3>
                        <p class="text-3xl font-bold text-green-800 mt-2">
                            {{ $totalMembers }}
                        </p>
                    </div>
                </a>

                <!-- Example: Total Categories -->
                <a href="{{ route('admin.categories.index') }}">
                    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg">
                        <h3 class="text-lg font-semibold text-green-800">Total Categories</h3>
                        <p class="text-3xl font-bold text-green-800 mt-2">
                            {{ $totalCategories }}
                        </p>
                    </div>
                </a>

                <!-- Example: Total Cashiers -->
                <a href="{{ route('admin.users.index') }}">
                    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg">
                        <h3 class="text-lg font-semibold text-green-800">Total Cashiers</h3>
                        <p class="text-3xl font-bold text-green-800 mt-2">
                            {{ $totalCashiers }}
                        </p>
                    </div>
                </a>
            </div>

            <div class="max-w-7xl mx-auto mt-8 flex">
                <div class="w-50 flex justify-end bg-white rounded-t-lg p-3 ml-auto">
                    <button onclick="downloadPDF()" class="inline-flex items-center px-4 py-2 bg-green-700 text-white text-sm rounded hover:bg-green-800">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Unduh Laporan
                    </button>
                </div>
            </div>



            <div class="bg-white rounded-b-lg rounded-tl-lg shadow p-6" id="selling-report">
                <h3 class="text-lg font-semibold text-green-800 mb-4">Laporan Penjualan</h3>

                <form method="GET" class="mb-6 flex flex-col md:flex-row gap-6 items-start md:items-center">
                    <!-- Input Bulan -->
                    <div class="flex flex-col">
                        <label for="monthInput" class="block text-sm font-medium text-green-800">
                            Bulan
                        </label>
                        <input type="month" name="month" id="monthInput" value="{{ request('month', $month ?? '') }}"
                            onchange="this.form.submit()"
                            class="mt-1 w-48 rounded-md border border-gray-300 bg-white text-green-800 shadow-sm focus:outline-none">
                    </div>

                    <!-- Input Minggu -->
                    <div class="flex flex-col">
                        <label for="weekInput" class="block text-sm font-medium text-green-800">
                            Minggu
                        </label>
                        <input type="week" name="week" id="weekInput" value="{{ request('week', $week ?? '') }}"
                            onchange="this.form.submit()"
                            class="mt-1 w-48 rounded-md border border-gray-300 bg-white text-green-800 shadow-sm focus:outline-none">
                    </div>
                </form>


                @if (isset($startDate) && isset($endDate))
                    <p class="w-full mt-3 md:mt-0 text-sm text-green-800 font-medium md:self-center">
                        {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}
                    </p>
                @endif

                <!-- Chart Canvas -->
                <canvas id="salesChart" height="100"></canvas>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-gray-100 rounded-b-lg shadow p-6">

                    <div class="bg-white rounded-lg p-5">
                        <h3 class="text-lg font-semibold text-green-800">Jumlah Transaksi</h3>
                        <p class="text-3xl font-bold mt-2 text-gray-600">
                            {{ $countTransaction }}
                        </p>
                    </div>

                    <!-- Laba Kotor -->
                    <div class="bg-white rounded-lg p-5">
                        <h3 class="text-lg font-semibold text-green-800">Laba Kotor</h3>
                        <p class="text-3xl font-bold text-indigo-600 mt-2">
                            Rp {{ number_format($grossProfit, 0, ',', '.') }}
                        </p>
                    </div>

                    <!-- Modal -->
                    <div class="bg-white rounded-lg p-5">
                        <h3 class="text-lg font-semibold text-green-800">Modal</h3>
                        <p class="text-3xl font-bold text-orange-600 mt-2">
                            Rp {{ number_format($totalCost, 0, ',', '.') }}
                        </p>
                    </div>

                    <!-- Keuntungan Bersih -->
                    <div class="bg-white rounded-lg p-5">
                        <h3 class="text-lg font-semibold text-green-800">Keuntungan Bersih</h3>
                        <p class="text-3xl font-bold text-green-600 mt-2">
                            Rp {{ number_format($netProfit, 0, ',', '.') }}
                        </p>
                    </div>

                    <!-- Profit Level -->
                    <div class="bg-white rounded-lg p-5">
                        <h3 class="text-lg font-semibold text-green-800">Persentase Keuntungan</h3>
                        <p class="text-3xl font-bold mt-2 {{ $profitColor }}">
                            {{ number_format($profitLevel, 2) }}% {{ $profitLabel }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const salesCtx = document.getElementById('salesChart').getContext('2d');

        const salesChart = new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($dates) !!}, // Tanggal
                datasets: [{
                    label: 'Total Penjualan Harian',
                    data: {!! json_encode($totals) !!},
                    borderColor: 'rgba(22, 163, 74, 1)', // Hijau solid (green-600)
                    backgroundColor: 'rgba(22, 163, 74, 0.2)', // Hijau transparan
                    tension: 0.4,
                    pointBackgroundColor: 'rgba(22, 163, 74, 1)', // Titik hijau solid
                    fill: true
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    },
                    x: {
                        ticks: {
                            maxRotation: 90,
                            minRotation: 45
                        }
                    }
                },
                plugins: {
                    legend: {
                        labels: {
                            color: 'rgba(22, 163, 74, 1)'
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + Number(context.parsed.y).toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });

        function downloadPDF() {
            const chartCanvas = document.getElementById('salesChart');
            const reportElement = document.getElementById('selling-report');

            // Ganti canvas chart jadi gambar
            const chartImg = document.createElement('img');
            chartImg.src = chartCanvas.toDataURL("image/png");
            chartImg.alt = 'Sales Chart';
            chartImg.style.width = '100%';
            chartImg.style.maxHeight = '400px';

            chartCanvas.parentNode.replaceChild(chartImg, chartCanvas); // Ganti canvas dengan img

            const htmlContent = reportElement.outerHTML;
            const datePeriod =
                "{{ isset($startDate) && isset($endDate) ? $startDate->format('d-M-Y') . '-' . $endDate->format('d-M-Y') : 'report' }}";

            fetch("{{ route('admin.generate.selling.report') }}", {
                    method: "POST",
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        html: htmlContent,
                        datePeriod: datePeriod
                    })
                })
                .then(response => response.blob())
                .then(blob => {
                    const blobUrl = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = blobUrl;
                    a.download = `Selling-Report-${datePeriod}.pdf`;
                    document.body.appendChild(a);
                    a.click();
                    a.remove();
                    location.reload(); // Reload untuk mengembalikan canvas
                })
                .catch(error => {
                    console.error("Gagal menghasilkan PDF:", error);
                });
        }
    </script>
@endpush
