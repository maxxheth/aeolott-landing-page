#!/bin/bash

chmod +x web/app/themes/aura-build-theme/npm-run-dev.sh
stat -c '%A %U:%G %a %n' web/app/themes/aura-build-theme/npm-run-dev.sh
git config --global --add safe.directory /var/www/html
git config --global --get-all safe.directory