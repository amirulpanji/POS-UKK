<x-app-layout>
    <!-- Sisipkan library Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="max-w-7xl mx-auto space-y-8">
        
        <!-- Header -->
        <div class="flex items-center gap-3">
            <svg class="w-6 h-6 text-gray-800 stroke-current" fill="none" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
            </svg>
            <h2 class="text-2xl font-retro font-bold tracking-tight">System_Dashboard</h2>
        </div>

        <!-- 3 Widget Statistik Atas -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Widget 1: Revenue -->
            <div class="bg-paper border border-[#E8E4D9] p-5 rounded-md shadow-[4px_4px_0px_rgba(232,228,217,1)] relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <svg class="w-16 h-16 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                </div>
                <h4 class="text-xs font-retro font-bold text-gray-500 mb-2 uppercase tracking-wider">Total Revenue</h4>
                <div class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            </div>
            
            <!-- Widget 2: Transactions -->
            <div class="bg-paper border border-[#E8E4D9] p-5 rounded-md shadow-[4px_4px_0px_rgba(232,228,217,1)] relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <svg class="w-16 h-16 text-gray-800" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                </div>
                <h4 class="text-xs font-retro font-bold text-gray-500 mb-2 uppercase tracking-wider">Total Orders</h4>
                <div class="text-2xl font-bold text-gray-800">{{ $totalTransaksi }} <span class="text-sm font-retro font-normal text-gray-400">trx</span></div>
            </div>

            <!-- Widget 3: Products -->
            <div class="bg-paper border border-[#E8E4D9] p-5 rounded-md shadow-[4px_4px_0px_rgba(232,228,217,1)] relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                    <svg class="w-16 h-16 text-gray-800" fill="currentColor" viewBox="0 0 24 24"><path d="M20 6h-4V4c0-1.11-.89-2-2-2h-4c-1.11 0-2 .89-2 2v2H4c-1.11 0-1.99.89-1.99 2L2 19c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V8c0-1.11-.89-2-2-2zm-6 0h-4V4h4v2z"/></svg>
                </div>
                <h4 class="text-xs font-retro font-bold text-gray-500 mb-2 uppercase tracking-wider">Active Items</h4>
                <div class="text-2xl font-bold text-gray-800">{{ $totalProduk }} <span class="text-sm font-retro font-normal text-gray-400">items</span></div>
            </div>
        </div>

        <!-- Area Grafik -->
        <div class="bg-paper border border-[#E8E4D9] rounded-md shadow-[4px_4px_0px_rgba(232,228,217,1)] p-6">
            <h3 class="text-sm font-retro font-bold text-gray-800 mb-6 border-b border-dashed border-[#D5D1C3] pb-3 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"></path></svg>
                7-Days Revenue Analytics
            </h3>
            
            <!-- Tempat Chart.js di-render -->
            <div class="relative h-72 w-full">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

    </div>

    <!-- Script inisialisasi grafik dengan styling Retro/Monospace -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const ctx = document.getElementById('salesChart').getContext('2d');
            
            // Ambil data dari PHP Controller
            const labels = {!! json_encode($grafikTanggal) !!};
            const dataPoint = {!! json_encode($grafikPendapatan) !!};

            new Chart(ctx, {
                type: 'line', // Grafik garis
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Revenue (Rp)',
                        data: dataPoint,
                        borderColor: '#1f2937', // Garis abu-abu sangat gelap (retro)
                        backgroundColor: 'rgba(31, 41, 55, 0.05)', // Background fill transparan
                        borderWidth: 2,
                        pointBackgroundColor: '#FFFCF7', // Titik sewarna dengan kertas
                        pointBorderColor: '#1f2937',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0 // Tension 0 membuat garis kaku/tajam (tidak melengkung), menambah kesan retro
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1f2937',
                            titleFont: { family: "'Courier Prime', monospace", size: 13 },
                            bodyFont: { family: "'Courier Prime', monospace", size: 12 },
                            padding: 10,
                            displayColors: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#E8E4D9', // Warna grid line tipis
                                borderDash: [5, 5], // Grid putus-putus
                                drawBorder: false,
                            },
                            ticks: {
                                font: { family: "'Courier Prime', monospace", size: 11 },
                                color: '#6b7280',
                                callback: function(value) {
                                    if(value >= 1000) return 'Rp ' + (value/1000) + 'k';
                                    return 'Rp ' + value;
                                }
                            }
                        },
                        x: {
                            grid: { display: false, drawBorder: false },
                            ticks: {
                                font: { family: "'Courier Prime', monospace", size: 11 },
                                color: '#6b7280'
                            }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>