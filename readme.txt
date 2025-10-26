=== EasyBar: Awesome Notification Bar ===
Contributors: aleksei-sukhoverkhov
Tags: notification bar, promotion, countdown, sticky bar, announcement, marquee
Requires at least: 5.0
Tested up to: 6.8
Stable tag: 1.0.0
Requires PHP: 7.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A lightweight, pure JavaScript WordPress plugin to create and display highly customizable notification and promotion bars with countdown timers and scrolling text effects.

== Description ==

**EasyBar: Awesome Notification Bar** is a lightweight and functional plugin designed to display customizable notification, announcement, or promotion bars on your website.

It utilizes **pure JavaScript** to minimize impact on performance and includes advanced features like a **countdown timer** and several **scrolling text (marquee) modes**.

Ideal for:
* Announcing sales and limited-time promotions with a deadline.
* Displaying critical site-wide alerts (e.g., shipping delays).
* Showing urgent calls-to-action to maximize conversions.

---

### ✳️ Main Features:
* **Countdown Timer:** Simple, precise timer utilizing UTC time standards.
* **Expiration Handling:** Automatically replaces the timer with a custom "Expired Text" or hides the bar completely when the deadline is reached.
* **Scrolling Text (Marquee):** Choose from Static, Scroll Left, Scroll Right, and Scroll Alternate animations with adjustable speed.
* **Full Styling:** Easy-to-use settings for background color, text color, font size, bold/italic styles, and top/bottom margins.
* **Lightweight:** Zero jQuery dependency for a faster front-end experience.
* **Translation-Ready:** Uses the standard WordPress text domain `easybar`.

---

### 💡 Author Contact

Developed by **Aleksei Sukhvoverkhov**
Website: [EasyLaunch.eu](https://easylaunch.eu)
Email: easylaunchstudio@gmail.com

---

== Installation ==

1.  Upload the plugin files to `/wp-content/plugins/easybar/`, or install directly via the WordPress Plugin Directory.
2.  Activate through the **Plugins** menu in WordPress.
3.  Go to **Settings -> EasyBar** to configure the bar's content and appearance.
4.  Optionally enable the countdown timer and set the end date/time.

== Changelog ==

= 1.0.0 - 2025-10-26 =
* Initial stable release.
* Added countdown timer functionality.
* Implemented four scroll animation modes (Static, Left, Right, Alternate) with adjustable speed.
* Included all basic styling and margin controls.

== Frequently Asked Questions ==

= How does the expiration logic work? =

When the countdown timer expires:
1. **If the "Text After Expiration" field is empty**, the notification bar will be hidden from the website.
2. **If the field is filled**, the main bar content will be replaced by your custom expired message.

= Can I include links in the bar text? =

Yes. Both the main "Notification Bar Text" and the "Text After Expiration" fields support basic HTML (like `<a>` tags) for links, which is securely rendered using WordPress's sanitization functions.

= How do I control the speed of the scrolling text? =

If you select a scrolling animation (e.g., Scroll Left), the **Speed** field (ranging from 1 to 120 seconds) controls the duration of one animation cycle. A higher number means a slower, more relaxed scroll.

== Screenshots ==

1.  [Screenshot filename, e.g., `easybar-settings-general.png`] General Bar Settings.
2.  [Screenshot filename, e.g., `easybar-settings-countdown.png`] Countdown Timer Settings.
3.  [Screenshot filename, e.g., `easybar-frontend-countdown.png`] Example of the notification bar with an active countdown timer.

== License ==

This plugin is free software; you can redistribute it and/or modify it
under the terms of the **GNU General Public License** as published by the
Free Software Foundation; either version 2 of the License, or (at your option) any later version.

Full license text: [https://www.gnu.org/licenses/gpl-2.0.html](https://www.gnu.org/licenses/gpl-2.0.html)

== Disclaimer ==

This plugin is distributed **free of charge**, without any warranty,
expressed or implied.

There are **no premium or paid versions** of this plugin, nor are any planned.
Custom development or integration requests may be handled individually by the author.