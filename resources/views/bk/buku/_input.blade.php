{{-- Form isian satu bagian buku. Variabel: $key, $def, $values (data tersimpan) --}}
@php
    $n = fn ($k) => "s[{$key}]" . $k; // helper nama input
@endphp

@switch($def['type'])

@case('grid')
    @php
        $groups = \App\Support\Buku::groups($def);
        $items = \App\Support\Buku::items($def);
        $hasOpts = collect($groups)->contains(fn ($g) => isset($g['options']));
        $span = 1 + collect($groups)->sum(fn ($g) => isset($g['options']) ? count($g['options']) : 1) + (!empty($def['note']) ? 1 : 0);
    @endphp
    <div class="table-responsive">
    <table class="table table-sm table-bordered mb-0">
        <thead class="thead-light">
            <tr>
                <th rowspan="{{ $hasOpts ? 2 : 1 }}" style="min-width:200px">Aspek</th>
                @foreach($groups as $g)
                    <th class="text-center" colspan="{{ isset($g['options']) ? count($g['options']) : 1 }}">{{ $g['label'] }}</th>
                @endforeach
                @if(!empty($def['note']))<th rowspan="{{ $hasOpts ? 2 : 1 }}" style="min-width:140px">Keterangan</th>@endif
            </tr>
            @if($hasOpts)
                <tr>
                    @foreach($groups as $g)
                        @if(isset($g['options']))
                            @foreach($g['options'] as $optLabel)<th class="text-center small font-weight-normal px-1">{{ $optLabel }}</th>@endforeach
                        @else
                            <th></th>
                        @endif
                    @endforeach
                </tr>
            @endif
        </thead>
        <tbody>
        @foreach($items as $item)
            @if($item['kind'] === 'heading')
                <tr class="table-secondary"><th colspan="{{ $span }}" class="text-uppercase small">{{ $item['label'] }}</th></tr>
            @elseif($item['kind'] === 'sub')
                <tr><td colspan="{{ $span }}" class="font-weight-bold small">{{ $item['label'] }}</td></tr>
            @else
                @php $row = $values[$item['key']] ?? []; @endphp
                <tr>
                    <td class="small {{ $item['indent'] ? 'pl-4' : '' }}">
                        @if($item['kind'] === 'custom')
                            <input type="text" class="form-control form-control-sm" maxlength="120"
                                   name="{{ $n("[{$item['key']}][__label]") }}" value="{{ $row['__label'] ?? '' }}"
                                   placeholder="{{ $def['custom_hint'] ?? 'Isian lain' }}">
                        @else
                            {{ $item['label'] }}
                        @endif
                    </td>
                    @foreach($groups as $gKey => $g)
                        @if(isset($g['options']))
                            @foreach($g['options'] as $optKey => $optLabel)
                                <td class="text-center align-middle px-1">
                                    <input type="radio" class="buku-radio" title="{{ $optLabel }}"
                                           name="{{ $n("[{$item['key']}][{$gKey}]") }}" value="{{ $optKey }}"
                                           @checked(($row[$gKey] ?? null) === (string) $optKey)>
                                </td>
                            @endforeach
                        @else
                            <td><input type="text" class="form-control form-control-sm" maxlength="255" style="min-width:110px"
                                       name="{{ $n("[{$item['key']}][{$gKey}]") }}" value="{{ $row[$gKey] ?? '' }}"></td>
                        @endif
                    @endforeach
                    @if(!empty($def['note']))
                        <td><input type="text" class="form-control form-control-sm" maxlength="255"
                                   name="{{ $n("[{$item['key']}][__note]") }}" value="{{ $row['__note'] ?? '' }}"></td>
                    @endif
                </tr>
            @endif
        @endforeach
        </tbody>
    </table>
    </div>
    @break

