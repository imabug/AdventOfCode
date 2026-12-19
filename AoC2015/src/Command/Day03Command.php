<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'Day03',
    description: 'Load and process the data for AoC 2015 Day 3',
)]
class Day03Command{
    public function __invoke(
        SymfonyStyle $io,
        #[Argument('Location of data file')] string $data,
        OutputInterface $output,
    ): int {
        $f = fopen($data, 'r');

        $i = 0;
        $j = 0;
        $grid = array();
        $grid[0][0] = 1;
        while (($dir = fgetc($f)) != false) {
            switch ($dir) {
                case '^':
                    // Move north/up
                    $i++;
                    break;
                case 'v':
                    $i--;
                    // Move south/down
                    break;
                case '<':
                    $j--;
                    // Move west/left
                    break;
                case '>':
                    $j++;
                    // Move east/right
                    break;
            }
            if (isset($grid[$i][$j])) {
                $grid[$i][$j]++;
            }
            else {
                $grid[$i][$j] = 1;
            }
        }

        $lucky = 0;
        foreach ($grid as $y => $row) {
            foreach ($row as $x => $v) {
                if ($v >= 1) $lucky++;
            }
        }

        $output->writeln($lucky . ' houses got at least 1 present.');

        // Part 2: Santa and RoboSanta

        fseek($f, 0); // Go back to the start of the data file
        $grid = array(); // Reinitialize the grid of houses
        $santa_i = 0;
        $santa_j = 0;
        $robo_i = 0;
        $robo_j = 0;
        while (($dir = fgetc($f)) != false) {
            // Santa goes first
            switch ($dir) {
                case '^':
                    // Move north/up
                    $santa_i++;
                    break;
                case 'v':
                    $santa_i--;
                    // Move south/down
                    break;
                case '<':
                    $santa_j--;
                    // Move west/left
                    break;
                case '>':
                    $santa_j++;
                    // Move east/right
                    break;
            }
            if (isset($grid[$santa_i][$santa_j])) {
                $grid[$santa_i][$santa_j]++;
            }
            else {
                $grid[$santa_i][$santa_j] = 1;
            }

            // Now RoboSanta's turn
            if (($dir = fgetc($f)) != false) {
                switch ($dir) {
                    case '^':
                        // Move north/up
                        $robo_i++;
                        break;
                    case 'v':
                        $robo_i--;
                        // Move south/down
                        break;
                    case '<':
                        $robo_j--;
                        // Move west/left
                        break;
                    case '>':
                        $robo_j++;
                        // Move east/right
                        break;
                }
                if (isset($grid[$robo_i][$robo_j])) {
                    $grid[$robo_i][$robo_j]++;
                }
                else {
                    $grid[$robo_i][$robo_j] = 1;
                }
            }
        }

        $lucky = 0;
        foreach ($grid as $y => $row) {
            foreach ($row as $x => $v) {
                if ($v >= 1) $lucky++;
            }
        }

        $output->writeln($lucky . ' houses got at at least 1 present from Santa and RoboSanta.');
        return Command::SUCCESS;
    }
}
