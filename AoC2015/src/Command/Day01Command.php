<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'Day01',
    description: 'Add a short description for your command',
)]
class Day01Command{
    public function __invoke(
        SymfonyStyle $io,
        #[Argument('Location of the data file')] string $data,
    ): int {
        $io->note(sprintf('The value of $data is: %s', var_export($data, true)));

        $io->success('You have a new command! Now make it your own! Pass --help to see your options.');

        return Command::SUCCESS;
    }
}
