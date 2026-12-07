<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

use function Laravel\Prompts\info;

#[Signature('app:day03 {data}')]
#[Description('Load and process the data for AoC 2026 Day 3')]
class Day03 extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $forest = array();
        $trees = array();
        $nSquares = 0;
        $nRow = 0;
        $nCol = 0;
        
        // Part 1: Find trees in grid aligned squares
        $f = file($this->argument('data'), FILE_IGNORE_NEW_LINES|FILE_IGNORE_NEW_LINES);
        // Convert to a regular 2D array.

        foreach ($f as $row) {
            $forest[] = str_split($row, 1);
        }

        // Test cases
        // $forest = [['#','.','#','.','#'],
        //            ['.','.','.','.','.'],
        //            ['#','.','#','.','#'],
        //            ['.','.','.','.','.'],
        //            ['#','.','#','.','#']];
        // $forest = [['#','#','#','#','#'],
        //            ['#','#','#','#','#'],
        //            ['#','#','#','#','#'],
        //            ['#','#','#','#','#'],
        //            ['#','#','#','#','#']];
        // $forest = [['#','.','#','#','#'],
        //            ['.','#','#','.','#'],
        //            ['#','#','.','#','#'],
        //            ['.','#','.','#','.'],
        //            ['.','#','#','.','#']];
        // $forest = [['#','.','.','.','#'],
        //            ['.','.','.','.','.'],
        //            ['.','.','#','.','#'],
        //            ['.','.','.','.','.'],
        //            ['#','.','#','.','#']];
        
        // Get the size of the forest.  Assume each row is the same length.
        $nRow = count($forest);
        $nCol = count($forest[0]);

        info('Forest dimensions: ' . $nRow . 'x' . $nCol);

        for ($i = 0; $i < $nRow; $i++) {
            for ($j = 0; $j < $nCol; $j++) {
                if ($forest[$i][$j] == '#') {
                    // Tree here.  Check for trees in the remaining possible corners
                    $trees[] = [$i, $j];
                    $end = min($nRow - $i, $nCol - $j);

                    for ($k = 1; $k < $end; $k++) {
                        if ((($i+$k) < ($nRow)) || (($j+$k) < $nCol)) {
                            if (($forest[$i+$k][$j+$k] == '#') &&
                                ($forest[$i+$k][$j] == '#') &&
                                ($forest[$i][$j+$k] == '#')) {
                                    $nSquares++;
                            }
                        }
                    }
                }
            }
        }
        info('Number of tree squares: ' . $nSquares);

        // Part 2: Find trees in grid aligned squares allowing for rotation
        $nSquares = 0;
        for ($i = 0; $i < $nRow; $i++) {
            for ($j = 0; $j < $nCol; $j++) {
                if ($forest[$i][$j] == '#') {
                    // Tree here.
                    $k = 1;
                    while ((($i+$k) < $nRow) && (($j+$k) < $nCol)) {
                        for ($l = 0; $l < $k; $l++) {
                            if (($forest[$i][$j+$l] == '#') &&
                                ($forest[$i+$l][$j+$k] == '#') &&
                                ($forest[$i+$k][$j+$k-$l] == '#') &&
                                ($forest[$i+$k-$l][$j] == '#')) {
                                    $nSquares++;
                            }
                        }
                        $k++;
                    }
                }
            }
        }
        info('Number of rotated tree squares: ' . $nSquares);
    }
}
