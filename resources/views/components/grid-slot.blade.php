@props(['nama' => 'slot', 'terpilih' => [], 'mode' => 'edit', 'banding' => null, 'mini' => false, 'label' => 'Jadwal', 'nonaktif' => false])
@php use App\Support\Jadwal; @endphp
<div class="slotgrid {{ $mini ? 'slotgrid--mini' : '' }}" {{ $attributes }}>
<table><thead><tr><th></th>@foreach (Jadwal::HARI as $h)<th scope="col">{{ $h }}</th>@endforeach</tr></thead><tbody>
@foreach (Jadwal::SLOT as $sk => $s)
  <tr><th scope="row">{{ $s['label'] }}@unless($mini)<small>{{ $s['jam'] }}</small>@endunless</th>
  @foreach (Jadwal::HARI_PANJANG as $hk => $hp)
    @php $k = "$hk-$sk"; $on = in_array($k, $terpilih); $lbl = "$label: $hp, {$s['label']} {$s['jam']}"; @endphp
    @if ($mode === 'edit')
      <td><label class="slot"><input type="checkbox" name="{{ $nama }}[]" value="{{ $k }}" @checked($on) @disabled($nonaktif) aria-label="{{ $lbl }}"><span></span></label></td>
    @else
      @php
        $cls = 'slot slot--view';
        if ($banding !== null) { if ($on && in_array($k, $banding)) $cls .= ' slot--match'; elseif ($on) $cls .= ' slot--clash'; elseif (in_array($k, $banding)) $cls .= ' slot--mine'; }
      @endphp
      <td><span class="{{ $cls }}" role="img" aria-label="{{ $lbl }}{{ $on ? ' — terpilih' : '' }}">@if($banding === null && $on)<span style="background:var(--color-primary-600);border-color:var(--color-primary-700);color:#fff">✓</span>@else<span></span>@endif</span></td>
    @endif
  @endforeach</tr>
@endforeach
</tbody></table></div>
