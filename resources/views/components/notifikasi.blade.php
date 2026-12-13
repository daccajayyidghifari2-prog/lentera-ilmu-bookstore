@props(['tipe' => 'success', 'pesan' => ''])

<div class="alert alert-{{ $tipe }}" role="alert">
    {{ $pesan }}
</div>
