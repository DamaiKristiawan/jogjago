@extends('layouts.app')
@section('title', 'Konfirmasi Pembayaran — JogJAGO Travel')

@push('styles')
<style>
    .upload-zone {
        border: 2px dashed #E2E8F0; border-radius: 0.75rem;
        cursor: pointer; transition: all 0.25s;
        min-height: 150px;
        display: flex; align-items: center; justify-content: center;
        background: #F8FAFC;
    }
    .upload-zone:hover, .upload-zone.over {
        border-color: #0284C7; background: #EFF6FF;
    }
    .upload-zone.filled {
        border-style: solid; border-color: #0284C7; background: #EFF6FF;
    }
    .copy-btn { transition: all 0.2s; }
    .copy-btn:active { transform: scale(0.95); }
</style>
@endpush

@section('content')

{{-- HEADER --}}
<section class="bg-primary pt-28 pb-12 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10"
         style="background-image:repeating-linear-gradient(45deg,#fff 0,#fff 1px,transparent 0,transparent 50%);background-size:30px 30px"></div>
    <div class="relative z-10 max-w-3xl mx-auto px-6">
        <h1 class="text-white font-bold text-3xl md:text-4xl">Konfirmasi Pembayaran</h1>
        <p class="text-xs font-bold tracking-widest uppercase mt-2"
           style="color:#F97316">Kode Pesanan: {{ $booking->kode_booking }}</p>
    </div>
</section>

{{-- STEP --}}
<div class="bg-white border-b border-slate-200 sticky top-16 z-30">
    <div class="max-w-3xl mx-auto px-6 py-4">
        <div class="flex items-center">
            @foreach([['1','Pesan',false,true],['2','Konfirmasi',false,true],['3','Selesai',false,false]] as [$n,$label,$active,$done])
            <div class="flex items-center gap-2 {{ $loop->last ? '' : 'flex-1' }}">
                <div class="w-8 h-8 rounded-full border-2 flex items-center justify-center text-xs font-bold flex-shrink-0
                            {{ $loop->index === 1 ? 'bg-primary border-primary text-white' : ($loop->index === 0 ? 'bg-green-500 border-green-500 text-white' : 'bg-white border-slate-200 text-slate-300') }}">
                    {{ $loop->index === 0 ? '✓' : $n }}
                </div>
                <span class="text-xs font-bold tracking-widest uppercase hidden sm:block
                             {{ $loop->index <= 1 ? 'text-slate-700' : 'text-slate-300' }}">
                    {{ $label }}
                </span>
            </div>
            @if(!$loop->last)
            <div class="flex-1 h-0.5 mx-3 {{ $loop->index === 0 ? 'bg-primary' : 'bg-slate-100' }}"></div>
            @endif
            @endforeach
        </div>
    </div>
</div>

