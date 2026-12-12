<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

use function Laravel\Prompts\info;

#[Signature('app:day11 {$data}')]
#[Description('Load and process the data for AoC 2026 Day 11')]
class Day11 extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        //Part 1: Find the locator ID
        // perl -E '
        //   (my $code = join(";",<>)) =~ s/acc/\$acc/g; 
        //    my $acc = 2026; eval $code; say $acc'
        $f = file($this->argument('data'), FILE_IGNORE_NEW_LINES);

        $acc = 2026;
        $instruction = array();
        foreach ($f as $l) {
            // Parse the line
            $instruction = explode(' ', $l);
            switch(count($instruction)) {
                case 5: 
                    // Normal instruction
                    break;
                case 9:
                    // Instruction with conditional
                    break;
                default:
                    break;
            }
        }
    }
}
