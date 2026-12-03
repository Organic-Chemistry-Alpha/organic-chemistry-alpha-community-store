# OCA Community Store

[Polski](README.md) · [Deutsch](README.de.md) · [English](README.en.md)

A free equipment storefront based on the work developed for **organicchemistryalpha.com**. It includes a specification catalogue, a buyer’s guide and a staged shipping and payment checkout.

This project is for people who cannot afford to commission their own website. You can download the code for free, adapt its design, run your own commercial store and redistribute your changes under the licence terms.

## Set up your own shop

You need WordPress with permission to install plugins and themes. You can start on your own computer for free. A public shop usually needs hosting, a domain, HTTPS and your own payment configuration. Your payment provider may charge transaction fees. Tested with WordPress 7.1.5, WooCommerce 11.3.1, PHP 8.4 and MariaDB 11.8. [WooCommerce requirements](https://woocommerce.com/document/server-requirements/).

1. In your WordPress dashboard, open **Plugins → Add New Plugin**. Search for “WooCommerce”, install and activate it. Choose your country and currency in the setup wizard.
2. Download the [theme ZIP](https://raw.githubusercontent.com/Organic-Chemistry-Alpha/organic-chemistry-alpha-community-store/main/dist/oca-community-theme.zip). Open **Appearance → Themes → Add New Theme → Upload Theme**. Select the ZIP, install it and activate it.
3. Download the [plugin ZIP](https://raw.githubusercontent.com/Organic-Chemistry-Alpha/organic-chemistry-alpha-community-store/main/dist/oca-community.zip). Open **Plugins → Add New Plugin → Upload Plugin**, select the ZIP, install and activate.
4. Open **Tools → OCA Community Store**. Select **Polski**, **Deutsch** or **English** and click **Import store**. Tick the homepage box if you want to use the imported landing page as your homepage.
5. Open the storefront from the import confirmation. Replace the examples under **Products**. Adjust colours, header and footer in **Appearance → Editor**. Set up your own shipping zones, taxes and payments in **WooCommerce → Settings**. Complete a test order using your provider’s test mode before opening for sales.

## What you get

The importer creates **five pages and three sample products**. The pages cover home, catalogue, field guide, shipping and payment. Typing filters the displayed items, and submitting the form searches the full shop. Products use standard WooCommerce product pages, pricing, cart and checkout. Rerunning the import preserves existing items and manual edits. The language choice sets the kit’s interface and newly imported demo content. WordPress has its own site language setting.

The WooCommerce block checkout has separate shipping and payment steps. Each has a URL and uses the same cart. Configure the services under **WooCommerce → Settings → Shipping** or **Payments**.

## Source code

[plugin](plugin) and [theme](theme) hold the editable sources for both installable packages. The release also includes **384 source files** from the original theme, overrides and **45 project modules**. They cover search, accessibility, delivery maps, SEO and scientific visualisation. You can import the full source without Git. Click **Code → Download ZIP**, extract the download and open a terminal in the project folder. This command verifies SHA-256 checksums and reconstructs the published source tree in an empty folder.

```sh
python3 tools/unpack-source.py community-source
```

On Windows, use `py` in place of `python3`. `python3 tools/build.py` rebuilds both installable ZIPs. Before importing, edit the demo copy under `languages/*.json` inside the plugin. You can edit previously imported products in WordPress.

The archives under [source](source) let you adapt individual features. Production modules can require particular templates, settings and other plugins. Integrate them individually on a test copy. The public kit uses neutral demonstration products. Customer and order data, addresses, account identifiers, externally supplied media, keys and service settings are excluded. Addresses under `example.invalid` in the archived code are configuration placeholders.

Only browser-visible resources were available for `ocamol-public 1.1.0` and `ocamol-logo 1.0.0`. Their complete PHP implementations were unavailable. The edition runs independently.

## Estimated cost to commission an equivalent site

This model dated 3 December 2026 estimates commissioning a comparable storefront from scratch. Rates are published provider examples. The **260–450 hours** are an effort assumption. Each range multiplies low effort by the low rate and high effort by the high rate. The figures are before tax and exclude brand value, domain, licensed content, advertising, ongoing maintenance and transaction fees. Installing the ready-made kit takes substantially less work.

| Market | Hourly rate | Estimated project cost |
|---|---:|---:|
| Poland | 200–250 PLN | **52 000–112 500 PLN** |
| Germany | 130–160 EUR | **33 800–72 000 EUR** |
| USA | 175–250 USD | **45 500–112 500 USD** |

| Workstream | Hours |
|---|---:|
| Discovery, design and information architecture | 35–60 |
| Theme, catalogue and interfaces | 60–100 |
| Features, integrations and data | 95–170 |
| Localisation, testing and handover | 70–120 |

Published rate references — [Webinity](https://webinity.com/pl/cennik/) · [Fluri](https://fluri.pl/programista-wordpress/) · [wp-agentur.de](https://wp-agentur.de/leistungen/preise/) · [Your WP Guy](https://ishouldbeyourwpguy.com/woocommerce-developer/).

## Operation and licence

If cart or checkout is missing, open **WooCommerce → Status → Tools** and create the default WooCommerce pages. Back up the shop before changing themes or applying major updates. Deactivation retains pages and products. Reactivating restores the shortcode views. Commercial use is permitted. Preserve notices and satisfy the licence terms when redistributing.

[GPL-2.0-or-later](LICENSE) · [Third-party notices](NOTICES.md) · [Checksums](SHA256SUMS) · [Source inventory](SOURCE.md)
