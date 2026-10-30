{{-- Foto siswa bulat; bila belum ada, huruf awal nama. Variabel: $student, $size (px) --}}
@php
    $size = $size ?? 64;
    $path = $student->profile?->foto_path;
    $v = $student->profile?->updated_at?->timestamp;
@endphp
@if($path)
    <img src="{{ route('foto.siswa', $student) }}?v={{ $v }}" alt="Foto {{ $student->nama_lengkap }}"
         style="width:{{ $size }}px;height:{{ $size }}px;object-fit:cover;border-radius:50%;border:3px solid rgba(255,255,255,.7);background:#fff;">
@else
    <div style="width:{{ $size }}px;height:{{ $size }}px;border-radius:50%;background:rgba(255,255,255,.25);color:#fff;
                display:flex;align-items:center;justify-content:center;font-weight:800;font-size:{{ (int) ($size / 2.4) }}px;border:3px solid rgba(255,255,255,.5);">
        {{ strtoupper(mb_substr($student->nama_lengkap, 0, 1)) }}
    </div>
@endif
