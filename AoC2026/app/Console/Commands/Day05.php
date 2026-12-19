<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

use function Laravel\Prompts\info;

#[Signature('app:day05 {data}')]
#[Description('Load and process the data for AoC 2026 Day 5')]
class Day05 extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Part 1: Microwave buttons
        $f = file($this->argument('data'), FILE_IGNORE_NEW_LINES);
        
        $buttons = collect(explode(' ', $f));
    }
}
