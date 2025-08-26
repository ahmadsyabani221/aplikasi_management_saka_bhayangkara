<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold leading-tight text-gray-800">
            Dashboard Super Admin
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Statistik Ringkas --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div style="background: linear-gradient(90deg,#6366F1,#4338CA); color:white; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.2);"
                    class="p-5 flex items-center gap-4 group">
                    <i
                        class="fas fa-users text-4xl opacity-90 transform transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6"></i>
                    <div>
                        <h3 class="text-sm font-medium">Total User</h3>
                        <p class="text-3xl font-bold mt-2">{{ $statistik['total_users'] }}</p>
                    </div>
                </div>

                <div style="background: linear-gradient(90deg,#10B981,#047857); color:white; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.2);"
                    class="p-5 flex items-center gap-4 group">
                    <i
                        class="fas fa-user-friends text-4xl opacity-90 transform transition-transform duration-300 group-hover:scale-110 group-hover:-rotate-6"></i>
                    <div>
                        <h3 class="text-sm font-medium">Total Anggota</h3>
                        <p class="text-3xl font-bold mt-2">{{ $statistik['total_anggota'] }}</p>
                    </div>
                </div>

                <div style="background: linear-gradient(90deg,#FBBF24,#B45309); color:white; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.2);"
                    class="p-5 flex items-center gap-4 group">
                    <i
                        class="fas fa-envelope text-4xl opacity-90 transform transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6"></i>
                    <div>
                        <h3 class="text-sm font-medium">Total Surat</h3>
                        <p class="text-3xl font-bold mt-2">{{ $statistik['total_surat'] }}</p>
                    </div>
                </div>

                <div style="background: linear-gradient(90deg,#F43F5E,#BE123C); color:white; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.2);"
                    class="p-5 flex items-center gap-4 group">
                    <i
                        class="fas fa-coins text-4xl opacity-90 transform transition-transform duration-300 group-hover:scale-110 group-hover:-rotate-6"></i>
                    <div>
                        <h3 class="text-sm font-medium">Total Kas</h3>
                        <p class="text-3xl font-bold mt-2">
                            Rp {{ number_format($statistik['total_kas'], 0, ',', '.') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Grafik Statistik --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white shadow-md rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Jumlah Anggota per Ranting</h3>
                    <canvas id="chartRanting"></canvas>
                </div>
                <div class="bg-white shadow-md rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Arus Kas (Pemasukan vs Pengeluaran)</h3>
                    <canvas id="chartKas"></canvas>
                </div>
            </div>

            {{-- Aktivitas Terbaru --}}
            <div class="bg-white shadow-md rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Aktivitas Terbaru</h3>
                <table class="w-full table-auto border-collapse">
                    <thead>
                        <tr style="background-color:#F3F4F6;" class="text-left">
                            <th class="px-4 py-2 text-sm font-medium text-gray-600">Tanggal</th>
                            <th class="px-4 py-2 text-sm font-medium text-gray-600">User</th>
                            <th class="px-4 py-2 text-sm font-medium text-gray-600">Aktivitas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($aktivitas as $item)
                            <tr class="border-t">
                                <td class="px-4 py-2 text-sm text-gray-700">
                                    {{ \Carbon\Carbon::parse($item['tanggal'])->format('d M Y H:i') }}
                                </td>
                                <td class="px-4 py-2 text-sm text-gray-700">{{ $item['user'] }}</td>
                                <td class="px-4 py-2 text-sm text-gray-700">{{ $item['aksi'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-3 text-center text-gray-500">
                                    Belum ada aktivitas terbaru
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    {{-- Script Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Anggota per ranting
        const rantingLabels = {!! json_encode($rantingCounts->keys()) !!};
        const rantingData = {!! json_encode($rantingCounts->values()) !!};
        new Chart(document.getElementById('chartRanting'), {
            type: 'bar',
            data: {
                labels: rantingLabels,
                datasets: [{
                    label: 'Jumlah Anggota',
                    data: rantingData,
                    backgroundColor: [
                        '#6366F1', '#10B981', '#F59E0B', '#EF4444', '#3B82F6',
                        '#14B8A6', '#8B5CF6', '#F97316', '#06B6D4'
                    ],
                    borderRadius: 6
                }]
            },
            options: {
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Kas masuk vs keluar
        const bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const kasMasuk = {!! json_encode(array_replace(array_fill(1, 12, 0), $kasMasuk->toArray())) !!};
        const kasKeluar = {!! json_encode(array_replace(array_fill(1, 12, 0), $kasKeluar->toArray())) !!};
        new Chart(document.getElementById('chartKas'), {
            type: 'line',
            data: {
                labels: bulan,
                datasets: [{
                        label: 'Pemasukan',
                        data: Object.values(kasMasuk),
                        borderColor: '#10B981',
                        backgroundColor: 'rgba(16,185,129,0.2)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 2
                    },
                    {
                        label: 'Pengeluaran',
                        data: Object.values(kasKeluar),
                        borderColor: '#EF4444',
                        backgroundColor: 'rgba(239,68,68,0.2)',
                        fill: true,
                        tension: 0.4,
                        borderWidth: 2
                    }
                ]
            }
        });
    </script>

    {{-- FontAwesome Icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</x-app-layout>
