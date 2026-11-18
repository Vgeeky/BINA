@extends('layouts.admin')
@section('title', 'Perkembangan Saya')

@section('content')
<h1 class="h3 mb-1 text-gray-800">Perkembangan Saya</h1>
<div class="text-muted small mb-4">Setelah konseling, ceritakan bagaimana keadaanmu. Dengan begini guru BK tahu apakah ada perubahan dan apa yang masih kamu butuhkan. Isi seperlunya, dan jujur saja.</div>

@include('bk.partials.flash')

<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Isi Perkembangan</h6></div>
            <div class="card-body">
                @if($pertemuan->isEmpty())
                    <div class="alert alert-info mb-0">Belum ada konseling yang tercatat untukmu. Formulir ini bisa diisi setelah kamu konseling dengan guru BK.</div>
                @else
                    @if($errors->any())
                        <div class="alert alert-danger py-2 small">
                            @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
                        </div>
                    @endif
                    <form method="POST" action="{{ route('siswa.perkembangan.store') }}">
                        @csrf

                        <div class="form-group">
                            <label for="journal_id" class="font-weight-bold">Setelah konseling yang mana?</label>
                            <select id="journal_id" name="journal_id" class="form-control" required>
                                @foreach($pertemuan as $p)
                                    <option value="{{ $p->id }}" @selected((string) old('journal_id', $pertemuan->first()->id) === (string) $p->id)>
                                        Pertemuan ke-{{ $p->pertemuan_ke }} · {{ $p->tanggal->translatedFormat('d M Y') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <div class="font-weight-bold mb-1">Bagaimana keadaanmu sekarang?</div>
                            <div class="d-flex flex-wrap" style="gap:.35rem">
                                @foreach(\App\Models\Perkembangan::KONDISI as $n => $label)
                                    <div class="custom-control custom-radio mr-3">
                                        <input type="radio" class="custom-control-input" id="kondisi{{ $n }}" name="kondisi" value="{{ $n }}" @checked((string) old('kondisi') === (string) $n) required>
                                        <label class="custom-control-label" for="kondisi{{ $n }}">{{ $n }} · {{ $label }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="font-weight-bold mb-1">Dibandingkan sebelum konseling, apakah ada perubahan?</div>
                            <div class="d-flex flex-wrap" style="gap:.35rem">
                                @foreach(\App\Models\Perkembangan::PERUBAHAN as $k => $label)
                                    <div class="custom-control custom-radio mr-3">
                                        <input type="radio" class="custom-control-input" id="perubahan_{{ $k }}" name="perubahan" value="{{ $k }}" @checked(old('perubahan') === $k) required>
                                        <label class="custom-control-label" for="perubahan_{{ $k }}">{{ $label }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="sudah_mencoba" class="font-weight-bold">Apa yang sudah kamu coba setelah konseling? <span class="text-muted small font-weight-normal">(opsional)</span></label>
                            <textarea id="sudah_mencoba" name="sudah_mencoba" rows="3" maxlength="1000" class="form-control">{{ old('sudah_mencoba') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="kendala" class="font-weight-bold">Apa yang masih sulit atau kamu butuhkan? <span class="text-muted small font-weight-normal">(opsional)</span></label>
                            <textarea id="kendala" name="kendala" rows="3" maxlength="1000" class="form-control">{{ old('kendala') }}</textarea>
                        </div>

                        <div class="custom-control custom-checkbox mb-3">
                            <input type="checkbox" class="custom-control-input" id="ingin_bertemu" name="ingin_bertemu" value="1" @checked(old('ingin_bertemu'))>
                            <label class="custom-control-label" for="ingin_bertemu">Aku ingin bertemu guru BK lagi</label>
                        </div>

                        <button class="btn btn-success">Kirim</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Riwayat Perkembanganku</h6></div>
            <div class="list-group list-group-flush">
                @forelse($riwayat as $r)
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between flex-wrap">
                            <span>
                                <span class="badge badge-{{ $r->warna }}">{{ $r->perubahan_label }}</span>
                                <span class="small text-muted ml-1">keadaan {{ $r->kondisi }}/5 · {{ $r->kondisi_label }}</span>
                            </span>
                            <small class="text-muted">{{ $r->created_at->translatedFormat('d M Y') }}</small>
                        </div>
                        @if($r->journal)
                            <div class="small text-muted">Setelah pertemuan ke-{{ $r->journal->pertemuan_ke }} ({{ $r->journal->tanggal->translatedFormat('d M Y') }})</div>
                        @endif
                        @if($r->sudah_mencoba) <div class="small mt-1"><strong>Yang kucoba:</strong> {{ $r->sudah_mencoba }}</div> @endif
                        @if($r->kendala) <div class="small"><strong>Yang masih sulit:</strong> {{ $r->kendala }}</div> @endif
                        @if($r->ingin_bertemu) <span class="badge badge-warning mt-1">Ingin bertemu guru BK</span> @endif
                        @if($r->tanggapan)
                            <div class="alert alert-info py-2 small mt-2 mb-0"><i class="fas fa-comment-dots mr-1"></i> <strong>Pesan guru BK:</strong> {{ $r->tanggapan }}</div>
                        @elseif($r->ditinjau_at)
                            <div class="small text-success mt-1"><i class="fas fa-check"></i> Sudah dibaca guru BK</div>
                        @else
                            <div class="small text-muted mt-1">Menunggu dibaca guru BK</div>
                        @endif
                    </div>
                @empty
                    <div class="list-group-item text-center text-muted py-4">Belum ada catatan. Isi setelah konseling.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
