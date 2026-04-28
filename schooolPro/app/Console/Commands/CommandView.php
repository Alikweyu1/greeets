<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
class CommandView extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:name';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        //view command
       $name = $this->argument('name');

        // Convert dot notation to directory path
        $path = resource_path('views/' . str_replace('.', '/', $name) . '.blade.php');

        // Ensure directory exists
        $directory = dirname($path);
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        // Create file if it doesn’t exist
        if (File::exists($path)) {
            $this->error("View [$name] already exists!");
            return 1;
        }

        File::put($path, "<!-- View: $name -->\n\n@extends('layouts.app')\n\n@section('content')\n    <h1>$name</h1>\n@endsection\n");

        $this->info("View [$name] created successfully at: $path");

        return 0;

        return 0;
    }
    
}
