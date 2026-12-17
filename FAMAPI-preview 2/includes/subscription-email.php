<?php
/**
 * Small authenticated SMTP sender for subscription lifecycle emails.
 * Uses deployment environment settings only; never place credentials in source.
 */

function zentro_subscription_smtp_expect($socket, array $allowedCodes) {
    $response = '';
    do {
        $line = fgets($socket, 515);
        if ($line === false) {
            throw new RuntimeException('SMTP connection closed before a complete response.');
        }
        $response .= $line;
        $continue = isset($line[3]) && $line[3] === '-';
    } while ($continue);

    $code = (int)substr($response, 0, 3);
    if (!in_array($code, $allowedCodes, true)) {
        throw new RuntimeException('SMTP server rejected a command (response ' . $code . ').');
    }
    return $response;
}

function zentro_subscription_smtp_write($socket, $data) {
    $length = strlen($data);
    $written = 0;
    while ($written < $length) {
        $count = fwrite($socket, substr($data, $written));
        if ($count === false || $count === 0) {
            throw new RuntimeException('Unable to write to the SMTP connection.');
        }
        $written += $count;
    }
}

function zentro_subscription_smtp_command($socket, $command, array $allowedCodes) {
    zentro_subscription_smtp_write($socket, $command . "\r\n");
    return zentro_subscription_smtp_expect($socket, $allowedCodes);
}

