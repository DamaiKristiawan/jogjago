@extends('admin.layouts.app')

@section('title', 'Edit Paket')
@section('page-title', 'Edit Paket Wisata')
@section('page-subtitle', 'Ubah informasi paket wisata')

@section('content')

<div class="max-w-4xl">
    <form action="{{ route('admin.paket.update', $paket->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Info Dasar --}}
        <div class="card p-6 mb-5">
            <p class="font-semibold text-slate-700 mb-5 flex items-center gap-2">
                <i class="fas fa-info-circle text-blue-500"></i> Informasi Dasar
            </p>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">
                        Nama Paket <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama" value="{{ old('nama', $paket->nama) }}"
                           class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none transition">
                    @error('nama')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">
                        Deskripsi <span class="text-red-500">*</span>
                    </label>
                    <textarea name="deskripsi" rows="3"
                              class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none transition resize-none">{{ old('deskripsi', $paket->deskripsi) }}</textarea>
                    @error('deskripsi')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">Durasi</label>
                        <select name="durasi"
                                class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none transition bg-white">
                            <option value="1 Hari"         {{ old('durasi', $paket->durasi) == '1 Hari' ? 'selected' : '' }}>1 Hari</option>
                            <option value="2 Hari 1 Malam" {{ old('durasi', $paket->durasi) == '2 Hari 1 Malam' ? 'selected' : '' }}>2 Hari 1 Malam</option>
                            <option value="3 Hari 2 Malam" {{ old('durasi', $paket->durasi) == '3 Hari 2 Malam' ? 'selected' : '' }}>3 Hari 2 Malam</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">Status</label>
                        <select name="is_active"
                                class="w-full border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none transition bg-white">
                            <option value="1" {{ old('is_active', $paket->is_active) ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ !old('is_active', $paket->is_active) ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>

                {{-- Foto --}}
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">
                        Foto / Poster Paket
                    </label>
                    <div class="border-2 border-dashed border-slate-200 rounded-xl p-6 text-center cursor-pointer hover:border-blue-400 hover:bg-blue-50 transition"
                         onclick="document.getElementById('fotoInput').click()">
                        @if($paket->foto)
                        <img id="fotoPreview"
                             src="{{ Str::startsWith($paket->foto, 'images/') ? asset($paket->foto) : asset('storage/'.$paket->foto) }}"
                             alt="Foto Paket"
                             class="max-h-40 mx-auto rounded-lg mb-2">
                        <p class="text-xs text-slate-400">Klik untuk ganti foto</p>
                        @else
                        <div id="fotoPlaceholder">
                            <i class="fas fa-cloud-upload-alt text-3xl text-slate-300 mb-2"></i>
                            <p class="text-sm text-slate-400">Klik untuk upload foto</p>
                        </div>
                        <img id="fotoPreview" src="" class="hidden max-h-40 mx-auto rounded-lg">
                        @endif
                    </div>
                    <input type="file" id="fotoInput" name="foto"
                           accept=".jpg,.jpeg,.png" class="hidden"
                           onchange="previewFoto(this)">
                </div>
            </div>
        </div>

        {{-- Destinasi --}}
        <div class="card p-6 mb-5">
            <div class="flex justify-between items-center mb-5">
                <p class="font-semibold text-slate-700 flex items-center gap-2">
                    <i class="fas fa-map-marker-alt text-blue-500"></i> Destinasi Wisata
                </p>
                <button type="button" onclick="tambahDestinasi()"
                        class="text-xs text-blue-500 hover:text-blue-700 font-semibold flex items-center gap-1">
                    <i class="fas fa-plus"></i> Tambah
                </button>
            </div>
            <div id="destinasiWrapper" class="space-y-2">
                @foreach($paket->destinasi as $dest)
                <div class="flex gap-2">
                    <input type="text" name="destinasi[]" value="{{ $dest }}"
                           class="flex-1 border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none transition">
                    <button type="button" onclick="hapusRow(this)"
                            class="w-10 h-10 flex items-center justify-center text-red-400 hover:bg-red-50 rounded-xl transition">
                        <i class="fas fa-times text-xs"></i>
                    </button>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Termasuk --}}
        <div class="card p-6 mb-5">
            <div class="flex justify-between items-center mb-5">
                <p class="font-semibold text-slate-700 flex items-center gap-2">
                    <i class="fas fa-check-circle text-blue-500"></i> Layanan Termasuk
                </p>
                <button type="button" onclick="tambahTermasuk()"
                        class="text-xs text-blue-500 hover:text-blue-700 font-semibold flex items-center gap-1">
                    <i class="fas fa-plus"></i> Tambah
                </button>
            </div>
            <div id="termasukWrapper" class="space-y-2">
                @foreach($paket->termasuk as $item)
                <div class="flex gap-2">
                    <input type="text" name="termasuk[]" value="{{ $item }}"
                           class="flex-1 border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none transition">
                    <button type="button" onclick="hapusRow(this)"
                            class="w-10 h-10 flex items-center justify-center text-red-400 hover:bg-red-50 rounded-xl transition">
                        <i class="fas fa-times text-xs"></i>
                    </button>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Harga --}}
        <div class="card p-6 mb-6">
            <div class="flex justify-between items-center mb-5">
                <p class="font-semibold text-slate-700 flex items-center gap-2">
                    <i class="fas fa-tags text-blue-500"></i> Harga Rombongan
                </p>
                <button type="button" onclick="tambahHarga()"
                        class="text-xs text-blue-500 hover:text-blue-700 font-semibold flex items-center gap-1">
                    <i class="fas fa-plus"></i> Tambah
                </button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr style="background:#F8FAFC">
                            <th class="text-left px-3 py-2 text-xs text-slate-500 font-semibold uppercase tracking-wider">Jumlah Orang</th>
                            <th class="text-left px-3 py-2 text-xs text-slate-500 font-semibold uppercase tracking-wider">Harga / Orang (Rp)</th>
                            <th class="px-3 py-2"></th>
                        </tr>
                    </thead>
                    <tbody id="hargaWrapper" class="divide-y divide-slate-100">
                        @foreach($paket->hargaPaket as $harga)
                        <tr>
                            <td class="px-3 py-2">
                                <input type="number" name="jumlah_orang[]"
                                       value="{{ $harga->jumlah_orang }}" min="1"
                                       class="w-full border-2 border-slate-200 rounded-lg px-3 py-2 text-sm focus:border-blue-500 focus:outline-none transition">
                            </td>
                            <td class="px-3 py-2">
                                <input type="number" name="harga[]"
                                       value="{{ $harga->harga_per_orang }}" min="0"
                                       class="w-full border-2 border-slate-200 rounded-lg px-3 py-2 text-sm focus:border-blue-500 focus:outline-none transition">
                            </td>
                            <td class="px-3 py-2 text-center">
                                <button type="button" onclick="hapusRow(this.closest('tr'))"
                                        class="text-red-400 hover:text-red-600 transition">
                                    <i class="fas fa-times text-xs"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Submit --}}
        <div class="flex gap-3">
            <button type="submit"
                    class="px-8 py-3 rounded-xl text-sm font-semibold text-white transition hover:-translate-y-0.5"
                    style="background:#0284C7;box-shadow:0 4px 12px rgba(2,132,199,0.3)">
                <i class="fas fa-save mr-2"></i> Update Paket
            </button>
            <a href="{{ route('admin.paket.index') }}"
               class="px-8 py-3 rounded-xl text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                Batal
            </a>
        </div>
    </form>
