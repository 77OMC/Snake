# Drzwi Otwarte: Od Muzeum do Przyszłości - Sieci PON/GPON

Katalog zawiera materiały demonstracyjne na Dni Otwarte uczelni, mające na celu przybliżenie uczniom tematów związanych z sieciami i programowaniem.

## 1. Dla Młodszych Uczniów (Szkoła Podstawowa)

### A. Quiz GPON (Python / Tkinter)
Skrypt `quiz_gpon.py` to prosta aplikacja okienkowa zawierająca kilka podstawowych pytań z dziedziny sieci.
Po wybraniu poprawnej odpowiedzi ekran aplikacji mruga na zielono, po błędnej na czerwono.

**Jak uruchomić:**
```bash
python3 quiz_gpon.py
```

### B. Fizyczna Sieć "Na Żywo"
Rozłóż na biurku kilka fizycznych kabli (skrętki, połamany kawałek światłowodu dla pokazania jak wygląda rdzeń).
Jeśli masz dostępne, podłącz proste diody LED (np. zasilane z Raspberry Pi lub bateryjnie) do fizycznego modelu, by zilustrować przesyłanie światła w GPON.

## 2. Dla Starszych Uczniów (Szkoła Średnia)

### A. Wizualizacja Sieci GPON w Pythonie (NetworkX)
Skrypt `networkx_demo.py` tworzy graf reprezentujący strukturę sieci GPON. Prezentuje on drogę pakietów (jako symulację przepływu danych świetlnych) z OLT, przez Splittery, aż do urządzeń końcowych ONU.

**Wymagania:**
```bash
pip install networkx matplotlib
```

**Jak uruchomić:**
```bash
python3 networkx_demo.py
```

### B. Wyzwania Cisco Packet Tracer
Podczas dni otwartych udostępnij stanowisko z darmowym Cisco Packet Tracer.
Oto 3 krótkie zadania, które świetnie się sprawdzą:

1. **"Zbuduj Domówkę" (Poziom: Łatwy)**: Postaw Switch i połącz z nim 2 PC używając poprawnych kabli (straight-through). Ustaw im adresy IP z tej samej podsieci (np. `192.168.1.1` i `192.168.1.2`). Wykonaj komendę `ping`.
2. **"Padła Sieć!" (Poziom: Średni)**: Przygotuj plik `.pkt`, w którym pomiędzy routerem a serwerem www jest uszkodzony/zły kabel, albo interfejs routera jest wyłączony (`shutdown`). Zadaniem ucznia jest znalezienie i naprawa problemu.
3. **"Złap Pakiet" (Poziom: Efektowny)**: Przełącz Packet Tracer w tryb "Simulation" (koperta z zębatkami). Pozwól uczniom wygenerować ruch ICMP, by zobaczyli w zwolnionym tempie jak koperta wędruje przez sieć.

## Czego Uczy To Stanowisko?
Stanowisko to integruje świat sprzętowy (sieci) ze światem oprogramowania (skrypty i symulacje w Pythonie), pokazując, że w dzisiejszych czasach inżynier sieciowy jest także programistą.
