{{-- Variabel: $soal (MateriSoal baru/ada), $action, $method (POST|PUT), $tombol --}}
@php $opsi = old('opsi', $soal->opsi ?? ['', '', '', '']); $benar = old('jawaban_benar', $soal->jawaban_benar ?? null); @endphp
<form method="POST" action="{{ $action }}">
    @csrf
    @if(($method ?? 'POST') !== 'POST') @method($method) @endif

    <div class="form-group">
        <label>Pertanyaan</label>
        <textarea name="pertanyaan" rows="2" class="form-control @error('pertanyaan') is-invalid @enderror" required>{{ old('pertanyaan', $soal->pertanyaan) }}</textarea>
        @error('pertanyaan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <label class="mb-1">Pilihan jawaban <span class="small text-muted">(pilih lingkaran untuk jawaban yang benar)</span></label>
    @foreach(range(0, 3) as $k)
        <div class="input-group mb-2">
            <div class="input-group-prepend">
                <div class="input-group-text">
                    <input type="radio" name="jawaban_benar" value="{{ $k }}" @checked((string) $benar === (string) $k) required aria-label="Jawaban benar {{ chr(65 + $k) }}">
                    <span class="ml-2 font-weight-bold">{{ chr(65 + $k) }}</span>
                </div>
            </div>
            <input name="opsi[{{ $k }}]" value="{{ $opsi[$k] ?? '' }}" class="form-control" required maxlength="300">
        </div>
    @endforeach
    @error('opsi') <div class="text-danger small">{{ $message }}</div> @enderror
    @error('opsi.*') <div class="text-danger small">{{ $message }}</div> @enderror
    @error('jawaban_benar') <div class="text-danger small">{{ $message }}</div> @enderror

    <div class="form-group mt-3">
        <label>Pembahasan <span class="small text-muted">(opsional; tampil setelah siswa mengerjakan)</span></label>
        <textarea name="penjelasan" rows="2" class="form-control">{{ old('penjelasan', $soal->penjelasan) }}</textarea>
    </div>

    <button class="btn btn-primary btn-sm">{{ $tombol }}</button>
</form>
