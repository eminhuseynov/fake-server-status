# Fake Apache server-status Generator

A PHP script that generates a hilariously obvious fake Apache server-status page for educational purposes.

## What it does
- Creates realistic-looking server status with impossible statistics (500% CPU usage, servers running on MS-DOS, etc.)
- Includes obvious disclaimers and emojis to make it clearly fake
- Serves as an unintentional "beg bounty" detector

## The Fun Part
Despite being obviously fake, this regularly attracts low-effort "security researchers" who:
- Run automated scanners without verification
- Ignore published security.txt contact methods
- Send unencrypted emails demanding Bitcoin payments
- Report "HIGH SEVERITY" vulnerabilities for a page that literally says "THIS IS FAKE"

Perfect for demonstrating the difference between real security research and automated spam.

## Usage
```apache
RewriteRule ^server-status serverstatus.php
