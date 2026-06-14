@extends('admin.layouts.app')

@section('title', 'Detail Booking')
@section('page-title', 'Detail Booking')
@section('page-subtitle', $booking->kode_booking)

@section('content')

@php
$badgeConfig = [
    'pending'    => ['label' => 'Menunggu Pembayaran', 'bg' => '#FEF3C7', 'color' => '#92400E', 'border' => '#FDE68A', 'dot' => '#F59E0B'],
    'verifikasi' => ['label' => 'Menunggu Verifikasi',  'bg' => '#EFF6FF', 'color' => '#1D4ED8', 'border' => '#BFDBFE', 'dot' => '#3B82F6'],
    'confirmed'  => ['label' => 'Dikonfirmasi',         'bg' => '#F0FDF4', 'color' => '#166534', 'border' => '#86EFAC', 'dot' => '#22C55E'],
    'cancelled'  => ['label' => 'Dibatalkan',           'bg' => '#FEF2F2', 'color' => '#991B1B', 'border' => '#FECACA', 'dot' => '#EF4444'],
    'done'       => ['label' => 'Selesai',              'bg' => '#F8FAFC', 'color' => '#475569', 'border' => '#CBD5E1', 'dot' => '#94A3B8'],
];
$cfg = $badgeConfig[$booking->status] ?? $badgeConfig['pending'];
@endphp

