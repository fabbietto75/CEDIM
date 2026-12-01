#!/bin/sh
cd "$(dirname "$0")"
echo "CEDIM locale: http://localhost:8080"
echo "Premi Ctrl+C per uscire."
exec php -S localhost:8080 router.php
