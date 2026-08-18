#!/bin/sh
# Retarget Apache from its image default (port 80) to whatever port the
# host actually assigns at runtime (Render sets $PORT; default to 80 for
# hosts/local runs that don't set one).
set -e

PORT="${PORT:-80}"

# Match "Listen 80" exactly — ports.conf also has a "Listen 443" line
# (inside an IfModule ssl block); a looser pattern would rewrite that too
# and leave two directives on the same port, which stops Apache starting.
sed -ri "s/^Listen 80\$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf

exec apache2-foreground
