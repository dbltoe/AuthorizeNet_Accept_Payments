# Changelog

## v1.0.8 (2026-12-20)

- Tested on Zen Cart 2.0.2, 2.1.1 and 2.2.3, which are now in the manifest's list of supported versions.
- No other changes.
- Upgrading: put the `v1.0.8` folder beside the old one and click Upgrade in
  Plugin Manager; Modules > Payment keeps its settings and credentials.

## v1.0.7 (2026-12-04)

- **Fixed: an occasional "Accept.js is not loaded correctly" on the first
  click.** Authorize.Net's Accept.js arrives in two parts, and the module
  treated it as ready when only the first had loaded. On a slow connection the
  first click of Continue or Confirm could be answered with that message, and
  a second or third click then worked. The module now waits for the whole
  library, and if Authorize.Net still answers "not ready" it quietly tries
  once more before showing anything. Reported in the support thread
  (post #14).
- **The library is fetched earlier.** It used to be requested at the click.
  Now it's requested as soon as Authorize.net is the selected payment method,
  or the customer starts on a card field, so it's normally in place before the
  click. A store's other payment methods still never cause the download.
- **A failed download is retried.** If the library can't be fetched, the
  module asks once more by itself, and a later click starts with a fresh
  download. Before, a failed download stayed failed until the page was
  reloaded.
- **The button can't be left waiting.** If Authorize.Net never answers a
  request, the customer gets the usual message after 30 seconds and can try
  again.
- Checkout script only. No payment, settings or database changes. Works the
  same on the standard checkout and One Page Checkout.
- Upgrading: put the `v1.0.7` folder beside the old one and click Upgrade in
  Plugin Manager; Modules > Payment keeps its settings and credentials.

## v1.0.6 (2026-12-02)

- **readme.html is replaced by README.md.** The ReadMe button in Plugin
  Manager opens it inside the admin, for superusers only, in its own window
  (`index.php?cmd=authorizenet_accept_readme`); it is no longer a public file
  under `zc_plugins/`. The same README.md is at the root of the download.
- Plugin Manager and documentation only. No payment, checkout or settings
  changes.
- Upgrading: put the `v1.0.6` folder beside the old one and click Upgrade in
  Plugin Manager; Modules > Payment keeps its settings and credentials.
- The guide has a Donations section.
- The author is listed as myZenCartZone.com (dbltoe).

## v1.0.5 (2026-11-04)

- A card problem at checkout can no longer go unnoticed. The message (name,
  card number, expiration, security code, or the answer Accept.js gives) has
  always appeared in the box under the card fields, but on a long payment page
  or One Page Checkout that box can be well above the Continue or Confirm
  button, so it looked as if nothing happened. The box now scrolls into view
  and the field to correct gets the focus. There's no popup; the box keeps its
  `role="alert"`, so screen readers announce it. Reported in the support thread
  (post #10).
- The scroll is smooth unless the shopper's device asks for reduced motion.
- Checkout script only. No payment, settings or database changes.
- Upgrading: put the `v1.0.5` folder beside the old one and click Upgrade in
  Plugin Manager; Modules > Payment keeps its settings and credentials.

## v1.0.4 (2026-10-27)

- New Settings button in Plugin Manager. Once the plugin is installed, its
  info panel has a Settings button that opens Modules > Payment with
  Authorize.net (Accept.js) selected, where the module is installed and set
  up. It isn't shown before Install or after Uninstall, and it works on every
  supported release (1.5.8 through 3.0.0): the installer saves the panel again
  at Install, Upgrade and Uninstall, because 1.5.8, 2.0 and 2.1 otherwise keep
  the panel they saw first.
- The buttons are one row: ReadMe | Settings | Forum Thread | GitHub. "Read
  Me" is now "ReadMe" and "Forum Support Thread" is now "Forum Thread". The
  buttons are a little narrower (8px side padding, 4px gaps), so all four fit
  on one line from a 1366px-wide window up.
- Plugin Manager only. No payment, checkout or settings changes.
- Upgrading: put the `v1.0.4` folder beside the old one and click Upgrade in
  Plugin Manager; Modules > Payment keeps its settings and credentials.

## v1.0.3 (2026-10-06)

- Plugin ID is now 2459, the ID the Plugins Library assigned on 6 October
  2026 (the listing's earlier ID 2261 belonged to another plugin), so update
  notices in Plugin Manager now report this plugin.
- No payment, code or settings changes. Upgrading is optional and only
  matters for update notices.
- Upgrading: put the `v1.0.3` folder beside the old one and click Upgrade in
  Plugin Manager; Modules > Payment keeps its settings and credentials. On
  Zen Cart 2.2.0 and later the next Plugin Manager visit records the new ID.
  Zen Cart 1.5.8 through 2.1.x record the ID only when the plugin is first
  registered, so an Upgrade there doesn't change it, and upgrading isn't
  required: run this one line in Tools > Install SQL Patches (it adds your
  table prefix), or in phpMyAdmin with your prefix added:
  `UPDATE plugin_control SET zc_contrib_id = 2459 WHERE unique_key = 'AuthorizeNetAccept';`
  Don't remove the plugin folder to force the ID; on a live store that can
  take the payment module off the checkout.

## v1.0.2 (2026-09-16)

- The invoice number sent to the gateway now predicts the next order number
  the way core's AIM module does, the highest order id plus one, instead of
  reading the orders table's counter from SHOW TABLE STATUS. On MySQL 8.0 and
  later that value comes from the information_schema statistics cache, which
  refreshes once a day by default, so the same base number repeated across a
  day's orders (reported by chadlly2003 in the support thread). MariaDB reads
  it live, which is why our own test stores never showed it. The random suffix
  kept every invoice unique, so no transaction was affected; only the number
  was misleading.
- Nothing else changes: no settings change, no database change; card payments
  and the wallet hook are as in 1.0.1.

## v1.0.1 (2026-09-15)

- Wallet hook in the checkout script: `window.authorizenet_accept.setWalletToken()`
  for add-ons (Apple Pay, Google Pay, anything the descriptor whitelist
  allows). The script fills the hidden carriers, selects the module, keeps
  the token through a One Page Checkout re-render, and lets the order through
  without card validation or an Accept.js call. The 1.0.0 script only let its
  own nonce through, which stopped third-party wallet tokens on the standard
  checkout with the card-number message.
- The script config now carries the order total, currency, mode and the
  Accept descriptor for add-ons; a `authorizenet_accept:ready` event fires on
  each render.
- Nothing changes for card payments.

## v1.0.0 (2026-09-13)

First release.

- Card payments through Authorize.Net's JSON API (`createTransactionRequest`)
  with Accept.js tokenization. The card number and CVV are never posted to
  the store: the inputs carry no name, and a one-time nonce goes in their place.
- Authorize-only or authorize-and-capture; held-for-review handling with its
  own order status; gateway receipt emails; duplicate-transaction window;
  line items, tax and shipping detail; currency conversion to the gateway
  currency.
- Order page: a transaction history for the order, plus refund, capture and
  void that reuse Zen Cart's own order-page actions.
- Notifier seams for add-ons (docs/CUSTOMIZING.md).
- Works with the standard checkout and with One Page Checkout.
- Zen Cart 1.5.8 through 3.0.0, PHP 7.4 through 8.5, from one codebase;
  1.5.8 through 2.0.x add two bridge files in the core folders.
