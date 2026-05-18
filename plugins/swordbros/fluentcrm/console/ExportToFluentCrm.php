<?php
namespace Swordbros\FluentCrm\Console;

use Illuminate\Console\Command;
use Swordbros\FluentCrm\Classes\FluentCrmer;
use Swordbros\FluentCrm\Models\User;

class ExportToFluentCrm extends Command
{
    protected $name = 'fluentcrm:export';
    protected $description = 'October CMS kullanıcılarını FluentCRM\'e aktarır';

    public function handle()
    {
        $exporter = new FluentCrmer();
        $users = User::all();

        foreach ($users as $user) {
            $response = $exporter->exportUser($user);
            $this->info("User {$user->email} exported: " . $response->status());
        }
    }
}
