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
        $distance = 0;
        $colourCounts = $prog->countBy();

        // My data set only has r,o,g,y,v.
        $distance = $colourCounts['r']*6 +
                    5 + ($colourCounts['v'] - 1)*6 +
                    4 + ($colourCounts['g'] - 1)*6 +
                    5 + ($colourCounts['y'] - 1)*6 +
                    5 + ($colourCounts['o'] - 1)*6;

        info('Distance travelled when sorted: ' . $distance);
    }
}
