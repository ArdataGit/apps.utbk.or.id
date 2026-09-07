<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class BlockSubnet extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bot:block-subnet {subnet} {duration=1440}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Block a subnet temporarily (default: 24 hours)';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $subnet = $this->argument('subnet');
        $duration = (int) $this->argument('duration');
        
        // Simpan di cache
        Cache::put('blocked_subnet:' . $subnet, true, now()->addMinutes($duration));
        
        $this->info("Subnet {$subnet} has been blocked for {$duration} minutes.");
        
        return 0;
    }
}
