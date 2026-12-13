<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

use function Laravel\Prompts\info;

#[Signature('app:day01 {data}')]
#[Description('Load and process the data for AoC 2023 Day 1')]
class Day01 extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Part 1: Find the calibration values
        $f = file($this->argument('data'), FILE_IGNORE_NEW_LINES);
        $calDoc = collect($f);
        $calNums = collect();

        foreach ($calDoc as $l) {
            // Find all the numbers
            $numbers = Str::matchAll('/\d/', $l);

            // Get the first and last numbers
            $calNums->push(join('', [$numbers->first(), $numbers->last()]));
        }
        info('Sum of calibration values: ' . $calNums->sum());
    }
}
