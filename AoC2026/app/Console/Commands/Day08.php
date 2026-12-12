<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

use function Laravel\Prompts\info;

#[Signature('app:day08 {data}')]
#[Description('Load and process the data for AoC 2026 Day 8')]
class Day08 extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Part 1: Find the password
        $f = file($this->argument('data'), FILE_IGNORE_NEW_LINES);
        
        // Get the seed
        [, $seed] = explode(": ", $f[0]);
        // Get the password start position
        [, $pwStart] = explode(": ", $f[1]);
        // Get the password length
        [, $pwLen] = explode(": ", $f[2]);

        $seedLen = $pwLen + $pwStart;
        for ($i = 0; $i < $seedLen; $i++) {
            $seed = implode('', [$seed, strrev(substr($seed, $i, $i+1))]);
        }

        $pw = substr($seed, $pwStart-1,$pwLen);
        info('Part 1 Password: ' . $pw);

        // Part 2: Add 100000000000000 to password start
        // Brute force method doesn't work.
        // $pwStart += 100000000000000;
        // $seedLen = $pwLen + $pwStart;
        // [, $seed] = explode(": ", $f[0]);

        // for ($i = 0; $i < $seedLen; $i++) {
        //     $seed = implode('', [$seed, strrev(substr($seed, $i, $i+1))]);
        // }
        // $pw = substr($seed, $pwStart-1,$pwLen);
        info('Part 2 Password: ' . $pw);
    }
}
