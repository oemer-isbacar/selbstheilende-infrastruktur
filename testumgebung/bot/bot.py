#!/usr/bin/env python3
"""Bestell-Bot für die Testumgebung.

Bestellt in festen Abständen mit zufälligen Testkunden aus kunden.csv
und protokolliert jede Antwort mit Zeitstempel. Aus dem Protokoll lassen sich
Ausfallzeit und verlorene Bestellungen bei Failover-Tests ablesen.
"""
import csv, json, os, random, sys, time, urllib.parse, urllib.request
from datetime import datetime

SHOP = os.environ.get("SHOP_URL", "http://10.10.10.21/bestellen.php")
INTERVALL = float(os.environ.get("INTERVALL", "2"))
# Optional: zufälliger Abstand zwischen INTERVALL und INTERVALL_MAX Sekunden (Grundlast im Alltag).
# Nicht gesetzt: fester Abstand INTERVALL (für Messungen bei Tests).
INTERVALL_MAX = float(os.environ.get("INTERVALL_MAX", "0"))
LOG = os.environ.get("LOGDATEI", "/var/log/shop-bot.log")
KUNDEN = os.path.join(os.path.dirname(os.path.abspath(__file__)), "kunden.csv")
PRODUKTE = range(1, 9)


def log(text):
    zeile = f"{datetime.now().strftime('%Y-%m-%d %H:%M:%S.%f')[:-3]} {text}"
    print(zeile, flush=True)
    with open(LOG, "a", encoding="utf-8") as f:
        f.write(zeile + "\n")


def main():
    with open(KUNDEN, encoding="utf-8") as f:
        kunden = list(csv.DictReader(f, delimiter=";"))
    if INTERVALL_MAX > INTERVALL:
        log(f"START Ziel={SHOP} Intervall=zufällig {INTERVALL}-{INTERVALL_MAX}s Kunden={len(kunden)}")
    else:
        log(f"START Ziel={SHOP} Intervall={INTERVALL}s Kunden={len(kunden)}")
    while True:
        k = random.choice(kunden)
        daten = {
            "kunde_name": k["name"], "strasse": k["strasse"], "plz": k["plz"],
            "ort": k["ort"], "email": k["email"],
            "produkt_id": random.choice(PRODUKTE), "menge": random.choice([1, 1, 1, 2, 3]),
            "quelle": "bot",
        }
        anfrage = urllib.request.Request(SHOP, data=urllib.parse.urlencode(daten).encode())
        try:
            with urllib.request.urlopen(anfrage, timeout=5) as antwort:
                r = json.loads(antwort.read())
                log(f"OK id={r.get('id')} server={r.get('server')} kunde={k['name']}")
        except Exception as fehler:
            log(f"FEHLER {type(fehler).__name__}: {fehler}")
        if INTERVALL_MAX > INTERVALL:
            time.sleep(random.uniform(INTERVALL, INTERVALL_MAX))
        else:
            time.sleep(INTERVALL)


if __name__ == "__main__":
    try:
        main()
    except KeyboardInterrupt:
        sys.exit(0)
