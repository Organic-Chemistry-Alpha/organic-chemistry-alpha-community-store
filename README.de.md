# OCA Community Store

[Polski](README.md) · [Deutsch](README.de.md) · [English](README.en.md)

Kostenloser Ausstattungsshop auf Grundlage der Entwicklung für **organicchemistryalpha.com**. Er enthält einen Produktkatalog mit Spezifikationen, einen Einkaufsratgeber und einen mehrstufigen Checkout.

Dieses Projekt ist für Menschen gedacht, denen die finanziellen Mittel für eine eigene Agenturwebsite fehlen. Du kannst den Code kostenlos herunterladen, anpassen, einen eigenen Shop betreiben und Änderungen unter den Lizenzbedingungen weitergeben.

## Einen eigenen Shop einrichten

Du brauchst WordPress mit der Möglichkeit, eigene Plugins und Themes zu installieren. Auf dem eigenen Rechner kannst du kostenlos starten. Für den öffentlichen Betrieb fallen meist Hosting- und Domainkosten an. Richte HTTPS und eigene Zahlungsarten ein. Zahlungsanbieter können Transaktionsgebühren berechnen. Getestet mit WordPress 7.1.5, WooCommerce 11.3.1, PHP 8.4 und MariaDB 11.8. [WooCommerce-Systemanforderungen](https://woocommerce.com/document/server-requirements/).

1. Öffne im WordPress-Dashboard **Plugins → Neues Plugin hinzufügen**. Suche „WooCommerce“, installiere und aktiviere es. Wähle im Assistenten dein Land und deine Währung.
2. Lade das [Theme als ZIP](https://raw.githubusercontent.com/Organic-Chemistry-Alpha/organic-chemistry-alpha-community-store/main/dist/oca-community-theme.zip) herunter. Unter **Design → Themes → Theme hinzufügen → Theme hochladen** wählst du die ZIP-Datei und aktivierst das Theme.
3. Lade das [Plugin als ZIP](https://raw.githubusercontent.com/Organic-Chemistry-Alpha/organic-chemistry-alpha-community-store/main/dist/oca-community.zip) herunter. Öffne **Plugins → Neues Plugin hinzufügen → Plugin hochladen**, wähle die ZIP-Datei und aktiviere das Plugin.
4. Öffne **Werkzeuge → OCA Community Store**. Wähle **Polski**, **Deutsch** oder **English** und klicke auf **Shop importieren**. Aktiviere das Kontrollkästchen, wenn du die Startseite umstellen möchtest.
5. Öffne die Startseite über den Link nach dem Import. Ersetze unter **Produkte** die Beispiele durch dein Sortiment. Passe unter **Design → Website-Editor** Farben, Kopf- und Fußzeile an. Unter **WooCommerce → Einstellungen** hinterlegst du Versandzonen, Steuern und Zahlungsarten. Prüfe den Bestellweg im Testmodus vor dem Start.

## Lieferumfang

Der Import erstellt **fünf Seiten und drei Beispielprodukte**. Die Seiten umfassen Start, Katalog, Ratgeber, Versand und Zahlung. Beim Tippen filtert der Katalog die angezeigten Artikel und bietet eine Suche im gesamten Shop an. Produkte verwenden die regulären WooCommerce-Produktseiten, Preise, Warenkorb und Kasse. Erneute Importe erhalten bestehende Einträge und manuelle Änderungen. Die Sprachauswahl betrifft die Paketoberfläche und neu importierte Demo-Inhalte. WordPress hat eine eigene Spracheinstellung.

Der WooCommerce-Block-Checkout hat eigene Schritte für Versand und Zahlung. Jeder Schritt hat eine URL und verwendet denselben Warenkorb. Öffne **WooCommerce → Einstellungen → Versand** oder **Zahlungen**.

## Quellcode

[plugin](plugin) und [theme](theme) enthalten den editierbaren Code der Installationspakete. Zusätzlich stehen **384 Quelldateien** aus Theme, Anpassungen und **45 Modulen** des Ausgangsprojekts bereit. Dazu gehören Suche, Barrierefreiheit, Versandkarten, SEO und wissenschaftliche Visualisierung. Für den vollständigen Quellimport brauchst du kein Git. Wähle auf GitHub **Code → Download ZIP**, entpacke die Datei und öffne im Projektordner ein Terminal. Der folgende Befehl prüft die SHA-256-Prüfsummen und rekonstruiert den veröffentlichten Quellbaum in einem leeren Ordner.

```sh
python3 tools/unpack-source.py community-source
```

Unter Windows kannst du `py` statt `python3` verwenden. `python3 tools/build.py` baut beide Installations-ZIPs neu. Demo-Texte stehen vor dem Import in `languages/*.json` im Pluginordner. Bereits importierte Produkte bearbeitest du in WordPress.

Die Archive unter [source](source) dienen dazu, einzelne Funktionen zu übernehmen. Produktionsmodule können bestimmte Templates, Einstellungen oder weitere Plugins voraussetzen. Integriere sie einzeln auf einer Testkopie. Die öffentliche Edition verwendet neutrale Beispieldaten. Kunden- und Bestelldaten, Anschriften, Kontokennungen, externe Medien, Schlüssel und Diensteinstellungen sind ausgenommen. `example.invalid` kennzeichnet im archivierten Code Stellen für die eigene Konfiguration.

Von `ocamol-public 1.1.0` und `ocamol-logo 1.0.0` enthielt der gesicherte Stand nur im Browser sichtbare Ressourcen. Der vollständige PHP-Code fehlt. Die Edition läuft eigenständig.

## Kosten einer vergleichbaren Agenturumsetzung

Das Modell vom 3. Dezember 2026 schätzt die Kosten einer Neuentwicklung mit vergleichbarem Umfang. Die Sätze sind veröffentlichte Anbieterbeispiele. Der Aufwand von **260–450 Stunden** ist eine Modellannahme. Die untere Grenze multipliziert den niedrigsten Aufwand mit dem niedrigsten Satz, die obere Grenze den höchsten Aufwand mit dem höchsten Satz. Die Beträge vor Steuern klammern Marken- und Domainwert, lizenzierte Inhalte, Werbung, laufenden Betrieb und Zahlungsgebühren aus. Die Installation der fertigen Pakete ist deutlich kürzer.

| Markt | Stundensatz | Geschätzte Projektkosten |
|---|---:|---:|
| Polen | 200–250 PLN | **52 000–112 500 PLN** |
| Deutschland | 130–160 EUR | **33 800–72 000 EUR** |
| USA | 175–250 USD | **45 500–112 500 USD** |

| Arbeitspaket | Stunden |
|---|---:|
| Konzeption, Gestaltung und Informationsarchitektur | 35–60 |
| Theme, Katalog und Oberflächen | 60–100 |
| Funktionen, Integrationen und Daten | 95–170 |
| Lokalisierung, Tests und Übergabe | 70–120 |

Anbieterpreise — [Webinity](https://webinity.com/pl/cennik/) · [Fluri](https://fluri.pl/programista-wordpress/) · [wp-agentur.de](https://wp-agentur.de/leistungen/preise/) · [Your WP Guy](https://ishouldbeyourwpguy.com/woocommerce-developer/).

## Betrieb und Lizenz

Fehlen Warenkorb oder Kasse? Öffne **WooCommerce → Status → Werkzeuge** und erstelle die Standardseiten. Sichere den Shop vor Themewechseln und größeren Updates. Die Deaktivierung lässt Seiten und Produkte bestehen. Nach der Reaktivierung werden die Shortcodes wieder gerendert. Kommerzielle Nutzung ist gestattet. Beachte bei der Weitergabe die Lizenzbedingungen und erhalte die Urhebervermerke.

[GPL-2.0-or-later](LICENSE) · [Urhebervermerke und Fremdlizenzen](NOTICES.md) · [Prüfsummen](SHA256SUMS) · [Quellverzeichnis](SOURCE.md)
