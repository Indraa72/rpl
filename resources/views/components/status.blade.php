@props(['nilai'])
@php
    $peta = [
        'tersedia' => ['lencana-hijau', 'Tersedia'],
        'disewa' => ['lencana-biru', 'Disewa'],
        'perawatan' => ['lencana-kuning', 'Perawatan'],
        'berjalan' => ['lencana-biru', 'Berjalan'],
        'selesai' => ['lencana-hijau', 'Selesai'],
        'batal' => ['lencana-merah', 'Batal'],
        'admin' => ['lencana-kuning', 'Admin'],
        'petugas' => ['lencana', 'Petugas'],
    ];
    [$kelas, $teks] = $peta[$nilai] ?? ['lencana', ucfirst($nilai)];
@endphp
<span class="lencana {{ $kelas }}">{{ $teks }}</span>
