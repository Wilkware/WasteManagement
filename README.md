# ♻️ Abfallwirtschaft (Waste Management)

[![Home](https://img.shields.io/badge/Home-wilkware.de-0b1830.svg?style=flat-square)](https://wilkware.de/module/abfallwirtschaft/)
[![Version](https://img.shields.io/badge/Symcon-PHP--Bibliothek-purple.svg?style=flat-square)](https://www.symcon.de/service/dokumentation/entwicklerbereich/sdk-tools/sdk-php/)
[![Product](https://img.shields.io/badge/Symcon%20Version-8.1-blue.svg?style=flat-square)](https://www.symcon.de/produkt/)
[![License](https://img.shields.io/badge/License-CC%20BY--NC--SA%204.0-green.svg?style=flat-square)](https://creativecommons.org/licenses/by-nc-sa/4.0/)
[![Actions](https://img.shields.io/github/actions/workflow/status/wilkware/WasteManagement/ci.yml?branch=main&label=CI&style=flat-square)](https://github.com/Wilkware/WasteManagement/actions)

Symcon Modulbibliothek für die Visualisierung von Entsorgungsterminen.  
Die Bibliothek nutzt verschiedene Online-Dienste um bevorstehende Entsorgungstermine (Entsorgungskalender) in Symcon zu integrieren.

Folgende Module beinhaltet diese Bibliothek:

- __Abfallwirtschaft Konfigurator__ ([Dokumentation](WasteManagementConfigurator))  
    Konfiguration aller verfügbaren Instanzen pro Online Dienst.

- __Abfall_APP__ ([Dokumentation](Abfall_APP))  
    Abfall+ ist die Lösung für elektronische Bürgerdienste in der Abfallwirtschaft.

- __Abfall_ICS__ ([Dokumentation](Abfall_ICS))  
    Abfalldaten aus Kalenderdatei (iCal-Datei) auslesen.

- __Abfall_IO__ ([Dokumentation](Abfall_IO))  
    Abfall+ ist die Lösung für elektronische Bürgerdienste in der Abfallwirtschaft.

- __AbfallNavi__ ([Dokumentation](AbfallNavi))  
    Der digitale Abfallkalender der regio IT für die Abfallentsorgung.

- __Awido__ ([Dokumentation](Awido))  
    Der AWIDO (Alle wichtigen Daten online) - Service.

- __Awista__ ([Dokumentation](Awista))  
    Der Abfallkalender der AWISTA Kommunal für Düsseldorf.

- __MuellMax__ ([Dokumentation](MuellMax))  
    Müllmax Abfallkalender – barrierefrei online und gedruckt.

- __MyMuell__ ([Dokumentation](MyMuell))  
    MyMüll.de für die saubere Organisierung von Abfall und Wertstoffe.

- __Sector27__ ([Dokumentation](Sector27))  
    Der digitale Müllkalender von sector27.

__HINWEIS:__ Über diese [Suchseite](https://wilkware.de/apps/abfallwirtschaft-suche/) kann man ganz schnell herausfinden ob die eigene Stadt/Gemeinde von einem der aufgelisteten Dienste unterstützt wird! :+1:

## Historie

- 2026-12-22: Modul Awista (AWISTA Kommunal Düsseldorf)
- 2026-10-30: Modul Sector27 (sector27 Müllkalender), Anpassung Abfall.APP an die geänderte Schnittstelle, Einstellung "Größte Ansicht" für Kacheln, Vereinheitlichung aller Module
- 2026-08-31: Unterstützung von neuen Top-Level-Domains, Automatischer Cache Update für TileVisu
- 2026-07-10: Kompatibilität v8.1 , Umstellung auf Strict-Modus, Support für Kachel-Visualisierung
- 2026-06-22: Datenübergabe an Skript, Kleinere Fehlerbehebungen
- 2025-05-27: Modul Abfall_APP (App Abfall+)
- 2025-01-07: Internationalisierte Anbieterauswahl
- 2024-07-02: Look-Ahead Visualiserung eingebaut
- 2024-03-04: Modul Abfall_ICS (Kalender ICS-Datei)
- 2023-11-19: Modul MuellMax (MüllMax DE)
- 2023-01-24: Modul Awido (Script-Fix)
- 2022-10-20: Modul AbfallNavi (Regio IT)
- 2022-03-09: Modul MyMuell Multi-Domain-Fähigkeit
- 2021-11-09: Modul MyMuell (mymüll.de)
- 2021-04-06: Modul Abfall_IO (Abfall+)
- 2021-04-04: Modul Abfallwirtschaft Konfigurator (Waste Management Configurator)
- 2017-01-03: Modul Awido

## Entwickler

Seit nunmehr über 10 Jahren fasziniert mich das Thema Haussteuerung. In den letzten Jahren betätige ich mich auch intensiv in der Symcon Community und steuere dort verschiedenste Skript und Module bei. Ihr findet mich dort unter dem Namen @pitti ;-)

[![GitHub](https://img.shields.io/badge/GitHub-@wilkware-181717.svg?style=for-the-badge&logo=github)](https://wilkware.github.io/)

## Spenden

Die Software ist für die nicht kommerzielle Nutzung kostenlos, über eine Spende bei Gefallen der Bibliothek würde ich mich freuen.

[![PayPal](https://img.shields.io/badge/PayPal-spenden-00457C.svg?style=for-the-badge&logo=paypal)](https://www.paypal.com/cgi-bin/webscr?cmd=_s-xclick&hosted_button_id=8816166)

## Lizenz

Namensnennung - Nicht-kommerziell - Weitergabe unter gleichen Bedingungen 4.0 International

[![Licence](https://img.shields.io/badge/License-CC_BY--NC--SA_4.0-EF9421.svg?style=for-the-badge&logo=creativecommons)](https://creativecommons.org/licenses/by-nc-sa/4.0/)
