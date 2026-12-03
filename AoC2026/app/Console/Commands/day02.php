<?php

namespace App\Console\Commands;

use ArrayIterator;
use ArrayObject;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use InfiniteIterator;

use function Laravel\Prompts\info;

#[Signature('app:day02 {data}')]
#[Description('Load and process the data for AoC 2026 Day 2')]
class day02 extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Part 1: Find the distance travelled
        $f = fopen($this->argument('data'), 'r');

        $prog = collect(str_split(fgets($f), 1));
        $track = new InfiniteIterator(
            new ArrayIterator(
                new ArrayObject(['r','o','y','g','b','v'])
            )
        );
        $track->rewind();

        $distance = 0;

        foreach ($prog as $k => $v) {
            if ($track->current() == $v) {
                $distance += 6;
            }
            else {
                while ($track->current() != $v) {
                    $track->next();
                    $distance++;
                }
            }
        }
        info('Distance travelled: ' . $distance);

        // Part 2: Rearranged instructions
        $sorted = $prog->sort();
        $track->rewind();
        $distance = 0;

        foreach ($sorted as $k => $v) {
            if ($track->current() == $v) {
                $distance += 6;
            }
            else {
                while ($track->current() != $v) {
                    $track->next();
                    $distance++;
                }
            }
        }
        info('Distance travelled when sorted: ' . $distance);
    }
}
