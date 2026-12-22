# ♻️ Abfallwirtschafts-Konfigurator (Waste Management Configurator)

[![Home](https://img.shields.io/badge/Home-wilkware.de-0b1830.svg?style=flat-square)](https://wilkware.de/module/abfallwirtschaft/configurator/)
[![Version](https://img.shields.io/badge/Symcon-PHP--Modul-red.svg?style=flat-square)](https://www.symcon.de/service/dokumentation/entwicklerbereich/sdk-tools/sdk-php/)
[![Product](https://img.shields.io/badge/Symcon%20Version-8.1-blue.svg?style=flat-square)](https://www.symcon.de/produkt/)
[![Version](https://img.shields.io/badge/Modul%20Version-5.6.20261222-orange.svg?style=flat-square)](https://github.com/Wilkware/WasteManagement)
[![License](https://img.shields.io/badge/License-CC%20BY--NC--SA%204.0-green.svg?style=flat-square)](https://creativecommons.org/licenses/by-nc-sa/4.0/)
[![Actions](https://img.shields.io/github/actions/workflow/status/wilkware/WasteManagement/ci.yml?branch=main&label=CI&style=flat-square)](https://github.com/Wilkware/WasteManagement/actions)

Symcon Modul für die Verwaltung von Online Diensten zur Bestimmung von Entsorgungsterminen.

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

Mit Hilfe des Konfigurations-Moduls kann man schnell und einfach den zu nutzenden Online-Dienst für die Bereitstellung der Entsorgungstermine auswählen und die dazugehörigen Modul-Instanzen verwalten bzw. anlegen.

Derzeit unterstützt der Konfigurator folgende Anbieter:

* [AWIDO](https://awido-online.de) - "Die Web-Anwendung mit alle wichtigen Entsorgungstermine online!"
* [Abfall+](https://abfallplus.de) - "Die Gesamtlösung für elektronische Bürgerdienste in der Abfallwirtschaft!"
* [MyMüll.de](https://mymuell.de) - "Abfall und Wertstoffe sauber organisiert!"
* [AbfallNavi](https://regioit.de) - "Der digitale Abfallkalender der regio IT für die Abfallentsorgung!"
* [MüllMax](https://muellmax.de) - "Müllmax Abfallkalender barrierefrei online und gedruckt."
* [Abfall.ICS](https://wilkware.de/module/abfallwirtschaft/wmics/) - "Abfalldaten via Kalenderdatei ICS auslesen."
* [Abfall.APP](https://abfallplus.de) - "Abfall+ ist die Lösung für die Herausforderungen der Abfallwirtschaft."
* [sector27](https://muellkalender.sector27.de) - "Der digitale Müllkalender von sector27."

__HINWEIS:__ Über diese [Suchseite](https://wilkware.de/apps/abfallwirtschaft-suche/) kann man ganz schnell herausfinden ob die eigene Stadt/Gemeinde von einem der aufgelisteten Dienste unterstützt wird! :+1:

Wenn jemand noch weitere kennt, bitte einfach bei mir melden!

### 2. Voraussetzungen

* Symcon ab Version 8.1

### 3. Installation

* Über den Modul Store die Bibliothek _Abfallwirtschaft_ installieren.
* Alternativ über das Modul Control folgende URL hinzufügen.  
`https://github.com/Wilkware/WasteManagement` oder `git://github.com/Wilkware/WasteManagement.git`

### 4. Einrichtung

* Unter 'Instanz hinzufügen' ist das _Abfallwirtschaft Konfigurator_-Modul unter dem Hersteller '(Konfigurator)' aufgeführt.

__Konfigurationsseite__:

Innerhalb der Konfiguratorliste wird anhand des verfügbaren Dienstes gruppiert.
Man kann pro Dienst mehrere Instanzen anlegen und auch wieder löschen.

Einstellungsbereich:

Es gibt keine Einstellungen.

Aktionsbereich:

Name                         | Beschreibung
---------------------------- | ---------------------------------
Anbieter                     | Konfigurationsliste zum Verwalten der entsprechenden Instanzen

### 5. Statusvariablen

Es werden keine Statusvariablen angelegt.

### 6. Darstellungen

Es werden keine Darstellungen oder Profile benötigt.

### 7. Visualisierung

Es ist keine weitere Steuerung oder gesonderte Darstellung integriert.

### 8. Befehlsreferenz

Das Modul bietet keine direkten Funktionsaufrufe.

### 9. Versionshistorie

v5.6.20261222

* _NEU_: Unterstützung für AWISTA Kommunal (Modul Awista)

v5.3.20261030

* _NEU_: Unterstützung für sector27 (Modul Sector27)
* _FIX_: Mehrere Instanzen eines Anbieters werden in der Liste korrekt angezeigt
* _FIX_: Timeouts und Fehlerbehandlung beim Laden der Anbieterdaten
* _FIX_: Dokumentation überarbeitet und vereinheitlicht

v5.2.20260902

* _FIX_: Ampelfarben im HTML Widget gefixt
* _NEU_: Neuer Visualisierungstyp für TileVisu eingeführt (Maximierung behält Darstellung)

v5.1.20260831

* _NEU_: Automatischer Cache Update für TileVisu (Restart Symcon)
* _FIX_: Support neuer Top-Level-Doamins

v5.0.20260710

* _NEU_: Kompatibilität auf Symcon 8.1 vereinheitlicht
* _NEU_: Umstellung auf Strict-Modus (IPSModuleStrict)
* _NEU_: Modulversion wird in Quellcodesektion angezeigt
* _FIX_: Modulkonfiguration überarbeitet und vereinheitlicht
* _FIX_: Interne Bibliotheken und Konfiguration überarbeitet und vereinheitlicht

v4.5.20260622

* _NEU_: Letzte Version für Symcon v6.4

v2.1.20240304

* _NEU_: Generischen Abfallkalender via iCal-Detei (ICS) hinzugefügt
* _FIX_: Übersetzungen nachgezogen
* _FIX_: Einige interne Vereinheitlichungen und Anpassungen

v2.0.20231119

* _NEU_: Onlinedienst MuellMax (muellmax.de) hinzugefügt
* _NEU_: Unterstützung für neuen Konfigurator der Version 7

v1.3.20220309

* _NEU_: Konfigurationsformular angepasst
* _NEU_: Onlinedienst AbfallNavi (regioit.de) hinzugefügt

v1.2.20211109

* _NEU_: Kompatibilität auf Symcon 6.0 hoch gesetzt
* _NEU_: Konfigurationsformular an die neuen Möglichkeiten der 6.0 angepasst

v1.1.20211109

* _NEU_: Onlinedienst MyMüll.de (www.mymuell.de) hinzugefügt

v1.0.20210404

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
