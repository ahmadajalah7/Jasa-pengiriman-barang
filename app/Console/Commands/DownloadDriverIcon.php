<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

class DownloadDriverIcon extends Command
{
    protected $signature = 'icon:download-driver';
    protected $description = 'Download driver icon into public/icons folder';

    public function handle()
    {
        $folder = public_path('icons');
        $filename = $folder . '/driver.png';
        $url = 'https://cdn-icons-png.flaticon.com/512/1995/1995526.png';

        if (!File::exists($folder)) {
            File::makeDirectory($folder, 0755, true);
            $this->info("Folder 'public/icons' created.");
        }

        if (!File::exists($filename)) {
            $response = Http::get($url);
            File::put($filename, $response->body());
            $this->info("Icon downloaded to: public/icons/driver.png");
        } else {
            $this->info("Icon already exists at: public/icons/driver.png");
        }

        return 0;
    }
}
