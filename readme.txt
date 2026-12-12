=== AI Digital Works Daily Verse ===
Contributors: ehops32
Tags: bible, verse of the day, scripture, daily verse, christian
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A daily Bible verse plugin by AI Digital Works: 400 built-in public-domain verses (KJV or WEB). No external services, cache-friendly.

== Description ==

AI Digital Works Daily Verse shows an encouraging Bible verse that changes every day at midnight in your site's timezone.

Everything is built in. The plugin carries its own list of 400 well-known verses, so there is no API key, no third-party feed to break, no tracking and no outside requests.

**Features**

* 400 hand-picked verses, each in two public-domain translations: King James Version (KJV) and World English Bible (WEB).
* Changes daily at midnight in the timezone set under Settings > General.
* Works with full-page caching (host caches, CDNs and caching plugins). The server renders today's verse, and a small script (about 1 KB plus the verse list, no network calls) checks the date in the visitor's browser and swaps in the right verse if the cached page is from an earlier day.
* Gutenberg block ("Daily Verse"), classic widget, and the shortcode `[aidw_daily_verse]` for page builders and the classic editor.
* Settings page: translation, display style (light, dark or inherit from the theme), whether to show the reference, and an optional accent color.
* Accessible markup: `figure`, `blockquote` and `figcaption` with `cite`, good contrast, and support for Windows high-contrast mode.
* Translation-ready.

**Shortcode options**

`[aidw_daily_verse translation="web" style="dark" show_reference="no" title="Verse of the Day" heading_level="3"]`

* `translation`: `kjv` or `web` (default: the site setting)
* `style`: `light`, `dark` or `inherit` (default: the site setting)
* `show_reference`: `yes` or `no` (default: the site setting)
* `title`: optional heading shown above the verse
* `heading_level`: 2 to 6 (default 2)
* `class`: extra CSS class names

**Scripture text**

King James Version: public domain (outside the United Kingdom, where Crown letters patent apply). World English Bible: public domain. "World English Bible" is a trademark of eBible.org. Verse text was taken from the eBible.org editions; Psalm titles were left out of verse 1 where they appeared.

This plugin is made by AI Digital Works. It is not affiliated with, sponsored by or endorsed by eBible.org or any Bible publisher or translation rights holder.

== Installation ==

1. Upload the plugin through Plugins > Add New > Upload Plugin, or install it from the plugin directory.
2. Activate it.
3. Optionally choose a translation and style under Settings > Daily Verse.
4. Add the "Daily Verse" block, the "AI Digital Works Daily Verse" widget, or the `[aidw_daily_verse]` shortcode where you want the verse to appear.

== Frequently Asked Questions ==

= Does it need an API key or an internet connection? =

No. All verses ship with the plugin. It makes no outside requests.

= When does the verse change? =

At midnight in your site's timezone (Settings > General > Timezone). Every visitor sees the same verse on the same day.

= My site uses page caching. Will the verse get stuck? =

No. The cached page may hold yesterday's verse, but the small front-end script picks today's verse from the built-in list as the page loads. Visitors without JavaScript see the verse from when the page was cached, and it updates when the cache refreshes.

= Can I change the colors? =

Choose Light, Dark or Inherit on the settings page and set an accent color. Themes can also override the CSS custom properties `--aidwdv-accent`, `--aidwdv-bg`, `--aidwdv-fg` and `--aidwdv-muted` on `.aidwdv`.

= Can I add my own verses? =

Not in version 1.0. Developers can change the day used for the pick with the `aidwdv_day_number` filter.

= What happens when I delete the plugin? =

Its settings and widget options are removed.

== Screenshots ==

1. The verse on a page in the Light style.
2. The Dark style.
3. The settings page (Settings > Daily Verse).
4. The Daily Verse block in the editor.

== Changelog ==

= 1.0.0 =
* First release: 400 verses in KJV and WEB, block, widget, shortcode, settings page and cache-safe daily rotation.

== Upgrade Notice ==

= 1.0.0 =
First release.
