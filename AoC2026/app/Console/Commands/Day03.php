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
        $f = file($this->argument('data'), FILE_IGNORE_NEW_LINES);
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
        // trees = []
        // with open("app/Console/Data/AoC2026_Day03.txt", "r") as f:
        //     trees = [ln.rstrip() for ln in f.readlines()]

        // squares = 0
        // n_rows = len(trees)
        // n_cols = len(trees[0])
        // for i in range(n_rows):
        //     for j in range(n_cols):
        //         k = 1
        //         while i + k < n_rows and j + k < n_cols:
        //             for l in range(k):
        //                 if trees[i][j + l] == "#" and trees[i + k - l][j] == "#" and trees[i + l][j + k] == "#" and trees[i + k][j + k - l] == "#":
        //                     squares += 1
        //             k += 1
        // print(squares)
        // from https://github.com/edrumm/advent-of-code-2026/blob/master/day3/day3_pt2.py

        $nRotSquares = 0;
        for ($i = 0; $i < $nRow; $i++) {
            for ($j = 0; $j < $nCol; $j++) {
                $k = 1; // Row increment from current position
                while ((($i+$k) < $nRow) && (($j+$k) < $nCol)) {
                    for ($l = 0; $l <= $k; $l++) {
                        if ($forest[$i][$j+$l] == '#' &&
                            $forest[$i+$k-$l][$j] == '#' &&
                            $forest[$i+$l][$j+$k] == '#' &&
                            $forest[$i+$k][$j+$k-$l] == '#') {
                                $nRotSquares++;
                            }
                    }
                    $k++;
                }
            }
        }
        info('Number of rotated tree squares: ' . $nRotSquares);
        info('Number of squares: ' . $nSquares + $nRotSquares);
    }
}
