<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('gdrive:auth')]
#[Description('Prepare the local Google Drive OAuth flow')]
class GoogleDriveAuthCommand extends Command
{
    public function handle(): int
    {
        if (! app()->environment('local')) {
            $this->error(config('wbs.google_drive.auth.local_only'));

            return self::FAILURE;
        }

        if (
            blank(config('services.google_drive.client_id')) ||
            blank(config('services.google_drive.client_secret'))
        ) {
            $this->error(config('wbs.google_drive.auth.credentials_missing'));

            return self::FAILURE;
        }

        $this->components->info(config('wbs.google_drive.auth.open_url'));
        $this->line(route('google-drive.connect'));
        $this->newLine();
        $this->comment(config('wbs.google_drive.auth.server_required'));
        $this->comment(str_replace(
            ':uri',
            route('google-drive.callback'),
            config('wbs.google_drive.auth.callback_uri'),
        ));
        $this->comment(config('wbs.google_drive.auth.saved_to_env'));
        $this->comment(config('wbs.google_drive.auth.verify'));

        return self::SUCCESS;
    }
}
