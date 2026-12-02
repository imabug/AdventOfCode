<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

use function Laravel\Prompts\info;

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

        $id_hist = array();

        while (($l = fgets($f)) !== false) {
            if (isset($id_hist[(int) $l])) {
                $id_hist[(int) $l]++;
            }
            else {
                $id_hist[(int) $l] = 1;
            };
        }

        $prod = 1;
        $top_three = collect($id_hist)->sortDesc()->slice(0,3);
        foreach ($top_three as $k => $v) {
            $prod *= $k;
        }
        info('Product of top three: ' . $prod);

        // Part 2: Find the three least common IDs
        $prod = 1;
        $bottom_three = collect($id_hist)->sort()->slice(0,3);
        foreach ($bottom_three as $k => $v) {
            $prod *= $k;
        }
        info('Product of bottom three: ' . $prod);
        return 1;
    }
}