</div>

@endsection

@push('scripts')
<script>
function previewFoto(input) {
    const file = input.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        const img = document.getElementById('fotoPreview');
        img.src = e.target.result;
        img.classList.remove('hidden');
        const ph = document.getElementById('fotoPlaceholder');
        if (ph) ph.classList.add('hidden');
    };
    reader.readAsDataURL(file);
}
function hapusRow(el) { el.closest('.flex, tr')?.remove(); }
function tambahDestinasi() {
    const wrapper = document.getElementById('destinasiWrapper');
    const div = document.createElement('div');
    div.className = 'flex gap-2';
    div.innerHTML = `
        <input type="text" name="destinasi[]"
               class="flex-1 border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none transition"
               placeholder="Nama destinasi">
        <button type="button" onclick="hapusRow(this)"
                class="w-10 h-10 flex items-center justify-center text-red-400 hover:bg-red-50 rounded-xl transition">
            <i class="fas fa-times text-xs"></i>
        </button>`;
    wrapper.appendChild(div);
}
function tambahTermasuk() {
    const wrapper = document.getElementById('termasukWrapper');
    const div = document.createElement('div');
    div.className = 'flex gap-2';
    div.innerHTML = `
        <input type="text" name="termasuk[]"
               class="flex-1 border-2 border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none transition"
               placeholder="Nama layanan">
        <button type="button" onclick="hapusRow(this)"
                class="w-10 h-10 flex items-center justify-center text-red-400 hover:bg-red-50 rounded-xl transition">
            <i class="fas fa-times text-xs"></i>
        </button>`;
    wrapper.appendChild(div);
}
function tambahHarga() {
    const tbody = document.getElementById('hargaWrapper');
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td class="px-3 py-2">
            <input type="number" name="jumlah_orang[]" min="1"
                   class="w-full border-2 border-slate-200 rounded-lg px-3 py-2 text-sm focus:border-blue-500 focus:outline-none transition"
                   placeholder="Jumlah orang">
        </td>
        <td class="px-3 py-2">
            <input type="number" name="harga[]" min="0"
                   class="w-full border-2 border-slate-200 rounded-lg px-3 py-2 text-sm focus:border-blue-500 focus:outline-none transition"
                   placeholder="0">
        </td>
        <td class="px-3 py-2 text-center">
            <button type="button" onclick="hapusRow(this.closest('tr'))"
                    class="text-red-400 hover:text-red-600 transition">
                <i class="fas fa-times text-xs"></i>
            </button>
        </td>`;
    tbody.appendChild(tr);
}
</script>
@endpush