@case('table')
    @php $items = \App\Support\Buku::items($def); @endphp
    <div class="table-responsive">
    <table class="table table-sm table-bordered mb-0">
        <thead class="thead-light">
            <tr>
                <th style="width:36px">#</th>
                @if(collect($items)->contains(fn ($it) => $it['label'] || $it['kind'] === 'custom'))<th>Bagian</th>@endif
                @foreach($def['columns'] as $col)<th>{{ $col['label'] }}</th>@endforeach
            </tr>
        </thead>
        <tbody>
        @foreach($items as $i => $item)
            @php $row = $values[$item['key']] ?? []; @endphp
            <tr>
                <td class="text-muted small">{{ $i + 1 }}</td>
                @if(collect($items)->contains(fn ($it) => $it['label'] || $it['kind'] === 'custom'))
                    <td class="small">
                        @if($item['kind'] === 'custom')
                            <input type="text" class="form-control form-control-sm" maxlength="120"
                                   name="{{ $n("[{$item['key']}][__label]") }}" value="{{ $row['__label'] ?? '' }}" placeholder="Bidang lain">
                        @else
                            {{ $item['label'] }}
                        @endif
                    </td>
                @endif
                @foreach($def['columns'] as $cKey => $col)
                    @php $type = $col['type'] ?? 'text'; $name = $n("[{$item['key']}][{$cKey}]"); $val = $row[$cKey] ?? ''; @endphp
                    <td>
                        @if($type === 'select')
                            <select class="custom-select custom-select-sm" name="{{ $name }}">
                                <option value=""></option>
                                @foreach($col['options'] as $ok => $ol)<option value="{{ $ok }}" @selected((string) $val === (string) $ok)>{{ $ol }}</option>@endforeach
                            </select>
                        @elseif($type === 'number')
                            <input type="number" class="form-control form-control-sm" style="min-width:70px" min="{{ $col['min'] ?? 0 }}" max="{{ $col['max'] ?? 999 }}" name="{{ $name }}" value="{{ $val }}">
                        @elseif($type === 'date')
                            <input type="date" class="form-control form-control-sm" name="{{ $name }}" value="{{ $val }}">
                        @else
                            <input type="text" class="form-control form-control-sm" maxlength="255" style="min-width:130px" name="{{ $name }}" value="{{ $val }}">
                        @endif
                    </td>
                @endforeach
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>
    @break

@case('fields')
    @foreach($def['fields'] as $fKey => $f)
        @php $type = $f['type'] ?? 'text'; $name = $n("[{$fKey}]"); $val = $values[$fKey] ?? ''; @endphp
        <div class="form-group">
            <label class="small font-weight-bold mb-1">{{ $f['label'] }}</label>
            @if($type === 'textarea')
                <textarea class="form-control form-control-sm" rows="5" maxlength="3000" name="{{ $name }}">{{ $val }}</textarea>
            @elseif($type === 'radio')
                <div>
                    @foreach($f['options'] as $ok => $ol)
                        <label class="mr-3 mb-0 small"><input type="radio" class="buku-radio" name="{{ $name }}" value="{{ $ok }}" @checked((string) $val === (string) $ok)> {{ $ol }}</label>
                    @endforeach
                </div>
            @elseif($type === 'date')
                <input type="date" class="form-control form-control-sm" style="max-width:200px" name="{{ $name }}" value="{{ $val }}">
            @else
                <input type="text" class="form-control form-control-sm" maxlength="255" name="{{ $name }}" value="{{ $val }}">
            @endif
        </div>
    @endforeach
    @break

@case('lines')
    @foreach($def['items'] as $iKey => $item)
        <div class="mb-3">
            <div class="small font-weight-bold mb-1">{{ $item['label'] }}</div>
            @for($i = 0; $i < $item['n']; $i++)
                <input type="text" class="form-control form-control-sm mb-1" maxlength="255"
                       name="{{ $n("[{$iKey}][{$i}]") }}" value="{{ $values[$iKey][$i] ?? '' }}" placeholder="{{ $i + 1 }}.">
            @endfor
        </div>
    @endforeach
    @break

@endswitch
