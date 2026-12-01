<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:day01 {data}')]
#[Description('Load and process the data for AoC 2026 Day 1')]
class Day01 extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        // Part 1: Find the three most common IDs
        $f = fopen($this->argument('data'), 'r');

        while (($l = fgets($f)) !== false) {
            $id[] = (int) $l;
        }

        $id_collect = collect($id);
        $id_collect->sort();
    }
}
