#!/bin/sh
set -eu

# Force a single Apache MPM at runtime to avoid platform-level module conflicts.
rm -f /etc/apache2/mods-enabled/mpm_event.load \
      /etc/apache2/mods-enabled/mpm_event.conf \
      /etc/apache2/mods-enabled/mpm_worker.load \
      /etc/apache2/mods-enabled/mpm_worker.conf || true

a2enmod mpm_prefork >/dev/null 2>&1 || true

exec apache2-foreground