<section class="py-12" style="background:#F8FAFC">
    <div class="max-w-3xl mx-auto px-6 space-y-5">

        {{-- Ringkasan Pesanan --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
            <h2 class="font-bold text-slate-800 mb-5 flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg flex items-center justify-center" style="background:#DBEAFE">
                    <i class="fas fa-receipt text-xs text-primary"></i>
                </div>
                Ringkasan Pesanan
            </h2>

            <div class="grid grid-cols-2 gap-x-6 gap-y-3 text-sm">
                @foreach([
                    ['Paket Wisata',   $booking->paketWisata->nama],
                    ['Durasi',         $booking->paketWisata->durasi],
                    ['Nama Pemesan',   $booking->nama],
                    ['No. WhatsApp',   $booking->no_hp],
                    ['Tanggal Wisata', \Carbon\Carbon::parse($booking->tanggal_wisata)->format('d M Y')],
                    ['Jumlah Peserta', $booking->jumlah_orang . ' Orang'],
                ] as [$k,$v])
                <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">{{ $k }}</div>
                <div class="font-semibold text-slate-800 text-sm">{{ $v }}</div>
                @endforeach
            </div>

            <div class="mt-5 pt-5 flex justify-between items-center border-t border-slate-100">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Pembayaran</span>
                <span class="font-bold text-2xl text-accent">
                    Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                </span>
            </div>
        </div>

        {{-- Info Rekening --}}
        <div class="rounded-2xl p-6 shadow-sm border border-slate-100 bg-primary">
            <p class="text-xs font-bold tracking-widest uppercase mb-4"
               style="color:rgba(255,255,255,0.5)">
                <i class="fas fa-university mr-2"></i> Transfer ke Rekening
            </p>

            <div class="space-y-3">
                @foreach([['Bank BCA','1234567890'],['Bank BRI','0987654321']] as [$bank,$norek])
                <div class="flex items-center justify-between p-4 rounded-xl"
                     style="background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.12)">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest mb-1"
                           style="color:rgba(255,255,255,0.45)">{{ $bank }}</p>
                        <p class="font-mono text-xl font-bold tracking-wider text-white">{{ $norek }}</p>
                        <p class="text-xs mt-0.5" style="color:rgba(255,255,255,0.35)">a.n. JogJAGO Travel</p>
                    </div>
                    <button onclick="copyText('{{ $norek }}', this)"
                            class="copy-btn px-3 py-2 rounded-lg text-xs font-bold tracking-wider uppercase"
                            style="border:1px solid rgba(249,115,22,0.4);color:#F97316">
                        Salin
                    </button>
                </div>
                @endforeach

                {{-- Nominal --}}
                <div class="flex items-center justify-between p-4 rounded-xl mt-1"
                     style="background:rgba(249,115,22,0.12);border:1px solid rgba(249,115,22,0.3)">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest mb-1" style="color:rgba(249,115,22,0.7)">
                            Nominal Transfer
                        </p>
                        <p class="font-bold text-2xl" style="color:#F97316">
                            Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                        </p>
                    </div>
                    <button onclick="copyText('{{ $booking->total_harga }}', this)"
                            class="copy-btn px-3 py-2 rounded-lg text-xs font-bold tracking-wider uppercase"
                            style="border:1px solid rgba(249,115,22,0.4);color:#F97316">
                        Salin
                    </button>
                </div>
            </div>

            <p class="text-xs mt-4" style="color:rgba(255,255,255,0.3);line-height:1.7">
                ↳ Transfer sesuai nominal, lalu upload screenshot bukti transfer di bawah.
            </p>
        </div>

        {{-- Upload Bukti --}}
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
            <h2 class="font-bold text-slate-800 mb-2 flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg flex items-center justify-center" style="background:#DBEAFE">
                    <i class="fas fa-upload text-xs text-primary"></i>
                </div>
                Upload Bukti Transfer
            </h2>
            <p class="text-xs text-slate-400 mb-5">JPG, PNG, atau PDF · Maksimal 2MB</p>

            <form action="{{ route('booking.upload', $booking->id) }}" method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="upload-zone text-center p-8 mb-4" id="uploadZone"
                     onclick="document.getElementById('fileInput').click()"
                     ondragover="event.preventDefault();this.classList.add('over')"
                     ondragleave="this.classList.remove('over')"
                     ondrop="event.preventDefault();this.classList.remove('over');handleFile(event.dataTransfer.files[0])">
                    <div id="uploadPlaceholder">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center mx-auto mb-3"
                             style="background:#DBEAFE">
                            <i class="fas fa-cloud-upload-alt text-primary text-xl"></i>
                        </div>
                        <p class="font-semibold text-slate-700 text-sm">Klik atau drag file ke sini</p>
                        <p class="text-xs text-slate-400 mt-1">JPG · PNG · PDF</p>
                    </div>
                    <div id="uploadPreview" class="hidden">
                        <img id="previewImg" src="" class="max-h-40 mx-auto rounded-xl mb-2">
                        <p class="text-xs font-bold text-primary" id="namaFile"></p>
                        <p class="text-xs text-slate-400 mt-1">Klik untuk ganti file</p>
                    </div>
                </div>

                <input type="file" id="fileInput" name="bukti_pembayaran"
                       accept=".jpg,.jpeg,.png,.pdf" class="hidden"
                       onchange="handleFile(this.files[0])">

                @error('bukti_pembayaran')
                <p class="text-red-500 text-xs mb-3">{{ $message }}</p>
                @enderror

                <button type="submit" id="submitBtn" disabled
                        class="w-full py-4 rounded-full font-bold text-sm tracking-wider uppercase transition opacity-50"
                        style="background:#F97316;color:white;cursor:not-allowed">
                    <i class="fas fa-paper-plane mr-2"></i> Kirim Bukti Pembayaran
                </button>
            </form>
        </div>

        {{-- Info verifikasi --}}
        <div class="flex gap-3 p-4 rounded-xl text-xs font-medium"
             style="background:#EFF6FF;border:1.5px solid #BFDBFE;color:#1D4ED8">
            <i class="fas fa-clock mt-0.5 flex-shrink-0"></i>
            <p>Tim JogJAGO akan memverifikasi pembayaran dalam <strong>1×24 jam</strong> dan mengirim konfirmasi via WhatsApp ke <strong>{{ $booking->no_hp }}</strong>.</p>
        </div>

    </div>
</section>

@endsection

@push('scripts')
<script>
function copyText(text, btn) {
    navigator.clipboard.writeText(text).then(() => {
        const orig = btn.textContent;
        btn.textContent = '✓ Disalin';
        btn.style.color = '#22C55E';
        setTimeout(() => { btn.textContent = orig; btn.style.color = '#F97316'; }, 2000);
    });
}

function handleFile(file) {
    if (!file) return;
    document.getElementById('uploadZone').classList.add('filled');
    document.getElementById('namaFile').textContent = file.name;

    const btn = document.getElementById('submitBtn');
    btn.disabled = false;
    btn.classList.remove('opacity-50');
    btn.style.cursor = 'pointer';
    btn.style.boxShadow = '0 8px 20px rgba(249,115,22,0.35)';

    if (file.type.startsWith('image/')) {
        const r = new FileReader();
        r.onload = e => {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('previewImg').classList.remove('hidden');
        };
        r.readAsDataURL(file);
    } else {
        document.getElementById('previewImg').classList.add('hidden');
    }

    document.getElementById('uploadPlaceholder').classList.add('hidden');
    document.getElementById('uploadPreview').classList.remove('hidden');

    const dt = new DataTransfer();
    dt.items.add(file);
    document.getElementById('fileInput').files = dt.files;
}
</script>
@endpush