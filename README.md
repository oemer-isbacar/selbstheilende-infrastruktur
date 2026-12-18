# Selbstheilende Infrastruktur

Projekt im Rahmen der Umschulung zum Fachinformatiker für Systemintegration (BFW Schömberg, 2. Halbjahr).

Ein kleiner Webshop-Betrieb bekommt eine Infrastruktur, die typische Störungen selbst erkennt und behebt, einen Serverausfall automatisch überbrückt und ihre Daten nach der 3-2-1-Regel sichert.

## Bausteine

- **Hochverfügbarkeit:** Proxmox-Cluster aus zwei Knoten mit QDevice, ZFS-Replikation und HA
- **Monitoring:** Prometheus, Alertmanager, Grafana
- **Selbstheilung:** n8n steuert Ansible-Playbooks, Eskalation nach zwei Fehlversuchen
- **Datensicherung:** restic auf NAS und externe Cloud

## Aufbau des Repositorys

| Ordner | Inhalt |
|---|---|
| `proxmox/` | Cluster-Konfiguration (corosync.conf mit QDevice) als Nachweis |
| `ansible/` | Inventar und Playbooks für die Störfälle |
| `prometheus/` | Konfiguration und Alarmregeln |
| `alertmanager/` | Weiterleitung der Alarme an n8n |
| `grafana/` | Dashboards |
| `n8n/` | exportierte Workflows (ohne Zugangsdaten) |
| `restic/` | Backup-Skript und systemd-Units |
| `docs/` | technische Notizen |

## Hinweis zu Geheimnissen

Passwörter, Tokens und private Schlüssel werden nie committet. Sie liegen im Passwortmanager (Bitwarden), auf den Zielsystemen als Dateien mit eingeschränkten Rechten (z.B. `/etc/restic/passwort`, nur root) oder verschlüsselt in den Zugangsdaten von n8n.
