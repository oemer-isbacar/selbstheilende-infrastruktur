#!/bin/bash
set -euo pipefail

export RESTIC_PASSWORD_FILE=/etc/restic/passwort
METRIK=/var/lib/prometheus/node-exporter/shop_sicherung.prom

for REPO in sftp:o-nas-01:/daten/shop sftp:o-cloud-01:/daten/shop; do
    restic -r "$REPO" backup --tag shop --stdin-filename shop.sql --stdin-from-command -- mariadb-dump --single-transaction shop
    restic -r "$REPO" forget --tag shop --keep-daily 7 --keep-weekly 4 --keep-monthly 6 --prune
done

{
  echo "# HELP shop_sicherung_letzter_erfolg_timestamp_seconds Zeitpunkt der letzten erfolgreichen Sicherung"
  echo "# TYPE shop_sicherung_letzter_erfolg_timestamp_seconds gauge"
  echo "shop_sicherung_letzter_erfolg_timestamp_seconds $(date +%s)"
} > "$METRIK.tmp"
mv "$METRIK.tmp" "$METRIK"
