<?php

namespace App\Console\Commands;

use App\Services\ArisanPeriodeService;
use Illuminate\Console\Command;

class PerbaruiPeriodeArisan extends Command
{
    protected $signature = 'arisan:perbarui-periode';

    protected $description = 'Tutup periode arisan yang sudah lewat satu tahun dan buka periode baru';

    public function handle(ArisanPeriodeService $service): int
    {
        $baru = $service->perbarui();

        if ($baru) {
            $this->info('Periode lama ditutup. Periode baru: ' . $baru->nama);
        } else {
            $this->info('Tidak ada periode yang perlu diganti.');
        }

        return self::SUCCESS;
    }
}
