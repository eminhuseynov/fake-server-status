<?php
header('Content-Type: text/html; charset=UTF-8');

function getRandomValue($min, $max, $decimals = 0) {
    $factor = pow(10, $decimals);
    return mt_rand($min * $factor, $max * $factor) / $factor;
}

function getCurrentTime() {
    return date('D M d H:i:s Y');
}

function getAbsurdUptime() {
    $years = mt_rand(50, 999);
    $days = mt_rand(0, 365);
    $hours = mt_rand(0, 23);
    return sprintf('%d years %d days %d hours (server never restarts!)', $years, $days, $hours);
}

function getFakeServerName() {
    $names = [
        'Apache/2.4.OVER9000 (MS-DOS 6.22)',
        'Apache/π.√2 (AmigaOS 2.1)',
        'Apache/404.NotFound (Windows 3.11 For Workgroups)',
        'Apache/∞.∞ (CP/M-86)',
        'Apache/2.4.VINTAGE (Atari TOS 2.06)',
        'Apache/1.3.RETRO (OS/2 Warp)',
        'Apache/0.9.ANCIENT (System 7.5)',
        'Apache/3.14.FOSSIL (VAX/VMS 5.5)',
        'Apache/1.21.GIGAWATTS (NetWare 3.12)'
    ];
    return $names[array_rand($names)];
}

function generateObviouslyFakeStatus() {
    $serverStatus = "
    <html><head><title>🚨 TOTALLY LEGIT Apache Status 🚨</title></head><body>
    <h1>Apache Server Status for localhost (via 127.0.0.1)</h1>
    <h2><blink>THIS IS 100% REAL AND NOT FAKE AT ALL</blink></h2>
    <dl>
    <dt>Server Version:</dt><dd>".getFakeServerName()."</dd>
    <dt>Server MPM:</dt><dd>TURBO-MEGA-EVENT-EXTREME</dd>
    <dt>Server Built:</dt><dd>Jan 1 1970 00:00:00 (Unix Epoch, obviously)</dd>
    <dt>Current Time:</dt><dd>".getCurrentTime()." (The only real thing here)</dd>
    <dt>Restart Time:</dt><dd>Never - this server is immortal! 💀</dd>
    <dt>Parent Server Config. Generation:</dt><dd>Over 9000!</dd>
    <dt>Parent Server MPM Generation:</dt><dd>∞</dd>
    <dt>Server Uptime:</dt><dd>".getAbsurdUptime()."</dd>
    <dt>Server load:</dt><dd>".getRandomValue(0, 999, 2)." ".getRandomValue(0, 999, 2)." ".getRandomValue(0, 999, 2)." (Basically on fire 🔥)</dd>
    <dt>Total accesses:</dt><dd>".mt_rand(999999999, 999999999999)." - Total Traffic: ALL THE INTERNETS (approximately ".mt_rand(999999, 999999999)." TB)</dd>
    <dt>CPU Usage:</dt><dd>u".getRandomValue(0, 500, 2)." s".getRandomValue(0, 500, 2)." cu".getRandomValue(0, 500, 2)." cs".getRandomValue(0, 500, 2)." - ".getRandomValue(100, 999, 2)."% CPU load (Yes, over 100%! 🤯)</dd>
    <dt>Memory Usage:</dt><dd>Using ".mt_rand(500, 999)."% of RAM (Physics? We don't need physics!)</dd>
    <dt>Requests:</dt><dd>".getRandomValue(0, 10000, 2)." requests/sec - ".getRandomValue(0, 999999, 2)." GB/second - ".getRandomValue(999999, 9999999, 2)." MB/request</dd>
    <dt>Status:</dt><dd>42 requests currently being processed by hamsters on wheels 🐹, -5 idle workers (some are working backwards in time)</dd>
    </dl>
    
    <h3>🎪 Current Circus... I mean, Server Processes 🎪</h3>
    <pre>
Srv PID     Acc M   CPU     SS  Req Conn    Child   Slot    Client              VHost                    Request
0-0 31337   0/0/∞   😴  ".getRandomValue(0, 999, 2)."   0   9.9 9.9   99.99   99.99   192.168.1.NOPE      totally-real-server.com  GET /nuclear-launch-codes.txt HTTP/3.0
1-0 1337    0/0/42  🔥  ".getRandomValue(0, 999, 2)."   1   8.8 8.8   88.88   88.88   127.0.0.LOL         fake-server.localhost    GET /admin/please-dont-hack-me.php HTTP/4.0
2-0 9999    0/0/21  💀  ".getRandomValue(0, 999, 2)."   2   7.7 7.7   77.77   77.77   10.0.0.FAKE         suspicious-server.net    POST /definitely-not-malware.exe HTTP/1.1
3-0 8080    0/0/11  🤖  ".getRandomValue(0, 999, 2)."   3   6.6 6.6   66.66   66.66   172.16.0.NOPE       ai-overlord.com          GET /skynet-activation.jsp HTTP/2.0
4-0 3141    0/0/69  🍕  ".getRandomValue(0, 999, 2)."   4   5.5 5.5   55.55   55.55   192.168.PIZZA       pizza-server.yum         GET /order-pizza.cgi HTTP/1.1
5-0 2718    0/0/13  🦄  ".getRandomValue(0, 999, 2)."   5   4.4 4.4   44.44   44.44   10.10.10.MAGIC      unicorn-hosting.rainbow  GET /rainbow-generator.aspx HTTP/5.0
6-0 404     0/0/7   ❌  ".getRandomValue(0, 999, 2)."   6   3.3 3.3   33.33   33.33   127.0.0.404         page-not-found.com       GET /this-page-exists.html HTTP/0.9
7-0 1234    0/0/1   ⚡  ".getRandomValue(0, 999, 2)."   7   2.2 2.2   22.22   22.22   666.666.666.666     evil-server.hell         GET /sell-your-soul.bat HTTP/6.66
8-0 777     0/0/88  🎰  ".getRandomValue(0, 999, 2)."   8   1.1 1.1   11.11   11.11   192.168.LUCKY       casino-server.win        GET /jackpot.pl HTTP/1.1
9-0 42      0/0/42  🤓  ".getRandomValue(0, 999, 2)."   9   0.0 0.0   00.00   00.00   127.0.0.42          meaning-of-life.com      GET /answer-to-everything.py HTTP/42.0
    </pre>
    
    <footer>
    <p><strong>⚠️ DISCLAIMER: This is obviously a fake Apache status page created for educational/entertainment purposes! ⚠️</strong></p>
    <p>🎭 If you believed this was real, please recalibrate your fake-detector! 🎭</p>
    <p>💡 Real Apache status pages don't have emojis, impossible statistics, or servers that violate the laws of physics! 💡</p>
    </footer>
    </body></html>
    ";
    return $serverStatus;
}

echo generateObviouslyFakeStatus();
?>