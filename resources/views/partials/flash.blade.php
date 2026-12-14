@foreach (['sukses' => 'success', 'galat' => 'error', 'peringatan' => 'warning', 'info' => 'info'] as $kunci => $tipe)
  @if (session($kunci))
    <x-alert :tipe="$tipe">{{ session($kunci) }}</x-alert>
  @endif
@endforeach