<style>
    .detail-card {
        background: white;
        border: 1.5px solid #E2E8F0;
        border-radius: 16px;
        overflow: hidden;
    }
    .detail-card-header {
        padding: 14px 20px;
        border-bottom: 1.5px solid #F1F5F9;
        display: flex;
        align-items: center;
        gap: 8px;
        background: #FAFBFC;
    }
    .detail-card-header span {
        font-size: 0.75rem;
        font-weight: 700;
        color: #475569;
        text-transform: uppercase;
        letter-spacing: 0.08em;
    }
    .detail-card-header i {
        font-size: 0.8rem;
        color: #0284C7;
    }
    .detail-card-body {
        padding: 20px;
    }
    .info-row {
        display: grid;
        grid-template-columns: 140px 1fr;
        gap: 8px 16px;
        align-items: start;
        padding: 8px 0;
        border-bottom: 1px solid #F1F5F9;
    }
    .info-row:last-child { border-bottom: none; }
    .info-label {
        font-size: 0.7rem;
        font-weight: 700;
        color: #94A3B8;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        padding-top: 2px;
    }
    .info-value {
        font-size: 0.875rem;
        font-weight: 600;
        color: #1E293B;
    }
    .status-radio-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 14px;
        border-radius: 10px;
        border: 1.5px solid #E2E8F0;
        cursor: pointer;
        transition: all 0.15s;
        margin-bottom: 6px;
    }
    .status-radio-item:hover { border-color: #94A3B8; background: #F8FAFC; }
    .status-radio-item.active { border-color: #0284C7; background: #EFF6FF; }
    .status-dot {
        width: 8px; height: 8px;
        border-radius: 50%;
        flex-shrink: 0;
    }
</style>

{{-- Back link --}}
<a href="{{ route('admin.booking.index') }}"
   class="inline-flex items-center gap-2 text-xs font-semibold text-slate-400 hover:text-slate-700 mb-6 transition uppercase tracking-wider">
    <i class="fas fa-arrow-left"></i> Kembali ke Daftar Booking
</a>

{{-- Status banner --}}
<div class="flex items-center justify-between mb-6 p-4 rounded-2xl"
     style="background:{{ $cfg['bg'] }};border:1.5px solid {{ $cfg['border'] }}">
    <div class="flex items-center gap-3">
        <span class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background:{{ $cfg['dot'] }}"></span>
        <div>
            <p class="text-xs font-bold uppercase tracking-wider" style="color:{{ $cfg['color'] }};opacity:0.7">Status Pesanan</p>
            <p class="font-bold text-base" style="color:{{ $cfg['color'] }}">{{ $cfg['label'] }}</p>
        </div>
    </div>
    <div class="text-right">
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Kode Booking</p>
        <p class="font-mono font-bold text-sm text-slate-700">{{ $booking->kode_booking }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- ══ KIRI: Detail ══ --}}
    <div class="lg:col-span-2 space-y-4">

        {{-- Data Pemesan --}}
        <div class="detail-card">
            <div class="detail-card-header">
                <i class="fas fa-user-circle"></i>
                <span>Data Pemesan</span>
            </div>
            <div class="detail-card-body">
                <div class="info-row">
                    <span class="info-label">Nama</span>
                    <span class="info-value">{{ $booking->nama }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">No. WhatsApp</span>
                    <span class="info-value flex items-center gap-2">
                        {{ $booking->no_hp }}
                        <a href="https://wa.me/62{{ ltrim($booking->no_hp, '0') }}"
                           target="_blank"
                           class="inline-flex items-center gap-1 text-xs font-bold px-2 py-0.5 rounded-full transition"
                           style="background:#DCFCE7;color:#16A34A">
                            <i class="fab fa-whatsapp"></i> Chat
                        </a>
                    </span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email</span>
                    <span class="info-value">{{ $booking->email }}</span>
                </div>
            </div>
        </div>

        {{-- Detail Wisata --}}
        <div class="detail-card">
            <div class="detail-card-header">
                <i class="fas fa-map-marked-alt"></i>
                <span>Detail Wisata</span>
            </div>
            <div class="detail-card-body">
                <div class="info-row">
                    <span class="info-label">Paket</span>
                    <span class="info-value">{{ $booking->paketWisata->nama }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Tanggal Wisata</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($booking->tanggal_wisata)->format('d F Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Jumlah Peserta</span>
                    <span class="info-value">{{ $booking->jumlah_orang }} Orang</span>
                </div>
                @if($booking->lokasi_penjemputan)
                <div class="info-row">
                    <span class="info-label">Lokasi Jemput</span>
                    <span class="info-value">{{ $booking->lokasi_penjemputan }}</span>
                </div>
                @endif
                @if($booking->biaya_tambahan > 0)
                <div class="info-row">
                    <span class="info-label">Biaya Jemput</span>
                    <span class="info-value text-orange-600">+ Rp {{ number_format($booking->biaya_tambahan, 0, ',', '.') }}</span>
                </div>
                @endif
                <div class="info-row">
                    <span class="info-label">Catatan</span>
                    <span class="info-value {{ !$booking->catatan ? 'text-slate-300 italic' : '' }}">
                        {{ $booking->catatan ?: 'Tidak ada catatan' }}
                    </span>
                </div>

                {{-- Total --}}
                <div class="mt-4 pt-4 flex items-center justify-between rounded-xl px-4 py-3"
                     style="background:linear-gradient(135deg,#EFF6FF,#F0F9FF);border:1.5px solid #BFDBFE">
                    <span class="text-xs font-bold text-blue-400 uppercase tracking-wider">Total Pembayaran</span>
                    <span class="text-2xl font-black" style="color:#0284C7">
                        Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Bukti Pembayaran --}}
        <div class="detail-card">
            <div class="detail-card-header">
                <i class="fas fa-receipt"></i>
                <span>Bukti Pembayaran</span>
            </div>
            <div class="detail-card-body">
                @if($booking->bukti_pembayaran)
                    @if(Str::endsWith($booking->bukti_pembayaran, '.pdf'))
                    <a href="{{ asset('storage/'.$booking->bukti_pembayaran) }}"
                       target="_blank"
                       class="flex items-center gap-4 p-4 rounded-xl transition"
                       style="background:#FEF2F2;border:1.5px dashed #FECACA">
                        <i class="fas fa-file-pdf text-red-400 text-3xl"></i>
                        <div>
                            <p class="text-sm font-bold text-slate-700">Lihat PDF Bukti Transfer</p>
                            <p class="text-xs text-slate-400 mt-0.5">Klik untuk membuka di tab baru</p>
                        </div>
                        <i class="fas fa-external-link-alt text-slate-300 ml-auto"></i>
                    </a>
                    @else
                    <div class="rounded-xl overflow-hidden border border-slate-100 bg-slate-50 flex items-center justify-center" style="min-height:200px">
                        <img src="{{ asset('storage/'.$booking->bukti_pembayaran) }}"
                             alt="Bukti Pembayaran"
                             class="max-w-full max-h-80 object-contain">
                    </div>
                    <a href="{{ asset('storage/'.$booking->bukti_pembayaran) }}"
                       target="_blank"
                       class="mt-3 inline-flex items-center gap-2 text-xs font-bold text-blue-600 hover:text-blue-800 transition">
                        <i class="fas fa-expand-alt"></i> Buka gambar penuh
                    </a>
                    @endif
                @else
                <div class="py-10 text-center rounded-xl" style="background:#F8FAFC;border:1.5px dashed #E2E8F0">
                    <i class="fas fa-image text-4xl text-slate-200 mb-3"></i>
                    <p class="text-sm font-semibold text-slate-400">Bukti pembayaran belum diupload</p>
                    <p class="text-xs text-slate-300 mt-1">Pemesan belum melampirkan bukti transfer</p>
                </div>
                @endif
            </div>
        </div>

    </div>

    {{-- ══ KANAN: Aksi ══ --}}
    <div class="lg:col-span-1 space-y-4">

        {{-- Update Status --}}
        <div class="detail-card">
            <div class="detail-card-header">
                <i class="fas fa-sliders-h"></i>
                <span>Update Status</span>
            </div>
            <div class="detail-card-body">
                <form action="{{ route('admin.booking.updateStatus', $booking->id) }}"
                      method="POST" id="statusForm">
                    @csrf
                    @method('PATCH')

                    <div class="space-y-0 mb-4">
                        @foreach([
                            ['verifikasi', 'Verifikasi Pembayaran', '#3B82F6'],
                            ['confirmed',  'Konfirmasi Booking',    '#22C55E'],
                            ['done',       'Tandai Selesai',        '#94A3B8'],
                            ['cancelled',  'Batalkan',              '#EF4444'],
                        ] as [$val, $labelBtn, $dotColor])
                        <label class="status-radio-item {{ $booking->status === $val ? 'active' : '' }}"
                               id="label-{{ $val }}">
                            <input type="radio" name="status" value="{{ $val }}"
                                   {{ $booking->status === $val ? 'checked' : '' }}
                                   class="hidden" onchange="onStatusChange(this)">
                            <span class="status-dot" style="background:{{ $dotColor }}"></span>
                            <span class="text-sm font-semibold text-slate-700">{{ $labelBtn }}</span>
                            <i class="fas fa-check text-blue-500 ml-auto text-xs {{ $booking->status === $val ? '' : 'opacity-0' }}"
                               id="check-{{ $val }}"></i>
                        </label>
                        @endforeach
                    </div>

                    {{-- Alasan penolakan --}}
                    <div id="alasanWrapper" class="{{ $booking->status === 'cancelled' ? '' : 'hidden' }} mb-4">
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                            Alasan Pembatalan
                        </label>
                        <textarea name="alasan_penolakan" rows="3"
                                  class="w-full text-sm rounded-xl px-3 py-2.5 resize-none transition focus:outline-none"
                                  style="border:1.5px solid #E2E8F0;background:#F8FAFC"
                                  onfocus="this.style.borderColor='#EF4444'"
                                  onblur="this.style.borderColor='#E2E8F0'"
                                  placeholder="Tulis alasan pembatalan...">{{ $booking->alasan_penolakan }}</textarea>
                    </div>

                    <button type="submit"
                            class="w-full py-3 rounded-xl text-sm font-bold text-white transition hover:-translate-y-0.5"
                            style="background:linear-gradient(135deg,#0284C7,#0369A1);box-shadow:0 4px 14px rgba(2,132,199,0.3)">
                        <i class="fas fa-save mr-2"></i> Simpan Status
                    </button>
                </form>
            </div>
        </div>

        {{-- Alasan penolakan existing --}}
        @if($booking->alasan_penolakan)
        <div class="detail-card">
            <div class="detail-card-header">
                <i class="fas fa-exclamation-circle" style="color:#EF4444"></i>
                <span style="color:#EF4444">Alasan Pembatalan</span>
            </div>
            <div class="detail-card-body">
                <p class="text-sm text-slate-600 leading-relaxed">{{ $booking->alasan_penolakan }}</p>
            </div>
        </div>
        @endif

        {{-- Hubungi via WA --}}
        <a href="https://wa.me/62{{ ltrim($booking->no_hp, '0') }}?text=Halo%20{{ urlencode($booking->nama) }}%2C%20booking%20Anda%20dengan%20kode%20{{ $booking->kode_booking }}%20sudah%20dikonfirmasi!"
           target="_blank"
           class="detail-card flex items-center gap-3 p-4 hover:shadow-md transition group"
           style="display:flex;text-decoration:none">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                 style="background:#DCFCE7">
                <i class="fab fa-whatsapp text-green-600 text-lg"></i>
            </div>
            <div class="flex-1">
                <p class="text-sm font-bold text-slate-700 group-hover:text-green-600 transition">
                    Hubungi Pemesan
                </p>
                <p class="text-xs text-slate-400">via WhatsApp · {{ $booking->no_hp }}</p>
            </div>
            <i class="fas fa-arrow-right text-xs text-slate-300 group-hover:text-green-500 transition"></i>
        </a>

        {{-- Info ringkas --}}
        <div class="detail-card">
            <div class="detail-card-header">
                <i class="fas fa-info-circle"></i>
                <span>Info Cepat</span>
            </div>
            <div class="detail-card-body space-y-3">
                <div class="flex justify-between items-center text-sm">
                    <span class="text-slate-400 text-xs font-semibold uppercase tracking-wider">Dibuat</span>
                    <span class="font-semibold text-slate-700 text-xs">
                        {{ $booking->created_at->format('d M Y, H:i') }}
                    </span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-slate-400 text-xs font-semibold uppercase tracking-wider">Diperbarui</span>
                    <span class="font-semibold text-slate-700 text-xs">
                        {{ $booking->updated_at->format('d M Y, H:i') }}
                    </span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-slate-400 text-xs font-semibold uppercase tracking-wider">Peserta</span>
                    <span class="font-semibold text-slate-700 text-xs">{{ $booking->jumlah_orang }} Orang</span>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
    // Tandai radio yang aktif secara visual
    function onStatusChange(radio) {
        // Reset semua
        document.querySelectorAll('.status-radio-item').forEach(el => {
            el.classList.remove('active');
        });
        document.querySelectorAll('[id^="check-"]').forEach(el => {
            el.classList.add('opacity-0');
        });

        // Aktifkan yang dipilih
        const label = document.getElementById('label-' + radio.value);
        if (label) label.classList.add('active');
        const check = document.getElementById('check-' + radio.value);
        if (check) check.classList.remove('opacity-0');

        // Tampilkan textarea kalau batalkan
        const wrapper = document.getElementById('alasanWrapper');
        wrapper.classList.toggle('hidden', radio.value !== 'cancelled');
    }

    // Klik di label juga trigger radio
    document.querySelectorAll('.status-radio-item').forEach(label => {
        label.addEventListener('click', function() {
            const radio = this.querySelector('input[type="radio"]');
            if (radio) {
                radio.checked = true;
                onStatusChange(radio);
            }
        });
    });
</script>
@endpush