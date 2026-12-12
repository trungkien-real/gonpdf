#!/bin/sh
cd "$(dirname "$0")" && PHP_CLI_SERVER_WORKERS=4 php -d upload_max_filesize=100M -d post_max_size=110M -S localhost:8000 -t public
