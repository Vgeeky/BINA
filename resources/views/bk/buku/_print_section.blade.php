{{-- Cetak satu bagian buku. Variabel: $key, $def, $values --}}
@php
    $box = fn ($on) => $on ? '☑' : '☐';
@endphp
<div class="sec">
<h6 class="sec-title">{{ $def['title'] }}</h6>

@switch($def['type'])

@case('grid')
    @php
        $groups = \App\Support\Buku::groups($def);
        $items = \App\Support\Buku::items($def);
        $hasOpts = collect($groups)->contains(fn ($g) => isset($g['options']));
        $span = 1 + collect($groups)->sum(fn ($g) => isset($g['options']) ? count($g['options']) : 1) + (!empty($def['note']) ? 1 : 0);
    @endphp
    <table class="grid">
        <thead>
            <tr>
                <th rowspan="{{ $hasOpts ? 2 : 1 }}">Aspek</th>
                @foreach($groups as $g)<th colspan="{{ isset($g['options']) ? count($g['options']) : 1 }}">{{ $g['label'] }}</th>@endforeach
                @if(!empty($def['note']))<th rowspan="{{ $hasOpts ? 2 : 1 }}">Keterangan</th>@endif
            </tr>
            @if($hasOpts)
                <tr>
                    @foreach($groups as $g)
                        @if(isset($g['options']))@foreach($g['options'] as $ol)<th class="opt">{{ $ol }}</th>@endforeach
                        @else<th></th>@endif
                    @endforeach
                </tr>
            @endif
        </thead>
        <tbody>
        @foreach($items as $item)
            @if($item['kind'] === 'heading')
                <tr><th colspan="{{ $span }}" class="head">{{ $item['label'] }}</th></tr>
            @elseif($item['kind'] === 'sub')
                <tr><td colspan="{{ $span }}"><strong>{{ $item['label'] }}</strong></td></tr>
            @else
                @php $row = $values[$item['key']] ?? []; @endphp
                <tr>
                    <td class="{{ $item['indent'] ? 'ind' : '' }}">{{ $item['kind'] === 'custom' ? ($row['__label'] ?? '') : $item['label'] }}</td>
                    @foreach($groups as $gKey => $g)
                        @if(isset($g['options']))
                            @foreach($g['options'] as $ok => $ol)<td class="c">{{ ($row[$gKey] ?? null) === (string) $ok ? '✔' : '' }}</td>@endforeach
                        @else
                            <td>{{ $row[$gKey] ?? '' }}</td>
                        @endif
                    @endforeach
                    @if(!empty($def['note']))<td>{{ $row['__note'] ?? '' }}</td>@endif
                </tr>
            @endif
        @endforeach
        </tbody>
    </table>
    @break

@case('table')
    @php
        $items = \App\Support\Buku::items($def);
        $hasLabel = collect($items)->contains(fn ($it) => $it['label'] || $it['kind'] === 'custom');
    @endphp
    <table class="grid">
        <thead><tr><th style="width:24px">No</th>@if($hasLabel)<th></th>@endif @foreach($def['columns'] as $col)<th>{{ $col['label'] }}</th>@endforeach</tr></thead>
        <tbody>
        @foreach($items as $i => $item)
            @php $row = $values[$item['key']] ?? []; @endphp
            <tr class="tall">
                <td class="c">{{ $i + 1 }}</td>
                @if($hasLabel)<td>{{ $item['kind'] === 'custom' ? ($row['__label'] ?? '') : $item['label'] }}</td>@endif
                @foreach($def['columns'] as $cKey => $col)
                    @php $v = $row[$cKey] ?? ''; if (($col['type'] ?? '') === 'date' && $v) { $v = \Carbon\Carbon::parse($v)->translatedFormat('d F Y'); } @endphp
                    <td>{{ $v }}</td>
                @endforeach
            </tr>
        @endforeach
        </tbody>
    </table>
    @break

@case('fields')
    @if(!empty($def['note']) && is_string($def['note']))<p class="muted">{{ $def['note'] }}</p>@endif
    <table class="plain">
        @foreach($def['fields'] as $fKey => $f)
            @php $v = $values[$fKey] ?? null; @endphp
            <tr>
                <td style="width:38%">{{ $f['label'] }}</td>
                <td class="{{ in_array($f['type'] ?? 'text', ['text', 'date']) ? 'dots' : '' }}">
                    @if(($f['type'] ?? 'text') === 'radio')
                        @foreach($f['options'] as $ok => $ol)<span class="mr">{{ $box((string) $v === (string) $ok) }} {{ $ol }}</span>@endforeach
                    @elseif(($f['type'] ?? '') === 'date')
                        {{ $v ? \Carbon\Carbon::parse($v)->translatedFormat('d F Y') : '' }}
                    @else
                        {!! nl2br(e($v)) !!}
                    @endif
                    @if(($f['type'] ?? '') === 'textarea' && blank($v))<div class="blank-lines"></div>@endif
                </td>
            </tr>
        @endforeach
    </table>
    @break

@case('lines')
    @foreach($def['items'] as $iKey => $item)
        <div class="lines-label">{{ $item['label'] }}</div>
        @for($i = 0; $i < $item['n']; $i++)
            <div class="line">{{ $values[$iKey][$i] ?? '' }}</div>
        @endfor
    @endforeach
    @break

@endswitch
@if(!empty($def['legend']))<div class="muted">Keterangan: {{ $def['legend'] }}</div>@endif
</div>
