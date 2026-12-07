<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

use function Laravel\Prompts\info;

#[Signature('app:day04 {data}')]
#[Description('Load and process the data for AoC 2026 Day 4')]
class Day04 extends Command
{
    private function calcInstructionLength(string $barcode): int {
        $len = 1;
        while (true) {
            if ($this->checkMatch($len, $barcode)) {
                return $len;
            }
            $len++;
        }
    }

    private function checkMatch(int $len, string $barcode): bool {
        $barcode_length = strlen($barcode);
        // Split the barcode into individual characters
        $b = str_split($barcode, 1);
        $instruction = array_fill(0, $len, '?');
        for ($i = 0; $i < $barcode_length; $i++) {
            // Cycle through all possible instruction lengths for this barcode
            if (($b[$i] == $instruction[$i % count($instruction)])) {
                continue;
            }
            if (($b[$i] == '?')) {
                continue;
            }
            if ($instruction[$i % count($instruction)] == '?') {
                $instruction[$i % count($instruction)] = $b[$i];
                continue;
            }
            return false;
        }
        return true;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $barcodes = array();
        $instructions = 0;

        // Part 1: Barcodes
        $barcodes = file($this->argument('data'), FILE_IGNORE_NEW_LINES|FILE_IGNORE_NEW_LINES);

        foreach ($barcodes as $barcode) {
            $instructions += $this->calcInstructionLength($barcode);
        }

        info('Total instruction length: ' . $instructions);

        // Part 2: Long barcode
        $long_barcode = implode('',$barcodes);
        $instructions = 0;
        $instructions += $this->calcInstructionLength($long_barcode);
        info('Total instruction length for long barcode: ' . $instructions);
    }
}
