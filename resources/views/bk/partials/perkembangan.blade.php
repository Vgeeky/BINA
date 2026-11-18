{{-- Linimasa perkembangan siswa. Variabel: $items (Collection Perkembangan, terbaru dulu) --}}
@php [$trenTeks, $trenWarna, $trenIkon] = \App\Models\Perkembangan::tren($items->sortBy('id')->values()); @endphp

<div class="px-3 pt-3 pb-2 d-flex justify-content-between align-items-center flex-wrap">
    <span class="small text-muted">{{ $items->count() }} catatan dari siswa</span>
    <span class="badge badge-{{ $trenWarna }}"><i class="fas {{ $trenIkon }}"></i> {{ $trenTeks }}</span>
</div>

<div class="list-group list-group-flush">
    @foreach($items as $r)
        <div class="list-group-item {{ $r->perlu_perhatian ? 'bg-light' : '' }}">
            <div class="d-flex justify-content-between flex-wrap">
                <span>
                    <span class="badge badge-{{ $r->warna }}">{{ $r->perubahan_label }}</span>
                    <span class="small ml-1">keadaan <strong>{{ $r->kondisi }}/5</strong> ({{ $r->kondisi_label }})</span>
                    @if($r->ingin_bertemu) <span class="badge badge-warning ml-1">Ingin bertemu lagi</span> @endif
                </span>
                <small class="text-muted">{{ $r->created_at->translatedFormat('d M Y') }}</small>
            </div>
            @if($r->journal)
                <div class="small text-muted">Setelah pertemuan ke-{{ $r->journal->pertemuan_ke }} ({{ $r->journal->tanggal->translatedFormat('d M Y') }})</div>
            @endif
            @if($r->sudah_mencoba) <div class="small mt-1"><strong>Yang dicoba:</strong> {{ $r->sudah_mencoba }}</div> @endif
            @if($r->kendala) <div class="small"><strong>Yang masih sulit:</strong> {{ $r->kendala }}</div> @endif

            <form method="POST" action="{{ route('bk.perkembangan.tinjau', $r) }}" class="mt-2">
                @csrf @method('PUT')
                <div class="input-group input-group-sm">
                    <input name="tanggapan" value="{{ $r->tanggapan }}" maxlength="1000" class="form-control" placeholder="Balasan untuk siswa (opsional)">
                    <div class="input-group-append">
                        <button class="btn btn-{{ $r->ditinjau_at ? 'outline-secondary' : 'primary' }}">{{ $r->ditinjau_at ? 'Simpan' : 'Tandai ditinjau' }}</button>
                    </div>
                </div>
                @if($r->ditinjau_at)
                    <div class="small text-success mt-1"><i class="fas fa-check"></i> Ditinjau {{ $r->ditinjau_at->translatedFormat('d M Y') }}@if($r->peninjau) oleh {{ $r->peninjau->name }}@endif</div>
                @endif
            </form>
        </div>
    @endforeach
</div>
