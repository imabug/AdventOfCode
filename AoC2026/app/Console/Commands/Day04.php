<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

use function Laravel\Prompts\info;

#[Signature('app:day04 {data}')]
#[Description('Load and process the data for AoC 2026 Day 3')]
class Day04 extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Part 1: Barcodes
        $f = fopen($this->argument('data'), 'r');

    }
}
