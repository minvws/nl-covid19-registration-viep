<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Screening;
use Illuminate\Console\Command;

class Rescreen extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'screening:rescreen {days} {--dry-run}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set the screening status of users to rescreen if ' .
                             'they have not been screened in the last X days.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $days = (int)$this->argument('days');
        if ($days < 30) {
            $this->error("The number of days must be at least 30.");
            return 1;
        }

        Screening::where('status', Screening::APPROVED)
            ->where('updated_at', '<', now()->subDays($days))
            ->chunk(100, function ($screenings) {
                foreach ($screenings as $screening) {
                    $this->info("Rescreening " . $screening->id);
                    if (!$this->option('dry-run')) {
                        $screening->update([
                            'status' => Screening::RESCREEN,
                            'field_checks' => [],
                            'todo_checks' => [],
                        ]);

                        $screening->histories()->create([
                            'user_id' => null,
                            'action' => 'Rescreen',
                            'remark' => 'Rescreen triggered by cron job',
                        ]);
                    }
                }
            });

        return 0;
    }
}
