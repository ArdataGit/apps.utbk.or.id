<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class BotStats extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bot:stats {--lines=100}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Show bot attack statistics from logs';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $lines = $this->option('lines');
        $logFile = storage_path('logs/laravel.log');
        
        if (!File::exists($logFile)) {
            $this->error('Log file not found!');
            return 1;
        }
        
        // Baca log file
        $command = "tail -n {$lines} {$logFile} | grep -i 'blocked'";
        $output = shell_exec($command);
        
        if (empty($output)) {
            $this->info('No blocked requests found in recent logs.');
            return 0;
        }
        
        // Parse IP addresses
        preg_match_all('/(\d+\.\d+\.\d+\.\d+)/', $output, $matches);
        $ips = $matches[1] ?? [];
        
        if (empty($ips)) {
            $this->info('No IP addresses found.');
            return 0;
        }
        
        // Count occurrences
        $ipCounts = array_count_values($ips);
        arsort($ipCounts);
        
        // Analyze subnets
        $subnets = [];
        foreach ($ips as $ip) {
            $parts = explode('.', $ip);
            $subnet = $parts[0] . '.' . $parts[1] . '.' . $parts[2] . '.';
            $subnets[] = $subnet;
        }
        $subnetCounts = array_count_values($subnets);
        arsort($subnetCounts);
        
        // Display results
        $this->info('=== Bot Attack Statistics ===');
        $this->newLine();
        
        $this->info('Top 10 Blocked IPs:');
        $count = 0;
        foreach ($ipCounts as $ip => $total) {
            if ($count++ >= 10) break;
            $this->line("  {$ip}: {$total} requests");
        }
        
        $this->newLine();
        $this->info('Top 10 Blocked Subnets:');
        $count = 0;
        foreach ($subnetCounts as $subnet => $total) {
            if ($count++ >= 10) break;
            $this->line("  {$subnet}x: {$total} requests");
        }
        
        $this->newLine();
        $this->info('Total blocked requests: ' . count($ips));
        $this->info('Unique IPs blocked: ' . count($ipCounts));
        $this->info('Unique subnets: ' . count($subnetCounts));
        
        return 0;
    }
}
