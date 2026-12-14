@props(['c'])
@if ($c['tipe'] === 'flex')
  <span class="match match--flex"><x-ikon n="calendar-clock"/>Jadwal fleksibel</span>
@elseif ($c['tipe'] === 'full')
  <span class="match match--full"><x-ikon n="circle-check"/>{{ $c['teks'] }}</span>
@else
  <span class="match match--part"><x-ikon n="triangle-alert"/>{{ $c['teks'] }}</span>
@endif
