<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Irigasi Karst Gunungkidul</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-gray-100 font-sans min-h-screen">

    <div class="container mx-auto p-6">
        <header class="mb-8 border-b border-gray-800 pb-4">
            <h1 class="text-3xl font-bold text-blue-400">Sistem Irigasi Otomatis Fuzzy</h1>
            <p class="text-sm text-gray-400 mt-1">Lokasi Penelitian: Lahan Karst Gunungkidul</p>
        </header>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-gray-800 p-6 rounded-xl border border-gray-700 shadow-md">
                <p class="text-xs text-gray-400 uppercase tracking-wider">Status Pompa</p>
                <h2 class="text-3xl font-extrabold mt-2 {{ isset($latest) && $latest->status_pompa == 'ON' ? 'text-green-400' : 'text-red-400' }}">
                    {{ $latest->status_pompa ?? 'OFF' }}
                </h2>
            </div>
            
            <div class="bg-gray-800 p-6 rounded-xl border border-gray-700 shadow-md">
                <p class="text-xs text-gray-400 uppercase tracking-wider">Kelembapan Tanah</p>
                <h2 class="text-3xl font-extrabold text-blue-400 mt-2">
                    {{ $latest->kelembapan_tanah ?? 0 }} <span class="text-lg font-normal text-gray-400">%</span>
                </h2>
            </div>

            <div class="bg-gray-800 p-6 rounded-xl border border-gray-700 shadow-md">
                <p class="text-xs text-gray-400 uppercase tracking-wider">Suhu Udara</p>
                <h2 class="text-3xl font-extrabold text-yellow-400 mt-2">
                    {{ $latest->suhu ?? 0 }} <span class="text-lg font-normal text-gray-400">°C</span>
                </h2>
            </div>

            <div class="bg-gray-800 p-6 rounded-xl border border-gray-700 shadow-md">
                <p class="text-xs text-gray-400 uppercase tracking-wider">Durasi Siram (Fuzzy)</p>
                <h2 class="text-3xl font-extrabold text-purple-400 mt-2">
                    {{ $latest->durasi_fuzzy ?? 0 }} <span class="text-lg font-normal text-gray-400">Detik</span>
                </h2>
            </div>
        </div>

        <div class="bg-gray-800 p-6 rounded-xl border border-gray-700 shadow-md mb-8">
            <h3 class="text-md font-semibold mb-4 text-gray-300">Grafik Tren Sensor</h3>
            <div class="h-64 bg-gray-900 border border-dashed border-gray-700 rounded-lg flex items-center justify-center text-sm italic text-gray-500">
                [Area Grafik Tren Kelembapan & Suhu - Siap Dihubungkan ke Chart.js]
            </div>
        </div>

        <div class="bg-gray-800 rounded-xl border border-gray-700 shadow-md overflow-hidden">
            <div class="p-5 border-b border-gray-700">
                <h3 class="text-md font-semibold text-gray-300">Riwayat 10 Data Sensor Terakhir</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-700 text-gray-300 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="p-4">Waktu Masuk</th>
                            <th class="p-4">Suhu Udara</th>
                            <th class="p-4">Kelembapan Tanah</th>
                            <th class="p-4">Status Pompa</th>
                            <th class="p-4">Durasi Siram</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700 text-sm">
                        @forelse($logs as $log)
                        <tr class="hover:bg-gray-700/50 transition">
                            <td class="p-4 text-gray-400">{{ date('H:i:s | d M Y', strtotime($log->created_at)) }}</td>
                            <td class="p-4 font-medium text-yellow-500">{{ $log->suhu }}°C</td>
                            <td class="p-4 font-medium text-blue-400">{{ $log->kelembapan_tanah }}%</td>
                            <td class="p-4">
                                <span class="px-2 py-1 rounded-md text-xs font-bold {{ $log->status_pompa == 'ON' ? 'bg-green-900/50 text-green-400 border border-green-700' : 'bg-red-900/50 text-red-400 border border-red-700' }}">
                                    {{ $log->status_pompa }}
                                </span>
                            </td>
                            <td class="p-4 font-medium text-purple-400">{{ $log->durasi_fuzzy }} Detik</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-gray-500 italic">Belum ada data sensor masuk dari ESP32.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>