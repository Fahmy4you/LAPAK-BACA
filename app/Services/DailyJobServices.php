<?php

namespace App\Services;

use DB;
use Carbon\Carbon;
use App\Models\DailyJob;

class DailyJobServices
{
    public static function run(string $jobName, \Closure $callback): void
    {
        DB::transaction(function () use ($jobName, $callback) {

            $job = DailyJob::where('job_name', $jobName)
                ->lockForUpdate()
                ->first();

            $today = Carbon::today()->toDateString();

            if ($job && $job->last_run_at == $today) {
                return;
            }

            // Jalankan job logic (isinya bebas)
            $callback();

            // Update last run
            DailyJob::updateOrCreate(
                ['job_name' => $jobName],
                ['last_run_at' => $today]
            );
        });
    }
}
