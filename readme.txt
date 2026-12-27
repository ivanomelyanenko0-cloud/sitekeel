=== Sitekeel – Activity Log & Audit Log with Plain-Language Timeline ===
Contributors: lukystile
Tags: activity log, audit log, change log, woocommerce, timeline
Requires at least: 6.3
Tested up to: 7.2
Stable tag: 1.2.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Activity log for WordPress and WooCommerce: a plain-language timeline of plugin, theme, settings, product, price, shipping and payment changes.

== Description ==

When something on a site suddenly looks different, sells less or breaks, the first question is always "what changed?". **Sitekeel** is an activity log and change log for WordPress and WooCommerce that answers it with one readable timeline:

**[Try the live demo](https://founder.cognitolab.net/sitekeel-demo/index.html)**: a real WordPress site in your browser, with a timeline of sample changes already filled in. No install needed.

* **WordPress:** plugins activated, deactivated or updated, theme switched or updated, WordPress updated, pages published or taken offline.
* **Site settings and people:** site address, permalink structure, open registration and the default role for new users; a new administrator, and role changes of existing users (by user ID only).
* **Menus and site design:** menus created, changed or deleted; navigation, templates and template parts such as the header edited in the site editor, or returned to the theme's version.
* **WooCommerce:** products published or taken offline, price, sale price and stock status changes.
* **WooCommerce shop setup:** shipping zones and methods added, removed, switched on or off or changed; payment methods switched on or off; taxes switched on or off, tax rates added, changed or deleted; coupons published, taken offline or expired.
* **Promotions and more, when those plugins are active:** Heralda bars turned on or off, rescheduled or retargeted; ProofBlocks banners, counters and pricing tables added to or removed from live pages; Filigrane setting changes; changes AI agents made through Tillkeeper.
* **Important changes stand out.** Filter the timeline to the changes that can take a promotion, a product or the whole shop offline - including a payment method switched off, a shipping method removed, a new administrator or a changed site address - and see them marked on the dashboard widget.
* **History of changes on every product, page, Heralda bar and coupon.** A box on the edit screen shows the latest changes to that one item - each price, each time it went offline - and who made them.
* **Search.** Find changes by the words you see: a product name, "price", a plugin, a value. Narrow the timeline to products, pages, menus, payment methods or one single item.
* **Notes.** Write down what the site can't see by itself, such as "moved to a new host" or "supplier raised the price", for the whole site or on one product or page. StoreWhy shows the same notes next to your sales.
* **Who did it.** Every change shows the user who made it, or "System" for automatic updates.
* **Your history, as long as you want it.** Keep changes for 30 days, 90 days, 6 months, 1 year, 2 years, or keep everything.
* **Portfolio screen.** See which CognitoLab plugins are active, what the timeline can see from each, and whether the WordPress AI Client is ready for plugins that use AI.

Nothing needs setting up: activate the plugin and the timeline starts filling in.

= Private and light =

The timeline stores IDs, types and before/after values of settings only - never customer names, emails, addresses or order contents. A new administrator or a role change is stored by user ID, without a name or email address. Payment method settings are never stored, only whether the method was switched on or off. Changes are collected in memory and written once at the end of the request, in a single query. Changes are kept for 90 days by default; choose another period under **Sitekeel > Settings**.

= Sitekeel Pro =

[Sitekeel Pro](https://cognitolab.net/products/sitekeel) is a separate add-on that exports any filtered view as CSV and tells you when an important change happens, by email, Slack, Microsoft Teams or webhook, with a daily digest of everything that changed.

= For developers =

Any plugin can add its own changes without depending on Sitekeel:

`do_action( 'cognitolab_journal_event', 'my-plugin', 'something_changed', array( 'object_type' => 'product', 'object_id' => 123, 'data' => array( 'before' => 'a', 'after' => 'b' ) ) );`

If nothing listens, the call does nothing.

== External services ==

This plugin does not connect to any external service. Everything is recorded and shown on your own site.

== Installation ==

1. Install and activate Sitekeel.
2. Open **Sitekeel** in the admin menu, or look at the **Recent site changes** widget on the dashboard.

== Frequently Asked Questions ==

= How do I see who changed what on my WordPress site? =

Activate Sitekeel and open **Sitekeel** in the admin menu. From then on, plugin, theme and page changes and WooCommerce product, price and stock changes appear in the timeline with the user who made it, or "System" for automatic updates. The latest changes are also on the **Recent site changes** dashboard widget.

= How do I see the history of one product or page? =

Open it for editing and look for the **History of changes** box below the editor. It shows the latest ten changes; the link under it opens all of them in the timeline. Administrators and shop managers see the box; developers can change that with the `skeel_can_see_history` filter.

= Are notes deleted with old changes? =

No. Notes stay until you delete them. Please don't put customer details in notes.

= Does it see shipping, payment and tax changes in WooCommerce? =

Yes. Shipping zones and methods, payment methods switched on or off, store-wide tax switches, tax rates and coupons all appear in the timeline. A coupon that expires on its own is added once a day, at the time it expired.

= A setting was changed and changed back. Why is it not in the timeline? =

When something is changed and set back within the same save, nothing changed in the end, so nothing is recorded.

= Does it record changes made before it was installed? =

No. The timeline starts when the plugin is activated.

= How long are changes kept? =

90 days by default. Under **Sitekeel > Settings** you can choose 30 days, 6 months, 1 year, 2 years, or keep everything. Older changes are removed once a day.

= Does it slow my site down? =

No. Sitekeel only does work when something actually changes - for example when a product sells out during checkout. Changes are gathered in memory and written in one query at the end of the request, and old entries are cleaned up once a day. Visitors browsing the shop trigger nothing.

= What happens to the timeline if I uninstall? =

The timeline is shared with other CognitoLab plugins that use it, such as StoreWhy. It is removed when the last of them is uninstalled.

== Screenshots ==

1. The timeline, with important changes marked.
2. The Portfolio screen: which plugins the timeline sees, and the WordPress AI status.
3. The Recent site changes dashboard widget.
4. "History of changes" on a product: every price change, who made it, and your notes.
5. Searching the timeline, and adding a note.

== Changelog ==

= 1.2.0 =
* New: "History of changes" box on the edit screen of products, pages, Heralda bars and coupons, with a field for a note.
* New: search in the timeline by product, page or plugin name, kind of change or value.
* New: filter the timeline by kind of item, or open the full history of one item.
* New: notes on the timeline, for the whole site or for one item, shared with StoreWhy.
* Fix: on a multisite network, a change made to another site in the same request (such as creating a site) was recorded on the wrong site. It is now recorded on the site it belongs to.
* Changed: the timeline table scrolls inside the page on phones.

= 1.1.0 =
* New: site settings in the timeline: site address, permalink structure, account registration and the default role for new users.
* New: a new administrator, and role changes of existing users (stored by user ID only).
* New: menus created, changed or deleted; navigation, templates and template parts edited in the site editor, or returned to the theme's version.
* New: WooCommerce shipping zones and methods, payment methods switched on or off, taxes and tax rates, coupons published, taken offline or expired.
* New: more important changes: site address, permalinks, new administrator, registration, default role, payment method switched off, taxes switched on or off, coupon expired, shipping zone deleted, shipping method removed or switched off.
* New: notes and Tillkeeper approval events from other CognitoLab plugins are described in plain language.
* Fix: several plugins activated or updated in one bulk action are now each recorded, not only the last one.
* Changes made and undone within the same save are no longer recorded.
* Edit links in the timeline for coupons, users and menus.

= 1.0.0 =
* First public release.
* Timeline of WordPress, WooCommerce and CognitoLab plugin changes, with source, period and "important only" filters.
* Choose how long changes are kept, up to keeping everything.
* Recent site changes dashboard widget.
* Portfolio screen with WordPress AI status.
