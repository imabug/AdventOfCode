<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'Day02',
    description: 'Load and process the data for AoC 2015 Day 2',
)]
class Day02Command{
    public function __invoke(
        SymfonyStyle $io,
        #[Argument('Location of the data file')] string $data,
        OutputInterface $output,
    ): int {
        $f = fopen($data, 'r');

        $area = 0;
        $slack = 0;
        $ribbon = 0;
        while(($present = fgets($f)) != false) {
            list($h, $w, $d) =  explode('x', $present);
            $slack = min([$h*$w, $h*$d, $w*$d]);
            $ribbon += min([2*($h+$w), 2*($h+$d), 2*($w+$d)]) + $h*$w*$d;
            $area += 2*($h*$w + $h*$d + $w*$d) + $slack;
        }

        $output->writeln('Need ' . $area . ' sq ft of wrapping paper');
        $output->writeln('Need ' . $ribbon . ' feet of ribbon.');
        return Command::SUCCESS;
    }
}
