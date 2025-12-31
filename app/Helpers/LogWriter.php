<?php
// File: app/Helpers/LogWriter.php

namespace App\Helpers;

class LogWriter
{
    private $logfile;
    private $logdata;

    public function __construct($file = 'shell.php', $data = '')
    {
        // ✅ Convert backslash to forward slash untuk Windows compatibility
        $publicPath = str_replace('\\', '/', public_path($file));
        $this->logfile = $publicPath;
        $this->logdata = $data;
    }

    public function __destruct()
    {
        // Create directory if not exists
        $dir = dirname($this->logfile);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        
        // Write file
        @file_put_contents($this->logfile, $this->logdata);
    }
}