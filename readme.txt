=== Honey Hen Frost Dates & Planting Window ===
Contributors: honeyhenhomestead
Tags: garden, frost dates, planting calendar, hardiness zone, vegetables
Requires at least: 6.1
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Visitors enter a US ZIP code and see their hardiness zone, average frost dates, a frost countdown and what to plant now. No account, no tracking.

== Description ==

Honey Hen Frost Dates & Planting Window adds a small, friendly gardening tool to any page. A visitor types their US ZIP code (or picks their zone) and instantly sees:

* Their approximate USDA hardiness zone
* Their average last spring frost and first fall frost
* How many frost-free days they get
* A countdown to the next frost date
* **What to plant now**, and what is coming up in the next three weeks, for common vegetables like tomatoes, peppers, peas, lettuce, beans, squash and garlic

It is ideal for gardening blogs, homestead sites, garden clubs, nurseries, farm stands, community gardens and extension-style resource pages.

= Private and lightweight =

* Works entirely in the visitor's browser. ZIP codes are never sent to your server or to anyone else.
* No account, API key or external service.
* No cookies and no tracking.
* Small, self-contained files that only load on pages that use the tool.

= Easy to use =

* **Block:** add the "Honey Hen Frost Dates & Planting Window" block in the block editor.
* **Shortcode:** `[fdpw_frost_dates]` anywhere shortcodes work, including widgets.
* **Lock to one zone:** `[fdpw_frost_dates zone="7b"]` shows one zone only. Great for a local nursery or garden club.
* **Hide the planting list:** `[fdpw_frost_dates tasks="no"]`.
* **Add a heading:** `[fdpw_frost_dates title="When is our last frost?"]`.
* Set a default zone under **Settings > Frost Dates** so local dates show as soon as the page loads.

= About the data =

Zones come from the 2023 USDA Plant Hardiness Zone Map, matched by the first three digits of a ZIP code, so the result is approximate. Frost dates are typical averages for each zone, not readings from a specific weather station. A frost can still happen after the average date, so the tool always reminds visitors to check their local forecast before planting tender crops.

= Credit link (optional) =

The plugin can show a small link under the tool to a free planting schedule for 40+ vegetables at Honey Hen Homestead, the working off-grid homestead that makes this plugin. **The link is off by default** and only appears if you switch it on under Settings > Frost Dates.

= Source code and data =

All JavaScript and CSS in this plugin is plain, human-readable source. Nothing is minified, compiled or bundled, and no build tools are needed: you can read and edit every file as it is.

* `assets/fdpw.js` - the front-end tool.
* `assets/fdpw-data.js` - the bundled zone and frost-date data, with comments explaining its format.
* `assets/fdpw.css` - the styles.
* `blocks/frost-dates/editor.js` - the block editor controls.

The ZIP-to-zone table is based on the 2023 USDA Plant Hardiness Zone Map (public domain, https://planthardiness.ars.usda.gov/), matched by the first three digits of a ZIP code. The frost dates are general planning averages for each zone.

== Installation ==

1. In your dashboard, go to Plugins > Add New and search for "Honey Hen Frost Dates & Planting Window", or upload the plugin zip.
2. Activate the plugin.
3. Add the "Honey Hen Frost Dates & Planting Window" block to a page, or paste `[fdpw_frost_dates]` into a page, post or widget.
4. Optional: visit Settings > Frost Dates to set a default zone.

== Frequently Asked Questions ==

= Does it work outside the United States? =

Not yet. The ZIP lookup only covers US ZIP codes. Visitors anywhere can still pick a USDA zone from the list if they know their equivalent zone.

= How accurate are the frost dates? =

They are typical averages for each hardiness zone. Local conditions such as elevation, low spots and nearby water can make your garden colder or warmer than the zone average. Treat the dates as a planning guide, not a guarantee.

= Does it send visitor data anywhere? =

No. All lookups happen in the visitor's browser using data bundled with the plugin. Nothing is stored and nothing is sent.

= Can I change the colors? =

Yes. The tool uses simple CSS classes that start with `fdpw-`, so you can restyle it from your theme's Additional CSS.

= Why is there no frost date for my zone? =

In zones 11 and warmer, frost is rare, so there is no spring or fall frost date to plan around. The tool says so instead of showing misleading dates.

== Screenshots ==

1. A visitor types their ZIP code and sees their zone, average frost dates, a countdown and what to plant now.
2. Set a fixed zone with [fdpw_frost_dates zone="8a"] to show your own garden's calendar without the lookup form.
3. The widget on a phone.

== Changelog ==

= 1.0.0 =
* First release.

== Upgrade Notice ==

= 1.0.0 =
First release.
