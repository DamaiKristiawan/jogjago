@extends('admin.layouts.app')

@section('title', 'Detail Booking')
@section('page-title', 'Detail Booking')
@section('page-subtitle', $booking->kode_booking)

@section('content')

<div class="max-w-4xl">

    <a href="{{ route('admin.booking.index') }}"
       class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-800 mb-5 transition">
        <i class="fas fa-arrow-left text-xs"></i> Kembali ke Daftar Booking
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Kiri: Detail Booking --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Info Pemesan --}}
            <div class="card p-6">
                <p class="font-semibold text-slate-700 mb-4 flex items-center gap-2">
                    <i class="fas fa-user text-blue-500"></i> Data Pemesan
                </p>
                <div class="grid grid-cols-2 gap-x-6 gap-y-3 text-sm">
                    @foreach([
                        ['Kode Booking',  $booking->kode_booking,  true],
                        ['Nama',          $booking->nama,          false],
                        ['No. WhatsApp',  $booking->no_hp,         false],
                        ['Email',         $booking->email,         false],
                    ] as [$k, $v, $mono])
                    <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">{{ $k }}</div>
                    <div class="{{ $mono ? 'font-mono text-xs' : 'text-sm' }} font-medium text-slate-800">
                        {{ $v }}
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Info Wisata --}}
            <div class="card p-6">
                <p class="font-semibold text-slate-700 mb-4 flex items-center gap-2">
                    <i class="fas fa-map-marked-alt text-blue-500"></i> Detail Wisata
                </p>
                <div class="grid grid-cols-2 gap-x-6 gap-y-3 text-sm">
                    @foreach([
                        ['Paket',          $booking->paketWisata->nama],
                        ['Tanggal Wisata', \Carbon\Carbon::parse($booking->tanggal_wisata)->format('d F Y')],
                        ['Jumlah Peserta', $booking->jumlah_orang . ' Orang'],
                        ['Catatan',        $booking->catatan ?: '-'],
                    ] as [$k, $v])
                    <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider">{{ $k }}</div>
                    <div class="text-sm font-medium text-slate-800">{{ $v }}</div>
                    @endforeach
                </div>
                <div class="mt-4 pt-4 flex justify-between items-center"
                     style="border-top:1px solid #E2E8F0">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Pembayaran</span>
                    <span class="text-xl font-bold" style="color:#0284C7">
                        Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            {{-- Bukti Pembayaran --}}
            <div class="card p-6">
                <p class="font-semibold text-slate-700 mb-4 flex items-center gap-2">
                    <i class="fas fa-receipt text-blue-500"></i> Bukti Pembayaran
                </p>
                @if($booking->bukti_pembayaran)
                    @if(Str::endsWith($booking->bukti_pembayaran, '.pdf'))
                    <a href="{{ asset('storage/'.$booking->bukti_pembayaran) }}"
                       target="_blank"
                       class="flex items-center gap-3 p-4 rounded-xl border-2 border-dashed border-slate-200 hover:border-blue-400 hover:bg-blue-50 transition">
                        <i class="fas fa-file-pdf text-red-500 text-2xl"></i>
                        <div>
                            <p class="text-sm font-semibold text-slate-700">Lihat PDF Bukti Transfer</p>
                            <p class="text-xs text-slate-400">Klik untuk buka</p>
                        </div>
                    </a>
                    @else
                    <img src="{{ asset('storage/'.$booking->bukti_pembayaran) }}"
                         alt="Bukti Pembayaran"
                         class="w-full max-h-80 object-contain rounded-xl border border-slate-200">
                    @endif
                @else
                <div class="p-8 text-center rounded-xl" style="background:#F8FAFC">
                    <i class="fas fa-image text-3xl text-slate-200 mb-2"></i>
                    <p class="text-sm text-slate-400">Bukti pembayaran belum diupload</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Kanan: Status & Aksi --}}
        <div class="lg:col-span-1 space-y-5">

            {{-- Status Sekarang --}}
            <div class="card p-5">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Status Saat Ini</p>
                @php
                $badgeClass = [
                    'pending'    => 'badge-yellow',
                    'verifikasi' => 'badge-blue',
                    'confirmed'  => 'badge-green',
                    'cancelled'  => 'badge-red',
                    'done'       => 'badge-gray',
                ][$booking->status] ?? 'badge-gray';
                $statusLabel = [
                    'pending'    => 'Menunggu Pembayaran',
                    'verifikasi' => 'Menunggu Verifikasi',
                    'confirmed'  => 'Dikonfirmasi',
                    'cancelled'  => 'Dibatalkan',
                    'done'       => 'Selesai',
                ][$booking->status] ?? '-';
                @endphp
                <span class="badge {{ $badgeClass }} text-sm px-4 py-2">
                    {{ $statusLabel }}
                </span>

                @if($booking->alasan_penolakan)
                <div class="mt-3 p-3 rounded-lg text-xs"
                     style="background:#FEE2E2;border:1px solid #FCA5A5;color:#991B1B">
                    <p class="font-semibold mb-1">Alasan Penolakan:</p>
                    <p>{{ $booking->alasan_penolakan }}</p>
                </div>
                @endif
            </div>

            {{-- Update Status --}}
            <div class="card p-5">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-4">Update Status</p>

                <form action="{{ route('admin.booking.updateStatus', $booking->id) }}"
                      method="POST" id="statusForm">
                    @csrf
                    @method('PATCH')

                    <div class="space-y-2 mb-4">
                        @foreach([
                            ['verifikasi', 'Verifikasi Pembayaran', 'badge-blue'],
                            ['confirmed',  'Konfirmasi Booking',    'badge-green'],
                            ['done',       'Tandai Selesai',        'badge-gray'],
                            ['cancelled',  'Batalkan',              'badge-red'],
                        ] as [$val, $labelBtn, $bc])
                        <label class="flex items-center gap-3 p-3 rounded-xl cursor-pointer border-2 transition
                                      {{ $booking->status === $val ? 'border-blue-500 bg-blue-50' : 'border-transparent hover:border-slate-200 hover:bg-slate-50' }}">
                            <input type="radio" name="status" value="{{ $val }}"
                                   {{ $booking->status === $val ? 'checked' : '' }}
                                   class="accent-blue-500">
                            <span class="badge {{ $bc }} text-xs">{{ $labelBtn }}</span>
                        </label>
                        @endforeach
                    </div>

                    {{-- Alasan penolakan --}}
                    <div id="alasanWrapper" class="{{ $booking->status === 'cancelled' ? '' : 'hidden' }} mb-4">
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wider">
                            Alasan Penolakan
                        </label>
                        <textarea name="alasan_penolakan" rows="3"
                                  class="w-full border-2 border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:border-red-400 focus:outline-none transition resize-none"
                                  placeholder="Tulis alasan pembatalan...">{{ $booking->alasan_penolakan }}</textarea>
                    </div>

                    <button type="submit"
                            class="w-full py-3 rounded-xl text-sm font-semibold text-white transition hover:-translate-y-0.5"
                            style="background:#0284C7;box-shadow:0 4px 12px rgba(2,132,199,0.25)">
                        <i class="fas fa-save mr-2"></i> Simpan Status
                    </button>
                </form>
            </div>

            {{-- Hubungi via WA --}}
            <a href="https://wa.me/62{{ ltrim($booking->no_hp, '0') }}?text=Halo%20{{ urlencode($booking->nama) }}%2C%20booking%20Anda%20dengan%20kode%20{{ $booking->kode_booking }}%20sudah%20dikonfirmasi!"
               target="_blank"
               class="card p-4 flex items-center gap-3 hover:shadow-md transition group">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                     style="background:#DCFCE7">
                    <i class="fab fa-whatsapp text-green-600 text-lg"></i>
                </div>
                <div>
                    <p class="text-sm font-semibold text-slate-700 group-hover:text-green-600 transition">
                        Hubungi Pemesan
                    </p>
                    <p class="text-xs text-slate-400">via WhatsApp</p>
                </div>
                <i class="fas fa-arrow-right text-xs text-slate-300 ml-auto group-hover:text-green-500 transition"></i>
            </a>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Tampilkan textarea alasan kalau pilih cancelled
    document.querySelectorAll('input[name="status"]').forEach(radio => {
        radio.addEventListener('change', function () {
            const wrapper = document.getElementById('alasanWrapper');
            wrapper.classList.toggle('hidden', this.value !== 'cancelled');
        });
    });
</script>
@endpush