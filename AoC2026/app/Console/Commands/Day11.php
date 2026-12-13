<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

use function Laravel\Prompts\info;

#[Signature('app:day11 {data}')]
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
        // from https://www.reddit.com/r/adventofcode/s/LtQSchMEg3
        $f = file($this->argument('data'), FILE_IGNORE_NEW_LINES);

        $acc = 2026;
        $instruction = array();
        foreach ($f as $l) {
            $instr = '';
            // Break up the instruction line into separate elements
            $instruction = explode(' ', $l);
            // Parse the line
            // Look for an 'if' in the instruction
            if (count($instruction) <= 5) {
                // Regular instruction
                // Reassemble the instruction
                $instr = implode('', [$instruction[2], $instruction[3], $instruction[4]]);
                $instr = str_replace('acc', '$acc', $instr);
                $acc = eval('return (' . $instr . ');');
            }
            else {
                // Instruction contains an if statement
                // Reassemble the instruction
                $instr = implode('', [$instruction[2], $instruction[3], $instruction[4]]);
                $instr = str_replace('acc', '$acc', $instr);
                switch($instruction[7]) {
                    case '<':
                        if ($acc < (int) $instruction[8]) {
                            $acc = eval('return (' . $instr . ');');
                        }
                        break;
                    case '>':
                        if ($acc > (int) $instruction[8]) {
                            $acc = eval('return (' . $instr . ');');
                        }
                        break;
                    default:
                        break;
                }
            }
        }
        info('Location ID: ' . $acc);
    }
}
