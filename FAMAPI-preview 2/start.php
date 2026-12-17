<?php
header('X-Robots-Tag: noindex, nofollow, noarchive');
// start.php - PHP to Python CGI Bridge
// Ye file aapke domain ki saari traffic ko Python app me bhejegi aur errors bhi show karegi.

// 1. Set environment variables so Flask knows about the request
foreach ($_SERVER as $key => $value) {
    if (is_string($value)) {
        putenv("$key=$value");
    }
}

// 2. Auto-detect correct Python path
$possible_paths = [
    '/opt/alt/python313/bin/python3',
    '/usr/bin/python3',
    '/usr/bin/python',
    '/usr/local/bin/python3',
    '/usr/local/bin/python',
    trim(shell_exec('which python3 2>/dev/null')),
    trim(shell_exec('which python 2>/dev/null'))
];

$python_path = 'python'; // Fallback
foreach ($possible_paths as $path) {
    if (!empty($path) && file_exists($path)) {
        $python_path = $path;
        break;
    }
}

// 3. Open process to run Python CGI script using detected path
$descriptorspec = array(
   0 => array("pipe", "r"),  // stdin (for POST data)
   1 => array("pipe", "w"),  // stdout (for Response)
   2 => array("pipe", "w")   // stderr (for Errors)
);

$process = proc_open($python_path . ' app.cgi', $descriptorspec, $pipes);

if (is_resource($process)) {
    // Send POST data from PHP to Python
    $request_body = file_get_contents('php://input');
    fwrite($pipes[0], $request_body);
    fclose($pipes[0]);

    // Read the success output and error output
    $output = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    
    $errors = stream_get_contents($pipes[2]);
    fclose($pipes[2]);

    proc_close($process);

    // 3. Agar koi error aaya python me, usko directly screen pe show karo
    if (!empty($errors)) {
        echo "<div style='background:#ffeded; color:red; padding:15px; border:1px solid red; font-family:monospace;'>";
        echo "<h3>Python Error / Debug Logs:</h3>";
        echo "<pre>" . htmlspecialchars($errors) . "</pre>";
        echo "</div>";
    }

    // 4. Agar output aaya hai, usko render karo (Headers aur Body separate karke)
    if (!empty($output)) {
        if (strpos($output, "\r\n\r\n") !== false) {
            list($headers, $body) = explode("\r\n\r\n", $output, 2);
            $header_lines = explode("\r\n", $headers);
            foreach ($header_lines as $header) {
                // Skip Status header as PHP handles it differently, but pass Content-Type etc.
                if (stripos($header, 'Status:') !== 0) {
                    header($header);
                }
            }
            echo $body;
        } else {
            // Raw output fallback
            echo $output;
        }
    }
} else {
    echo "<h1>Failed to run python3. Path galat ho sakta hai.</h1>";
}
?>
