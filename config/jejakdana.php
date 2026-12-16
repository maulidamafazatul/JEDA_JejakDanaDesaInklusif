<?php

return [
    'kelurahan' => 'Karangrejo',
    'kecamatan' => 'Sumbersari',
    'kabupaten' => 'Jember',
    'tahun' => 2026,

    'tahap' => [1 => 'Rencana', 2 => 'Vendor', 3 => 'Fisik', 4 => 'Uji Publik'],

    // Dokumen yang wajib ada sebelum proyek boleh pindah ke tahap berikutnya.
    'dokumen_wajib' => [
        1 => ['Usulan Musrenbang', 'RAB'],
        2 => ['Penetapan Pelaksana', 'Nilai Kontrak'],
        3 => ['Foto Progres', 'Berita Acara Termin'],
        4 => ['Berita Acara Uji Publik'],
    ],

    // Selisih harga terhadap standar (persen).
    'ambang_wajar' => 10,
    'ambang_perhatian' => 25,
];
