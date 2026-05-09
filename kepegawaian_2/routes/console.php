<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('update-pangkat-gaji')->everyMinute();

// Artisan::command('inspire', function () {
//     $this->comment(Inspiring::quote());
// })->purpose('Display an inspiring quote')->hourly();


// Artisan::command('update-pangkat-gaji', function() {
//     // $today = Carbon::today();

//     // //Update Pangkat
//     // $pangkatNaik = Pangkat::whereDate('tmt_realisasi', '=', $today->addMonths(4))->get();

//     //     foreach ($pangkatNaik as $pangkat) {
//     //         $pegawai = $pangkat->eselon; 
//     //         Notification::send($pegawai, new NotifikasiKenaikan(
//     //              "{$pegawai->nama} akan naik pangkat ke {$pangkat->golongan_realisasi} pada {$pangkat->tmt_realisasi}."
//     //         ));

//     //         Log::info("Notifikasi dikirim untuk {$pegawai->nama} yang akan naik pangkat ke {$pangkat->golongan_realisasi} pada {$pangkat->tmt_realisasi}.");
//     //     }

//     //     $pangkatUpdate = Pangkat::whereDate('tmt_realisasi', '=', $today)->get();

//     //     foreach ($pangkatUpdate as $pangkat) {
//     //         $pegawai = $pangkat->eselon;

        
//     //         $pangkat->golongan_lama = $pangkat->golongan_realisasi;
//     //         $pangkat->tmt_lama = $pangkat->tmt_realisasi;

//     //         // Naikkan pangkat 1 tingkat
//     //         $pangkat->golongan_realisasi = $pangkat->naikGolongan($pangkat->golongan_realisasi);
//     //         $pangkat->tmt_realisasi = $today->addYears(4); // Set TMT baru 4 tahun berikutnya
//     //         $pangkat->save();

//     //         // Kirim notifikasi kenaikan pangkat
//     //         Notification::send($pegawai, new NotifikasiKenaikan(
//     //             "Selamat! {$pegawai->nama} telah naik pangkat ke {$pangkat->golongan_lama}."
//     //         ));

//     //         Log::info("Pangkat {$pegawai->nama} diupdate ke {$pangkat->golongan_lama}. Golongan berikutnya: {$pangkat->golongan_realisasi}");
//     //     }
//     //     Log::info('Update pangkat otomatis berhasil dijalankan.');

//     // //Update Gaji
//     // $gajiNaik = Gaji::whereDate('tmt_kgb', '=', $today->addMonths(4))->get();

//     // foreach ($gajiNaik as $gaji) {
//     //     $pegawai = $gaji->eselon;
//     //     Notification::send($pegawai, new NotifikasiKenaikan(
//     //         "{$pegawai->nama} akan naik gaji sebesar Rp 200.000 pada {$gaji->tmt_kgb}."
//     //     ));

//     //     Log::info("Notifikasi dikirim untuk {$pegawai->nama} yang akan naik gaji pada {$gaji->tmt_kgb}.");
//     // }

//     // // Update otomatis saat hari TMT KGB
//     // $gajiUpdate = Gaji::whereDate('tmt_kgb', '=', $today)->get();

//     // foreach ($gajiUpdate as $gaji) {
//     //     $pegawai = $gaji->eselon;

//     //     // Update gaji lama dengan gaji baru
//     //     $gaji->gaji_pokok_lama = $gaji->gaji_pokok_baru;

//     //     // Naikkan gaji sebesar 200.000
//     //     $gaji->gaji_pokok_baru = $gaji->naikGaji();
//     //     $gaji->tmt_kgb = $today->addYears(4);
//     //     $gaji->save();

//     //     Notification::send($pegawai, new NotifikasiKenaikan(
//     //         "Selamat! {$pegawai->nama} telah naik gaji menjadi Rp " . number_format($gaji->gaji_pokok_baru, 0, ',', '.') . "."
//     //     ));

//     //     Log::info("Gaji {$pegawai->nama} diupdate ke Rp " . number_format($gaji->gaji_pokok_baru, 0, ',', '.'));
//     // }

//     // Log::info('Update gaji otomatis berhasil dijalankan.');

// })->daily();
