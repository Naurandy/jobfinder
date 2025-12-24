<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Pelamar') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-lg font-bold mb-4">Kirim Lamaran & Upload CV</h3>
                <form action="{{ route('lamaran.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Pilih Lowongan</label>
                        <select name="lowongan_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @foreach(\App\Models\Lowongan::all() as $lowongan)
                                <option value="{{ $lowongan->id }}">{{ $lowongan->posisi }} - {{ $lowongan->perusahaan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Deskripsi Singkat</label>
                        <textarea name="deskripsi_lamaran" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" 
                        placeholder="Ceritakan singkat tentang diri Anda..."></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Upload CV (PDF/DOCX)</label>
                        <input type="file" name="cv_file" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 
                        file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    </div>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-gray-700 rounded-md hover:bg-blue-700">Kirim Lamaran</button>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">
                <h3 class="font-bold mb-4">Riwayat Lamaran Anda</h3>
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-3 border">Lowongan</th>
                            <th class="p-3 border">File CV</th>
                            <th class="p-3 border">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lamaranTerbaru as $lamaran)
                        <tr>
                            <td class="p-3 border">{{ $lamaran->lowongan->posisi ?? 'N/A' }}</td>
                            <td class="p-3 border">
                                <a href="{{ asset('storage/'.$lamaran->cv_file) }}" target="_blank" class="text-blue-600 underline">Lihat CV</a>
                            </td>
                            <td class="p-3 border">{{ $lamaran->created_at->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>