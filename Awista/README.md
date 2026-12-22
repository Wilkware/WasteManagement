# ♻️ AWISTA Kommunal

[![Home](https://img.shields.io/badge/Home-wilkware.de-0b1830.svg?style=flat-square)](https://wilkware.de/module/abfallwirtschaft/awista/)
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

Das Modul nutzt die Daten des Dienstes hinter der AWISTA Kommunal-App (www.awista-app.de) zur Berechnung der bevorstehenden Entsorgungstermine in Düsseldorf.
Angeboten werden die Entsorgungsarten Restmülltonne, Biotonne, Papiertonne, Wertstofftonne und die Weihnachtsbaumabholung.

Abgerufen werden die Termine der nächsten 90 Tage. Feiertagsverschiebungen sind darin bereits berücksichtigt.

_HINWEIS:_ Der ICS-Download der Webseite awista-kommunal.de ist durch einen Botschutz gesperrt und lässt sich daher nicht über das Modul _Abfall_ICS_ abrufen.
Der hier genutzte Dienst ist nicht öffentlich dokumentiert und kann sich ohne Ankündigung ändern.

### 2. Voraussetzungen

* Symcon ab Version 8.1

### 3. Installation

* Über den Modul Store die Bibliothek _Abfallwirtschaft_ installieren.
* Alternativ über das Modul Control folgende URL hinzufügen.  
`https://github.com/Wilkware/WasteManagement` oder `git://github.com/Wilkware/WasteManagement.git`

### 4. Einrichtung

* Unter 'Instanz hinzufügen' ist das _Awista_-Modul (Alias: _Abfallwirtschaft (AWISTA Kommunal)_, _Entsorgungskalender (AWISTA Kommunal)_) unter dem Hersteller '(Geräte)' aufgeführt.

__Konfigurationsseite__:

Entsprechend der gewählten Auswahl verändert sich das Formular dynamisch.
Man gibt Straße und Hausnummer ein (z.B. `Merkurstraße 45`) und startet die Suche über "Suchen".
Alternativ kann man die ID aus der Adresszeile des Online-Abfallkalenders eintragen (`https://www.awista-kommunal.de/abfallkalender/<ID>`).
Gibt es genau einen Treffer, wird die Adresse direkt ausgewählt. Danach werden nur die Entsorgungsarten angezeigt, die für die Adresse angeboten werden.

VORSICHT: eine Änderung der Auswahl bedingt ein Update der Statusvariablen!!!

Einstellungsbereich:

> 🔗 Online Dienst ...

Name                    | Beschreibung
----------------------- | ----------------------------------
Anbieter                | 'AWISTA Kommunal (awista-kommunal.de)'
Land                    | Landesauswahl (derzeit nur DE)

> ♻️ Abfallwirtschaft ...

Name                    | Beschreibung
----------------------- | ---------------------------------
Adresse suchen          | Straße und Hausnummer oder ID des Online-Abfallkalenders mit Schaltfläche "Suchen"
Adresse                 | Adresse aus dem Suchergebnis
Entsorgungen            | Entsorgungsarten Restmülltonne, Biotonne, Papiertonne, Wertstofftonne und Weihnachtsbaum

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

_HINWEIS:_ Die Wertstofftonne der AWISTA ist in den Abfallgruppen standardmäßig der gelben Tonne zugeordnet.

> ⚙️ Erweiterte Einstellungen ...

Name                                                    | Beschreibung
------------------------------------------------------- | ---------------------------------
Tägliche Aktualisierung aktivieren?                     | Status, ob das tägliche Update aktiv oder inaktiv ist
Variablen für nicht ausgewählte Entsorgungen erstellen? | Status, ob für nicht genutzte Entsorgungen auch Variablen angelegt werden sollen, standardmäßig nein
Datenprüfung (Warnvariable)                             | Optionale Warnvariable bei fehlenden Terminen: _Aus_ (Standard), _Keine Termine mehr vorhanden_ (alle ausgewählten Entsorgungsarten ohne Termin) oder _Mindestens eine Entsorgungsart ohne Termin_
Anschließendes Ausführen eines Skriptes                 | Skript, welches nach dem Update der Termine ausgeführt wird, z.B. für Sortierung usw.

_HINWEIS:_ Der Weihnachtsbaum wird nur einmal im Jahr abgeholt. Wer die Datenprüfung _Mindestens eine Entsorgungsart ohne Termin_ nutzt, sollte den Weihnachtsbaum nur in der Saison auswählen.

_HINWEIS:_ Liefert der Dienst für keine der ausgewählten Entsorgungsarten mehr einen Termin, wird unabhängig von der Datenprüfung eine Warnung ins Log geschrieben (`SECURITY CHECK: NO DATA!!!`).
Mit der Warnvariable kann man darauf zusätzlich per Ereignis reagieren, z.B. mit einer Push-Nachricht.

_HINWEIS:_ Dem Skript werden die Variablen __'TIMESTAMP'__ und __'DATA'__ mitgegeben. DATA beinhaltet JSON kodiert das Array der ausgewählten Abfuhrtermine. Der Feldindex(key) ist der interne Verarbeitungsname der Müllart. Über den Ident kann der Variablenname klar zugeordnet werden.

__Beispiel:__
```json
{
  "Restmülltonne": {
    "ident": "ResidualWaste",
    "date": "29.12.2026"
  },
  "Biotonne": {
    "ident": "OrganicWaste",
    "date": "04.01.2027"
  },
  "Papiertonne": {
    "ident": "PaperWaste",
    "date": "30.12.2026"
  },
  "Wertstofftonne": {
    "ident": "RecyclableWaste",
    "date": "30.12.2026"
  },
  "Weihnachtsbaum": {
    "ident": "ChristmasTree",
    "date": "11.01.2027"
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
ResidualWaste        | Restmülltonne        | String  | Nächster Abholtermin Restmülltonne
OrganicWaste         | Biotonne             | String  | Nächster Abholtermin Biotonne
PaperWaste           | Papiertonne          | String  | Nächster Abholtermin Papiertonne
RecyclableWaste      | Wertstofftonne       | String  | Nächster Abholtermin Wertstofftonne
ChristmasTree        | Weihnachtsbaum       | String  | Nächster Abholtermin Weihnachtsbaum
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
void AWIST_LookAhead(int $InstanzID);
```

Stellt in der Visualisierung den für Folgetage anstehenden Entsorgungstermine dar.  
Die Funktion liefert keinerlei Rückgabewert.

__Beispiel__: `AWIST_LookAhead(12345);`

```php
void AWIST_Update(int $InstanzID);
```

Holt die nächsten anstehenden Entsorgungstermine für die gewählten Entsorgungsarten.  
Die Funktion liefert keinerlei Rückgabewert.

__Beispiel__: `AWIST_Update(12345);`

### 9. Versionshistorie

v5.6.20261222

* _NEU_: Initialversion

## Danksagung

Ich möchte mich für die Unterstützung bei der Entwicklung dieses Moduls bedanken bei ...

* _@da8ter_ : für die Entwicklung des Moduls und die Anbindung an den Dienst der AWISTA Kommunal-App :-)

Vielen Dank!

## Entwickler

Seit nunmehr über 10 Jahren fasziniert mich das Thema Haussteuerung. In den letzten Jahren betätige ich mich auch intensiv in der Symcon Community und steuere dort verschiedenste Skript und Module bei. Ihr findet mich dort unter dem Namen @pitti ;-)

[![GitHub](https://img.shields.io/badge/GitHub-@wilkware-181717.svg?style=for-the-badge&logo=github)](https://wilkware.github.io/)

## Spenden

Die Software ist für die nicht kommerzielle Nutzung kostenlos, über eine Spende bei Gefallen des Moduls würde ich mich freuen.

[![PayPal](https://img.shields.io/badge/PayPal-spenden-00457C.svg?style=for-the-badge&logo=paypal)](https://www.paypal.com/cgi-bin/webscr?cmd=_s-xclick&hosted_button_id=8816166)

## Lizenz

Namensnennung - Nicht-kommerziell - Weitergabe unter gleichen Bedingungen 4.0 International

[![Licence](https://img.shields.io/badge/License-CC_BY--NC--SA_4.0-EF9421.svg?style=for-the-badge&logo=creativecommons)](https://creativecommons.org/licenses/by-nc-sa/4.0/)
