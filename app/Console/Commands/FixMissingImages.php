<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Kamar;

class FixMissingImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:missing-images';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix missing images for rooms';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        Kamar::whereNull('gambar')->get()->each(function ($kamar) {
            $kamar->gambar = 'hotels/kamar_' . $kamar->id . '.jpg';
            $kamar->save();
        });

        $this->info('Missing images fixed successfully.');

        return Command::SUCCESS;
    }
}
