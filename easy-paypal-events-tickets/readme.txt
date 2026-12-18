=== Easy PayPal Events & Tickets ===
Contributors: scottpaterson,wp-plugin
Donate link: https://wpplugin.org/donate/
Tags: PayPal, Events, Tickets, PayPal Buttons, ecommerce
Author URI: https://wpplugin.org
Requires at least: 3.5
Tested up to: 7.2
Requires PHP: 5.6
Stable tag: 1.4.5
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Sell tickets for your event with PayPal. No Coding Required. Official PayPal Partner.

== Description ==
= Overview =

This plugin will allow you to sell etickets for your event on your website.

Watch this short video of how the plugin works:

[youtube https://www.youtube.com/watch?v=y6OVaBi0nuU]

Simply install the plugin, enter your PayPal business information on the settings page, make a new event, then place the shortcode on your site.

When a customer purchases a ticket, an eticket will be emailed to them containing a QR code. Use any phone QR reader app to scan the eticket and check the customer into the event.

If you have any problems, questions, or issues please create a support request and we will get back to you quickly.

This PayPal plugin works with any WordPress theme.

WP Plugin is an offical PayPal Partner based in Boulder, Colorado. You can visit WP Plugins website at [wpplugin.org](https://wpplugin.org). Various trademarks held by their respective owners.



= Easy PayPal Events Features =

*	View tickets sold in your WordPress admin
*	Customers receive an email eTicket that contains a QR code
*   Page / Post Button shortcode Inserter
*	Built in support 25 currencies
*	Built in support 20 languages
*	Each button can have its own language and currency
*	Each button can have its own button image
*	PayPal testing with Sandbox mode
*	Choose  from 7 different PayPal Buy Now buttons
*	Choose how the PayPal window opens
*	Add Up To 3 Items Per Event


> #### Easy PayPal Events Pro
> We offer a Pro version of this plugin for business owners who need more features.<br />
>
> * Add Up To 15 Items Per Event
> * Sale Reduces Tickets Available
> * PayPal Account For Each Event
> * Return URL For Each Event
> * Limit Quantity Available
> * Clone Events
> * Charge Tax
> * Use A Custom Button Image
> * Further Plugin Development
>
>
> [You can learn more about the Pro version here](https://wpplugin.org/downloads/easy-paypal-events-pro/)



WP Plugin is an offical PayPal Partner. Various trademarks held by their respective owners.


== Installation ==

= Automatic Installation =
> 1. Sign in to your WordPress site as an administrator.
> 2. In the main menu go to Plugins -> Add New.
> 3. Search for Easy PayPal Events and click install.
> 4. Configure values on the settings page.
> 5. Make a new event on the events page. Place the shortcode it creates anywhere on your site to show the button.

== Frequently Asked Questions ==

= How do I use this plugin =
Configure values on the settings page. Make a new event on the events page. Place the shortcode it creates anywhere on your site to show the button.

= Can I put more then one shortcode on the same post / page? =
Yes, there is no limit to the amount you can put on one post / page, or your entire site.


== Screenshots ==
1. Events Button
2. Settings Page
3. Settings Page
4. Events Page
5. Button Inserter

== Changelog ==

= 1.4.5 =
* 12/17/26
* Fix - Fatal error on some event pages.

= 1.4.4 =
* 12/17/26
* Security - Orders page security issue fixed.
* Fix - PHP warnings on the orders page.
* Update - Cleaner Orders table and View Order page.

= 1.4.3 =
* 12/9/26
* Security - PayPal IPN payment validation issue fixed.
* Fix - Learn More button text alignment on the settings page.
* Fix - Activating the free version now deactivates Pro instead of causing a fatal error.
* Fix - Wider quantity field on the add and edit event pages.

= 1.4.2 =
* 5/23/26
* Fix - Resolved PayPal BAD_INPUT_ERROR when the first ticket type was ordered with quantity 0 while other ticket types had quantities. Cart items are now renumbered sequentially so PayPal accepts the order.

= 1.4.1 =
* 5/7/26
* Fix - Fixed undefined variable notice for post_date
* Security - Enhanced QR code hash security with cryptographically secure random tokens to prevent unauthorized access to customer information

= 1.4 =
* 5/7/26
* Security - Fixed critical authentication bypass vulnerability in QR code scanning functionality
* Security - Replaced weak MD5 hash with cryptographically secure HMAC-SHA256 using random tokens
* Security - QR codes now use non-predictable tokens to prevent brute-force attacks and order enumeration
* Security - Test mode now displays mock data without accessing real order information

= 1.3 =
* 5/1/25
* Fix - Small Security Issue

= 1.2.2 =
* 9/21/24
* Fix - Security Issue

= 1.2.1 =
* 5/29/24
* Fix - Fixed PayPal Instant Payment Notifications bug that could cause duplicate emails.

= 1.2 =
* 5/29/24
* Fix - Fixed QR Code link for test emails.
* Fix - Fixed PayPal Instant Payment Notifications to work more reliably with the WordPress login system.

= 1.1.10 =
* 5/22/24
* Fix - Changed API for QR Code for PayPal IPN notifications - Google QR Code API was deprecated.

= 1.1.9 =
* 5/22/24
* Fix - Changed API for QR Code - Google QR Code API was deprecated.

= 1.1.8 =
* 6/7/23
* Fix - Compatibility with PHP 8

= 1.1.7 =
* 10/25/21
* Fix - Security Issues

= 1.1.6 =
* 10/25/21
* Fix - Security Issues

= 1.1.5 =
* 10/21/21
* Fix - Changed Google API QR Code Example Link

= 1.1.4 =
* 10/21/21
* Fix - Security Issues

= 1.1.3 =
* 10/16/21
* Fix - Security Issues

= 1.1.2 =
* 10/1/21
* Fix - Security Issues

= 1.1.1 =
* 6/15/18
* Fix - Added class name for event title on frontend shortcode.
	
= 1.1 =
* 11/10/2017
* Fix - Problem with table on mobile device

= 1.0.4 =
* 11/8/2017
* Fix - Problem with PayPal redirect URL

= 1.0.3 =
* 7/17/2017
* Fix - Problem with form border showing with certain themes.

= 1.0.2 =
* 8/21/16
* Update - Update - Updated tested up to tag.
* Update - Update - UUpdated plugin name, dropped the word easy at the beginning.

= 1.0.1 =
* 3/8/16
* Update - Updated tested up to tag.
* Update - Updated pro url links.

= 1.0 =
* 2/16/16
* Initial release

== Upgrade Notice ==

= 1.0.4 =
* 11/8/2017
* Fix - Problem with PayPal redirect URL

= 1.0.3 =
* 7/17/2017
* Fix - Problem with form border showing with certain themes.

= 1.0.2 =
* 8/21/16
* Update - Update - Updated tested up to tag.
* Update - Update - UUpdated plugin name, dropped the word easy at the beginning.

= 1.0.1 =
* 3/8/16
* Update - Updated tested up to tag.
* Update - Updated pro url links.

= 1.0 =
* 2/16/16
Initial release