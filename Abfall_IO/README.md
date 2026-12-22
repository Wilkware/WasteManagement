# ♻️ Abfall.IO

[![Home](https://img.shields.io/badge/Home-wilkware.de-0b1830.svg?style=flat-square)](https://wilkware.de/module/abfallwirtschaft/abpio/)
[![Version](https://img.shields.io/badge/Symcon-PHP--Modul-red.svg?style=flat-square)](https://www.symcon.de/service/dokumentation/entwicklerbereich/sdk-tools/sdk-php/)
[![Product](https://img.shields.io/badge/Symcon%20Version-8.1-blue.svg?style=flat-square)](https://www.symcon.de/produkt/)
[![Version](https://img.shields.io/badge/Modul%20Version-5.6.20261222-orange.svg?style=flat-square)](https://github.com/Wilkware/WasteManagement)
[![License](https://img.shields.io/badge/License-CC%20BY--NC--SA%204.0-green.svg?style=flat-square)](https://creativecommons.org/licenses/by-nc-sa/4.0/)
[![Actions](https://img.shields.io/github/actions/workflow/status/wilkware/WasteManagement/ci.yml?branch=main&label=CI&style=flat-square)](https://github.com/Wilkware/WasteManagement/actions)

Symcon Modul für die Visualisierung von Entsorgungsterminen.

## Inhaltsverzeichnis

1. [Funktionsumfang](#user-content-1-funktionsumfang)
2. [Voraussetzungen](#user-content-2-voraussetzungen)
3. [Installation](#user-content-3-installation)
4. [Einrichtung](#user-content-4-einrichtung)
5. [Statusvariablen](#user-content-5-statusvariablen)
6. [Darstellungen](#user-content-6-darstellungen)
7. [Visualisierung](#user-content-7-visualisierung)
8. [Befehlsreferenz](#user-content-8-befehlsreferenz)
9. [Versionshistorie](#user-content-9-versionshistorie)

### 1. Funktionsumfang

Das Modul nutzt die von Abfall+ (www.abfallplus.de) bereitgestellten Daten zur Berechnung der bevorstehenden Entsorgungstermine (Abfallentsorgung).

Derzeit unterstützt das Modul über 60 verschiedene Landkreise und Großstädte. Wenn jemand noch weitere kennt, bitte einfach bei mir melden!

### 2. Voraussetzungen

* Symcon ab Version 8.1

### 3. Installation

* Über den Modul Store die Bibliothek _Abfallwirtschaft_ installieren.
* Alternativ über das Modul Control folgende URL hinzufügen.  
`https://github.com/Wilkware/WasteManagement` oder `git://github.com/Wilkware/WasteManagement.git`

### 4. Einrichtung

* Unter 'Instanz hinzufügen' ist das _Abfall_IO_-Modul (Alias: _Abfallwirtschaft (Abfall.IO)_, _Entsorgungskalender (Abfall.IO)_) unter dem Hersteller '(Geräte)' aufgeführt.

__Konfigurationsseite__:

Entsprechend der gewählten Auswahl verändert sich das Formular dynamisch.
Eine komplette Neuauswahl erreicht man durch Auswahl "Bitte wählen ..." an der gewünschten Stelle.

VORSICHT: eine Änderung der Auswahl bedingt ein Update bzw. ein Neuanlegen der Statusvariablen!!!
Alte Variablen, welche es im anderen Landkreis gab werden nicht gelöscht! Hat man diese in einem WF verlinkt muss man danach
selber aufräumen. Ich denke aber mal das ein Umzug nicht so häufig vorkommt ;-)

Einstellungsbereich:

> 🔗 Online Dienst ...

Name                    | Beschreibung
----------------------- | ----------------------------------
Anbieter                | 'Abfall.IO (abfallplus.de)'
Land                    | Landesauswahl (derzeit DE, AT)

> ♻️ Abfallwirtschaft ...

Name                    | Beschreibung
----------------------- | ---------------------------------
Entsorgungsgebiet       | Liste der verfügbaren Gebiete (siehe oben)
Stadt/Gemeinde          | Ort im Entsorgungsgebiet (kann identisch zum Gebiet sein)
Stadt-/Ortsteil         | In einigen Gegend zusätzliche Gebietseinschränkung
Straße/Abfuhrbezirk     | Strasse bzw. Abfuhrbezirk im gewählten Ort
Hausnummer              | Hausnummer von-bis, oder Alle = gesamte Strasse
Entsorgungen            | Entsorgungsarten, d.h. was wird im Gebiet an Entsorgung angeboten

> ✨ Visualisierung ...

Name                                                    | Beschreibung
------------------------------------------------------- | ---------------------------------
Unterstützung für Tile Visu aktivieren?                 | Aktivierung der Darstellung für Kachel-Visualisierung
Abfallgruppen                                           | Farbliche Zuordnung der Abfallarten
Akzentfarbe (Heute)                                     | Highlighting (Kachel-Hintergrund) der heutigen Abholung
Akzentfarbe (Morgen)                                    | Highlighting (Kachel-Hintergrund) der morgigen Abholung
Farbtransparenz (Kleine Kachel)                         | Transparenz (100% Vollfarbe) für Tonnen- bzw. Akzentfarbe(n) 
Die Farbe der Tonne als Hintergrund verwenden (Kleine Kachel)? | Übersteuert gewählte Akzentfarbe für Abholung "HEUTE"!
Größte Ansicht (größere Kacheln)                        | Begrenzt die Darstellung bei größeren Kacheln: nur Symbole, kompakte Liste oder große Ansicht (Standard, automatisch nach Kachelgröße)
Unterstützung für das alte Webfrontend (HTMLBox) aktivieren?   | Weiterhin die Visualisierung über HtmlBox unterstützen!
Vorrausschauende Anzeige für Folgetage aktivieren?      | Aktivierung, ob zu einer bestimmten Zeit die Anzeige umschalten soll auf Folgetermine
Zeitpunkt                                               | Uhrzeit, wo die Umschaltung erfolgen soll

> ⚙️ Erweiterte Einstellungen ...

Name                                                    | Beschreibung
------------------------------------------------------- | ---------------------------------
Tägliche Aktualisierung aktivieren?                     | Status, ob das tägliche Update aktiv oder inaktiv ist
Variablen für nicht ausgewählte Entsorgungen erstellen? | Status, ob für nicht genutzte Entsorgungen auch Variablen angelegt werden sollen, standardmäßig nein
Datenprüfung (Warnvariable)                             | Optionale Warnvariable bei fehlenden Terminen: _Aus_ (Standard), _Keine Termine mehr vorhanden_ (alle ausgewählten Entsorgungsarten ohne Termin) oder _Mindestens eine Entsorgungsart ohne Termin_
Anschließendes Ausführen eines Skriptes                 | Skript, welches nach dem Update der Termine ausgeführt wird, z.B. für Sortierung usw.

_HINWEIS:_ Liefert der Dienst für keine der ausgewählten Entsorgungsarten mehr einen Termin, wird unabhängig von der Datenprüfung eine Warnung ins Log geschrieben (`SECURITY CHECK: NO DATA!!!`).
Mit der Warnvariable kann man darauf zusätzlich per Ereignis reagieren, z.B. mit einer Push-Nachricht.

_HINWEIS:_ Dem Skript werden die Variablen __'TIMESTAMP'__ und __'DATA'__ mitgegeben. DATA beinhaltet JSON kodiert das Array der ausgewählten Abfuhrtermine. Der Feldindex(key) ist der interne Verarbeitungsname der Müllart. Über den Ident kann der Variablenname klar zugeordnet werden.

__Beispiel:__
```json
{
  "Blaue Tonne": {
    "ident": "BT",
    "date": "29.06.2026"
  },
  "Biotonne": {
    "ident": "BIO",
    "date": "24.06.2026"
  },
  "Restabfalltonne": {
    "ident": "RM",
    "date": "30.06.2026"
  }
}
```

Aktionsbereich:

> 🚀 Aktion ausführen ...

Aktion                  | Beschreibung
----------------------- | ---------------------------------
AKTUALISIEREN           | Werte werden neu ermittelt und geschrieben
VORAUSSCHAU             | Schaltet die Anzeige in der Kachel-Visualisierung auf die Folgetermine um (nur bei aktivierter Tile Visu)

### 5. Statusvariablen

Die Statusvariablen werden automatisch angelegt. Das Löschen einzelner kann zu Fehlfunktionen führen.

Ident                | Name                 | Typ     | Beschreibung
-------------------- | -------------------- | ------- | ------------------------------
_(dynamisch)_        | Entsorgungsart(en)   | String  | Abhängig vom Entsorgungsgebiet und dem angebotenen Service mehrere Variablen, z.B.: Restmüll, Biotonne usw. Der Ident entspricht der Kennung der Entsorgungsart beim Dienst.
Widget               | Abholung             | String  | HTML-Darstellung der Entsorgungstermine für das alte Webfrontend (nur bei aktivierter Unterstützung für Tile Visu und HTMLBox)
DataWarning          | Datenwarnung         | Boolean | Warnung bei fehlenden Terminen gemäß gewählter Regel (nur bei aktivierter Datenprüfung)

### 6. Darstellungen

Die Darstellungen werden direkt an den Statusvariablen hinterlegt, es werden keine Profile angelegt.

Variable             | Darstellung   | Werte
-------------------- | ------------- | ------------------------------
Entsorgungsart(en)   | Wertanzeige   | Datum der nächsten Abholung (TT.MM.JJJJ), Icon Mülltonne
Abholung             | Webinhalt     | HTML-Darstellung der Entsorgungstermine
Datenwarnung         | Wertanzeige   | OK / Termine fehlen (rot)

### 7. Visualisierung

Man kann sowohl das gesamte Modul (HTML-SDK Support) als auch nur die Statusvariablen direkt in der Visualisierung verlinken.  
Aber wie bei der Konfiguration beschrieben, muss man aufpassen wenn die Konfiguration geändert wird. Dann müssen gegebenenfalls die Links neu eingerichtet werden.

#### Hintergrundfarben-Logik (Kleine Kachel):

Tonnenfarbe nutzen | Akzentfarben definiert | Ergebnis
------|------|------------------------------------------------------------------
 Ja   | Nein | Heute und Morgen erhält die Tonnenfarbe, danach keine Hintergrundfarbe
 Ja   | Ja   | Heute und Morgen erhält die Tonnenfarbe, danach keine Hintergrundfarbe
 Nein | Nein | Keine individuellen Farben → transparent → Akzentfarbe des Themes für heute/morgen
 Nein | Ja   | Individuelle Akzentfarben werden für heute/morgen verwendet

#### Bedienung der Kachel:

* __Ansichten:__ Je nach Kachelgröße werden die Termine als Tonnen-Symbole (kleine Kachel), als kompakte Liste oder als große Ansicht mit Banner und Liste dargestellt. Über die Einstellung "Größte Ansicht (größere Kacheln)" kann man die Darstellung begrenzen, z.B. auch bei großen Kacheln nur die Tonnen-Symbole anzeigen.
* __"Heute" antippen:__ Ist heute eine Abholung, erscheint unter den Tonnen-Symbolen die Schaltfläche "Heute". Antippen bzw. Anklicken schaltet die Anzeige sofort auf die nächste(n) Abholung(en) um, genau wie die automatische Vorausschau zur eingestellten Uhrzeit. Ein kurzes Aufhellen der Symbole bestätigt das Antippen. Nach der Umschaltung zeigt die Kachel wieder die Tage bis zur nächsten Abholung an.
* __Abfallarten anzeigen:__ Mit der Maus über den Tonnen-Symbolen (Desktop) bzw. durch Gedrückthalten (Touch) werden die Namen der Abfallarten eingeblendet. Das ist hilfreich, wenn mehrere Tonnen am gleichen Tag gestapelt dargestellt werden.

### 8. Befehlsreferenz

```php
void ABPIO_LookAhead(int $InstanzID);
```

Stellt in der Visualisierung den für Folgetage anstehenden Entsorgungstermine dar.  
Die Funktion liefert keinerlei Rückgabewert.

__Beispiel__: `ABPIO_LookAhead(12345);`

```php
void ABPIO_Update(int $InstanzID);
```

Holt die nächsten anstehenden Entsorgungstermine für die gewählten Entsorgungsarten.  
Die Funktion liefert keinerlei Rückgabewert.

__Beispiel__: `ABPIO_Update(12345);`

```php
void ABPIO_FixWasteName(int $InstanzID, string $from, string $to);
```

Ändert den in der Konfiguration definierten Namen für eine Abfallart. Die Änderung ist nicht persistent und muss nach Konfigurationsänderungen neu ausgeführt werden.
Die Funktion liefert keinerlei Rückgabewert.

__Beispiel__: `ABPIO_FixWasteName(12345, 'Hausmüll', 'Hausmüll (2 wöchentlich)');`

### 9. Versionshistorie

v5.4.20261127

* _NEU_: Optionale Datenprüfung mit Warnvariable bei fehlenden Terminen (keine Termine mehr oder mindestens eine Entsorgungsart ohne Termin)
* _FIX_: Warnung "SECURITY CHECK: NO DATA!!!" im Log auch ohne aktivierte Kachel-Visualisierung

v5.3.20261030

* _NEU_: Einstellung "Größte Ansicht" für größere Kacheln (z.B. auch große Kacheln nur mit Tonnen-Symbolen)
* _NEU_: Schaltfläche "Vorausschau" im Aktionsbereich
* _NEU_: Bei einem Fehler im Datenabruf erneuter Versuch nach einer Stunde und Status "Abfrage beim Dienst fehlgeschlagen"
* _NEU_: Timeouts für alle Abfragen beim Dienst
* _NEU_: Darstellungen (Wertanzeige, Webinhalt) statt Profile für die Statusvariablen
* _FIX_: Übersetzung der Wochentage und von "Heute"/"Morgen" in der Kachel
* _FIX_: Fehlende Übersetzungen ergänzt
* _FIX_: Interne Vereinheitlichungen (Formularzugriff, Aktionen ohne eval, Fehlerbehandlung)
* _FIX_: Dokumentation überarbeitet und vereinheitlicht

v5.2.20260902

* _FIX_: Ampelfarben im HTML Widget gefixt
* _NEU_: Neuer Visualisierungstyp für TileVisu eingeführt (Maximierung behält Darstellung)

v5.1.20260831

* _NEU_: Automatischer Cache Update für TileVisu (Restart Symcon)
* _FIX_: Support neuer Top-Level-Doamins

v5.0.20260710

* _NEU_: Support für TileVisu (Kachel-Visualisierung)
* _NEU_: Kompatibilität auf Symcon 8.1 vereinheitlicht
* _NEU_: Umstellung auf Strict-Modus (IPSModuleStrict)
* _NEU_: Modulversion wird in Quellcodesektion angezeigt
* _FIX_: Modulkonfiguration überarbeitet und vereinheitlicht
* _FIX_: Interne Bibliotheken und Konfiguration überarbeitet und vereinheitlicht

v4.5.20260622

* _NEU_: Datenübergabe an Skript
* _NEU_: Letzte Version für Support ab Symcon v6.4

v2.4.20250107

* _NEU_: Internationalisierte Anbieterauswahl
* _FIX_: Dokumentation verbessert

v2.3.20240702

* _NEU_: Vorrausschauende Anzeige
* _FIX_: URL Prüfung verbessert

v2.2.20240317

* _NEU_: Support für (manuelle) Strassensuche

v2.1.20240304

* _FIX_: User-Agent für Datenabruf korrigiert
* _FIX_: Support für v7 Visualisierung verbessert
* _FIX_: Update für nicht aktivierte Abfallarten korrigiert
* _FIX_: Einige interne Vereinheitlichungen und Anpassungen
* _FIX_: Dokumentation korrigiert

v2.0.20231119

* _NEU_: Kompatibilität auf Symcon 6.4 hoch gesetzt
* _NEU_: Support für v7 Visualisierung
* _FIX_: Übersetzungsfehler korrigiert
* _FIX_: PHP Syle Check korrigiert

v1.5.20221020

* _FIX_: Code bereinigt (ungenutzte Funktionen entfernt)

v1.4.20220309

* _NEU_: Konfigurationsformular angepasst

v1.3.20211228

* _NEU_: Kompatibilität auf Symcon 6.0 hoch gesetzt
* _NEU_: Konfigurationsformular an die neuen Möglichkeiten der 6.0 angepasst
* _NEU_: Funktion 'FixWasteName' zur Korrektur von Dateninkonsistenzen eines Anbieters
* _NEU_: Erweiterte Einstellung zur Auswahl des Formates bei der Datenabholung (ICS oder CSV)
* _NEU_: Schalter zum automatischen Match der Namen von Abfallarten (experimentell)
* _FIX_: Daten werden jetzt auch über die Jahresgrenze hinaus aktualisiert

v1.2.20210620

* _NEU_: Umstellung auf maximal 30 vewrschiedene Abfallarten
* _NEU_: Bei Änderung des Standortes werden alle Abfallarten deaktiviert
* _FIX_: IPS_SetProperty nicht mehr notwendig
* _FIX_: Status wird jetzt bei nicht aktivierter Aktualisierung auf 'Inaktiv' gesetzt
* _FIX_: Unter Umständen konnte die Erzeugung der Statusvariablen fehlschlagen

v1.1.20210423

* _FIX_: HotFix für doppelte Abfallarten (fehlerhafte Datenlieferung)

v1.0.20210406

* _NEU_: Initialversion

## Entwickler

Seit nunmehr über 10 Jahren fasziniert mich das Thema Haussteuerung. In den letzten Jahren betätige ich mich auch intensiv in der Symcon Community und steuere dort verschiedenste Skript und Module bei. Ihr findet mich dort unter dem Namen @pitti ;-)

[![GitHub](https://img.shields.io/badge/GitHub-@wilkware-181717.svg?style=for-the-badge&logo=github)](https://wilkware.github.io/)

## Spenden

Die Software ist für die nicht kommerzielle Nutzung kostenlos, über eine Spende bei Gefallen des Moduls würde ich mich freuen.

[![PayPal](https://img.shields.io/badge/PayPal-spenden-00457C.svg?style=for-the-badge&logo=paypal)](https://www.paypal.com/cgi-bin/webscr?cmd=_s-xclick&hosted_button_id=8816166)

## Lizenz

Namensnennung - Nicht-kommerziell - Weitergabe unter gleichen Bedingungen 4.0 International

[![Licence](https://img.shields.io/badge/License-CC_BY--NC--SA_4.0-EF9421.svg?style=for-the-badge&logo=creativecommons)](https://creativecommons.org/licenses/by-nc-sa/4.0/)
