<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'Day01',
    description: 'Load and process the data for AoC 2015 Day 1',
)]
class Day01Command{
    public function __invoke(
        SymfonyStyle $io,
        #[Argument('Location of the data file')] string $data,
    ): int {
        // $io->note(sprintf('The value of $data is: %s', var_export($data, true)));

        // $io->success('You have a new command! Now make it your own! Pass --help to see your options.');

        $f = fopen($data, 'r');

        $floor = 0;
        $pos = 1;
        while (($bracket = fgetc($f)) != false) {
            switch($bracket) {
                case '(':
                    $floor++;
                    break;
                case ')':
                    $floor--;
                    break;
                default:
                    break;
            }
            if ($floor == -1) {
                $basement = $pos;
            }
            $pos++;
        }

        echo 'Santa needs to go to floor ' . $floor;

        // Part 2: What position took Santa to the basement
        // Move the file pointer back to the beginning of the file
        fseek($f, 0);
        $floor = 0;
        $pos = 1;
        while (($bracket = fgetc($f)) != false) {
            switch($bracket) {
                case '(':
                    $floor++;
                    break;
                case ')':
                    $floor--;
                    break;
                default:
                    break;
            }
            if ($floor == -1) {
                echo 'Step ' . $pos . ' took Santa to the basement.';
                break;
            }
            $pos++;
        }
        return Command::SUCCESS;
    }
}
