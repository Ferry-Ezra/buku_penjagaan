<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Pangkat;
use App\Models\Gaji;
use App\Models\Eselon;
use App\Notifications\NotifikasiKenaikan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Notification;

class UpdatePangkatGaji extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update-pangkat-gaji';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Memproses kenaikan pangkat dan gaji pegawai berdasarkan tmt_realisasi dan tmt_kgb';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today();

        // Update Pangkat
        $pangkatNaik = Pangkat::whereDate('tmt_realisasi', '=', $today->copy()->addMonths(4))->get();

        foreach ($pangkatNaik as $pangkat) {
            $pegawai = $pangkat->eselon;
            Notification::send($pegawai, new NotifikasiKenaikan(
                "{$pegawai->nama} akan naik pangkat ke {$pangkat->golongan_realisasi} pada {$pangkat->tmt_realisasi}."
            ));

            $this->info("Notifikasi dikirim untuk {$pegawai->nama} yang akan naik pangkat ke {$pangkat->golongan_realisasi} pada {$pangkat->tmt_realisasi}.");
        }

        $pangkatUpdate = Pangkat::whereDate('tmt_realisasi', '=', $today)->get();

        foreach ($pangkatUpdate as $pangkat) {
            $pegawai = $pangkat->eselon;

            $pangkat->golongan_lama = $pangkat->golongan_realisasi;
            $pangkat->tmt_lama = $pangkat->tmt_realisasi;

            // Naikkan pangkat 1 tingkat
            $pangkat->golongan_realisasi = $this->naikGolongan($pangkat->golongan_realisasi);
            $pangkat->tmt_realisasi = $today->addYears(4);

            $pangkat->save();

            Notification::send($pegawai, new NotifikasiKenaikan(
                "Selamat! {$pegawai->nama} telah naik pangkat ke {$pangkat->golongan_lama}."
            ));

            $this->info("Pangkat {$pegawai->nama} diupdate ke {$pangkat->golongan_lama}. Golongan berikutnya: {$pangkat->golongan_realisasi}");
        }

        $this->info('Update pangkat otomatis berhasil dijalankan.');

        // Update Gaji
        $gajiNaik = Gaji::whereDate('tmt_kgb', '=', $today->copy()->addMonths(4))->get();

        foreach ($gajiNaik as $gaji) {
            $pegawai = $gaji->eselon;

            Notification::send($pegawai, new NotifikasiKenaikan(
                "{$pegawai->nama} akan naik gaji sebesar Rp {$gaji->gaji_pokok_baru} pada {$gaji->tmt_kgb}."
            ));

            $this->info("Notifikasi dikirim untuk {$pegawai->nama} yang akan naik gaji pada {$gaji->tmt_kgb}.");
        }

        // Update otomatis saat hari TMT KGB
        // Update otomatis saat hari TMT KGB
        $gajiUpdate = Gaji::whereDate('tmt_kgb', '=', $today)->get();

        foreach ($gajiUpdate as $gaji) {
            $pegawai = $gaji->eselon;

            // Update gaji lama dengan gaji baru
            $gaji_lama = $gaji->gaji_pokok_lama;
            $gaji->gaji_pokok_lama = $gaji->gaji_pokok_baru;

            // Menghitung kenaikan gaji dengan selisih gaji pokok lama dan baru
            $kenaikanGaji = $this->naikGaji($gaji->gaji_pokok_baru, $gaji->gaji_pokok_lama);

            // Mengupdate gaji pokok baru berdasarkan kenaikan
            $gaji->gaji_pokok_baru = $gaji->gaji_pokok_lama + $kenaikanGaji;

            // Update TMT KGB untuk 2 tahun mendatang
            $gaji->tmt_kgb = Carbon::parse($gaji->tmt_kgb)->addYears(2);

            $gaji->save();


            // Kirim notifikasi kepada pegawai
            Notification::send($pegawai, new NotifikasiKenaikan(
                "Selamat! {$pegawai->nama} telah naik gaji sebesar Rp " . number_format($kenaikanGaji, 0, ',', '.') . "."
            ));

            $this->info("Gaji {$pegawai->nama} diupdate ke Rp " . number_format($gaji->gaji_pokok_baru, 0, ',', '.'));

        }


        $this->info('Update gaji otomatis berhasil dijalankan.');
    }

    private function naikGolongan($golongan)
    {
        $golonganMap = [
            'Golongan 1A' => 'Golongan 1B',
            'Golongan 1B' => 'Golongan 1C',
            'Golongan 1C' => 'Golongan 1D',
            'Golongan 1D' => 'Golongan 2A',
            'Golongan 2A' => 'Golongan 2B',
            'Golongan 2B' => 'Golongan 2C',
            'Golongan 2C' => 'Golongan 2d',
            'Golongan 2d' => 'Golongan 3A',
            'Golongan 3A' => 'Golongan 3B',
            'Golongan 3B' => 'Golongan 3C',
            'Golongan 3C' => 'Golongan 3D',
            'Golongan 3D' => 'Golongan 4A',
            'Golongan 4A' => 'Golongan 4B',
            'Golongan 4B' => 'Golongan 4C',
            'Golongan 4C' => 'Golongan 4D',
            'Golongan 4D' => 'Golongan 4D',
        ];
        return $golonganMap[$golongan] ?? $golongan;
    }

    // Perbaikan pada fungsi naikGaji
    private function naikGaji($gaji_pokok_baru, $gaji_pokok_lama)
    {
        return $gaji_pokok_baru - $gaji_pokok_lama; // Menghitung selisih antara gaji pokok baru dan lama
    }
}
