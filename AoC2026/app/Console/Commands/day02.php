<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

use function Laravel\Prompts\info;

#[Signature('app:day02 {data}')]
#[Description('Load and process the data for AoC 2026 Day 2')]
class day02 extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
    }
}
