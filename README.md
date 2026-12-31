# LinkStatus für IP-Symcon ab 7.0

Nach Veröffentlichung im Repository die URL https://github.com/Malle80/IPSymcon-LinkStatus.git unter Module Control hinzufügen. Alternativ die entpackte Bibliothek lokal über Module Control einbinden. Der Bibliotheksordner enthält direkt die library.json.

1. Eine Instanz „LinkStatus – Gerätegruppe“ anlegen.
2. Unter Geräte pro Verbraucher eine Zeile hinzufügen und eine boolesche Statusvariable wählen. Der Gerätename ist optional.
3. Leistung und Energie nach Bedarf unabhängig aktivieren. Für jede aktive Summe pro Zeile eine Integer- oder Float-Variable in W bzw. kWh auswählen.
4. Änderungen übernehmen. Die Gruppe berechnet die Werte sofort und bei Änderungen der Quellen neu.

Der Gesamtstatus ist an, sobald mindestens ein Gerät an ist. Die Summen enthalten auch Messwerte ausgeschalteter Geräte, etwa Standby-Verbrauch. Die Gesamtenergie ist die Summe der aktuellen Zählerstände. Ein Zählerreset wirkt direkt auf die Summe. Es erfolgt keine Einheitenumrechnung.

Beim Deaktivieren einer Summe entfernt das Modul deren Ausgabevariable. Die Auswahl der Quellen bleibt gespeichert.

Bei fehlenden, ungeeigneten oder je Spalte doppelt ausgewählten Quellen meldet die Instanz Fehler 201. Die Ausgaben berücksichtigen dann nur gültige Quellen, jede je Spalte einmal. Ohne gültigen Status ist der Gesamtstatus aus. Eine leere Gruppe ist inaktiv. Keine gegenseitigen Abhängigkeiten zwischen Gruppen einrichten.
