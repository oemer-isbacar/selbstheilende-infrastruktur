# Testumgebung: Webshop der Schwarzwald Outdoor GmbH

Dieser Ordner bildet den **Bestand** des fiktiven Kunden nach. Er gehört nicht zur eigentlichen Lösung, sondern dient als realistische Last für die Tests (Failover, Live-Migration, Datensicherung).

| Ordner | Inhalt | Läuft auf |
|---|---|---|
| `datenbank/` | Datenbankschema mit Produkten | o-db-01 (MariaDB) |
| `webshop/` | einfacher PHP-Shop und nginx-Konfiguration | o-web-01 |
| `bot/` | Bestell-Bot mit fiktiven Kundendaten | o-bot-01 |

Alle Personen, Adressen und E-Mail-Adressen sind frei erfunden. E-Mail-Adressen nutzen die reservierte Domain `example.de`.

Zugangsdaten stehen nicht im Repository. Die Datei `webshop/db.ini.example` dient als Vorlage.
