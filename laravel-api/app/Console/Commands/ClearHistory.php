<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ClearHistory extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:clear-history';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'ลบประวัติการค้นหาทุก ๆ 60 วัน';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        DB::table('search_sessions')
            ->where('created_at', '<', Carbon::now()->subDays(60))
            ->delete();

        return self::SUCCESS;
    }
}
