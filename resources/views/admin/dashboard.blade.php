<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Admin') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-lg shadow border-l-4 border-blue-500">
                    <div class="text-sm font-bold text-gray-500 uppercase">Total Lowongan</div>
                    <div class="text-3xl font-bold">{{ \App\Models\Lowongan::count() }}</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow border-l-4 border-green-500">
                    <div class="text-sm font-bold text-gray-500 uppercase">Total Lamaran Masuk</div>
                    <div class="text-3xl font-bold">{{ \App\Models\Lamaran::count() }}</div>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold">Daftar Lowongan Pekerjaan</h3>
                    <a href="{{ route('lowongan.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border 
                    border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                        Tambah Lowongan
                    </a>
                </div>
                <p class="text-gray-600"></p>
            </div>
        </div>
    </div>
</x-app-layout>