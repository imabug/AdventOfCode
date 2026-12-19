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

        $output->writeln($lucky . ' houses got more than 1 present.');

        // Part 2: Santa and RoboSanta
        // Go back to the start of the data file
        fseek($f, 0);
        
        return Command::SUCCESS;
    }
}
