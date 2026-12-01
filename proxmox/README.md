# Proxmox-Cluster shop-cluster

`corosync.conf` ist eine Kopie von `/etc/pve/corosync.conf` auf o-pve-01 nach Phase 02 (Stand config_version 3): zwei Knoten und das QDevice o-qdev-01 (10.10.10.13, Algorithmus ffsplit, TLS).

Die Datei wird von Proxmox selbst verwaltet (`pvecm create`, `pvecm add`, `pvecm qdevice setup`) und dient hier als Nachweis und zum Vergleich. Nicht von Hand zurückkopieren. Der Schlüssel `/etc/corosync/authkey` und die Zertifikate unter `/etc/corosync/qdevice` gehören nicht ins Repository.

Vergleich mit dem laufenden Cluster (auf o-pve-01):

    diff <(cat /etc/pve/corosync.conf) proxmox/corosync.conf
