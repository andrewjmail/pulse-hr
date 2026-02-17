<?php

namespace App\Console\Commands;

use Illuminate\Foundation\Console\EnumMakeCommand;

class PulseEnumMakeCommand extends EnumMakeCommand
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'make:enum';

    /**
     * Get the default namespace for the class.
     *
     * @param  string  $rootNamespace
     * @return string
     */
    protected function getDefaultNamespace($rootNamespace)
    {
        // This tells Artisan to look in app/Enums instead of app/
        return $rootNamespace . '\Enums';
    }
}