function zentro_subscription_send_email($recipient, $subject, $htmlBody, $textBody) {
    $smtpHost = trim((string)(getenv('ZENTRO_SMTP_HOST') ?: 'smtp.gmail.com'));
    $smtpPort = (int)(getenv('ZENTRO_SMTP_PORT') ?: 465);
    $secure = strtolower(trim((string)(getenv('ZENTRO_SMTP_ENCRYPTION') ?: ($smtpPort === 465 ? 'ssl' : 'tls'))));
    $smtpUser = trim((string)(getenv('ZENTRO_SMTP_USER') ?: getenv('GMAIL_USER')));
    $smtpPass = (string)(getenv('ZENTRO_SMTP_PASSWORD') ?: getenv('GMAIL_APP_PASSWORD'));
    $fromEmail = trim((string)(getenv('ZENTRO_MAIL_FROM') ?: $smtpUser));
    $fromName = trim((string)(getenv('ZENTRO_MAIL_FROM_NAME') ?: 'ZENTRO PAY GATEWAY'));

    if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException('The account email address is missing or invalid.');
    }
    if (!filter_var($fromEmail, FILTER_VALIDATE_EMAIL) || $smtpUser === '' || trim($smtpPass) === '') {
        throw new RuntimeException('SMTP sender settings are incomplete. Configure GMAIL_USER and GMAIL_APP_PASSWORD or ZENTRO_SMTP_USER and ZENTRO_SMTP_PASSWORD.');
    }
    if (!preg_match('/^[A-Za-z0-9.-]+$/', $smtpHost) || $smtpPort < 1 || $smtpPort > 65535) {
        throw new RuntimeException('SMTP host or port is invalid.');
    }
    if ($secure !== 'ssl' && $secure !== 'tls') {
        throw new RuntimeException('SMTP encryption must be ssl or tls.');
    }

    // Gmail app passwords are sometimes pasted with visual spaces.
    if (stripos($smtpHost, 'gmail.com') !== false) {
        $smtpPass = preg_replace('/\s+/', '', $smtpPass);
    }

    $context = stream_context_create(['ssl' => [
        'verify_peer' => true,
        'verify_peer_name' => true,
        'SNI_enabled' => true,
        'peer_name' => $smtpHost,
    ]]);
    $transport = $secure === 'ssl' ? 'ssl://' : 'tcp://';
    $errorNumber = 0;
    $errorMessage = '';
    $socket = @stream_socket_client(
        $transport . $smtpHost . ':' . $smtpPort,
        $errorNumber,
        $errorMessage,
        20,
        STREAM_CLIENT_CONNECT,
        $context
    );
    if (!$socket) {
        throw new RuntimeException('Could not connect to the configured SMTP server (error ' . (int)$errorNumber . ').');
    }

    stream_set_timeout($socket, 20);
    try {
        zentro_subscription_smtp_expect($socket, [220]);
        $helo = trim((string)(getenv('ZENTRO_SMTP_HELO') ?: 'zentro-gateway.local'));
        $helo = preg_replace('/[^A-Za-z0-9.-]/', '', $helo);
        if ($helo === '') $helo = 'zentro-gateway.local';
        zentro_subscription_smtp_command($socket, 'EHLO ' . $helo, [250]);

        if ($secure === 'tls') {
            zentro_subscription_smtp_command($socket, 'STARTTLS', [220]);
            $crypto = @stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
            if ($crypto !== true) {
                throw new RuntimeException('Could not establish TLS with the SMTP server.');
            }
            zentro_subscription_smtp_command($socket, 'EHLO ' . $helo, [250]);
        }

        zentro_subscription_smtp_command($socket, 'AUTH LOGIN', [334]);
        zentro_subscription_smtp_command($socket, base64_encode($smtpUser), [334]);
        zentro_subscription_smtp_command($socket, base64_encode($smtpPass), [235]);
        zentro_subscription_smtp_command($socket, 'MAIL FROM:<' . $fromEmail . '>', [250]);
        zentro_subscription_smtp_command($socket, 'RCPT TO:<' . $recipient . '>', [250, 251]);
        zentro_subscription_smtp_command($socket, 'DATA', [354]);

        $safeSubject = trim(preg_replace('/[\r\n]+/', ' ', (string)$subject));
        $safeFromName = trim(preg_replace('/[\r\n]+/', ' ', $fromName));
        $boundary = 'zentro_' . bin2hex(random_bytes(16));
        $fromHeader = '=?UTF-8?B?' . base64_encode($safeFromName) . '?= <' . $fromEmail . '>';
        $subjectHeader = '=?UTF-8?B?' . base64_encode($safeSubject) . '?=';
        $messageDomain = substr(strrchr($fromEmail, '@'), 1) ?: $smtpHost;
        $headers = [
            'From: ' . $fromHeader,
            'To: <' . $recipient . '>',
            'Subject: ' . $subjectHeader,
            'Date: ' . date(DATE_RFC2822),
            'Message-ID: <' . bin2hex(random_bytes(16)) . '@' . $messageDomain . '>',
            'MIME-Version: 1.0',
            'Content-Type: multipart/alternative; boundary="' . $boundary . '"',
            'X-Mailer: ZENTRO PAY GATEWAY notifications',
        ];
        $body = '--' . $boundary . "\r\n" .
            "Content-Type: text/plain; charset=UTF-8\r\n" .
            "Content-Transfer-Encoding: base64\r\n\r\n" .
            chunk_split(base64_encode((string)$textBody), 76, "\r\n") .
            '--' . $boundary . "\r\n" .
            "Content-Type: text/html; charset=UTF-8\r\n" .
            "Content-Transfer-Encoding: base64\r\n\r\n" .
            chunk_split(base64_encode((string)$htmlBody), 76, "\r\n") .
            '--' . $boundary . "--\r\n";

        $message = implode("\r\n", $headers) . "\r\n\r\n" . $body;
        // SMTP DATA lines beginning with a dot must be escaped; base64 body is dot-free.
        $message = preg_replace('/(?m)^\./', '..', $message);
        zentro_subscription_smtp_write($socket, $message . "\r\n.\r\n");
        zentro_subscription_smtp_expect($socket, [250]);
        zentro_subscription_smtp_command($socket, 'QUIT', [221]);
    } finally {
        if (is_resource($socket)) fclose($socket);
    }

    return true;
}
