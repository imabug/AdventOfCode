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
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $barcodes = array();
        $colors = array(['r','o','y','g','b','v']);
        $instructions = 0;

        // Part 1: Barcodes
        $barcodes = file($this->argument('data'), FILE_IGNORE_NEW_LINES|FILE_IGNORE_NEW_LINES);

        foreach ($barcodes as $barcode) {
            $barcode_length = strlen($barcode);
            // Split the barcode into individual characters
            $b = str_split($barcode, 1);
            for ($i = 0; $i < $barcode_length; $i++) {
                // Cycle through all possible instruction lengths for this barcode
                $instruction = array_fill(0, $i+1, '?');
                if (($b[$i] == $instruction[$i % ($i+1)])) {
                    continue;
                }
                if (($b[$i] == '?')) {
                    continue;
                }
                if ($instruction[$i % ($i+1)] == '?') {
                    $instruction[$i % ($i+1)] = $b[$i];
                }
                else {
                    continue;
                }
                $instructions++;
            }
        }
        info('Total instruction length: ' . $instructions);
    }
}
