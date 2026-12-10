<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

// paypal post
//add_action('admin_post_add_wpeevent_button_ipn', 'wpplugin_wpeevent_button_ipn');
//add_action('admin_post_nopriv_add_wpeevent_button_ipn', 'wpplugin_wpeevent_button_ipn');

add_action( 'init', 'wpplugin_wpeevent_button_ipn' );

function wpplugin_wpeevent_button_ipn() {

	if ( isset($_GET['action']) && $_GET['action'] == 'add_wpeevent_button_ipn' ) {

	$options = get_option('wpeevent_settingsoptions');
	if (!is_array($options)) { $options = array(); }

	// read the message from the raw post body. These fields are exactly what gets sent back to
	// PayPal to verify, so everything below reads $ipn and never $_POST: PHP fills $_POST with its
	// own parser, which keeps pairs this loop skips (such as custom=12=x), so a $_POST value can be
	// one PayPal never verified.
	$raw_post_data = file_get_contents('php://input');
	$raw_post_array = explode('&', $raw_post_data);
	$ipn = array();
	foreach ($raw_post_array as $keyval) {
		$keyval = explode ('=', $keyval);
		if (count($keyval) == 2)
			$ipn[$keyval[0]] = urldecode($keyval[1]);
	}

	if (empty($ipn)) {
		exit;
	}

	$req = 'cmd=_notify-validate';
	foreach ($ipn as $key => $field) {
		$req .= "&$key=" . urlencode($field);
	}

	if (isset($options['mode']) && $options['mode'] == "1") {
		$paypal_url = "https://www.sandbox.paypal.com/cgi-bin/webscr";
	} else {
		$paypal_url = "https://www.paypal.com/cgi-bin/webscr";
	}

    $args = array(
        'timeout'   => 30,
        'headers'   => array(
            'connection'    => 'close'
        ),
        'body'      => $req
    );
    $res = wp_safe_remote_post($paypal_url, $args);

    if (is_wp_error($res) || empty($res['body'])) {
        exit;
    }

    $res = $res['body'];

	if (strcmp ($res, "VERIFIED") == 0) {

		// assign posted variables to local variables
		$txn_id = 					sanitize_text_field(wpeevent_ipn_field($ipn, 'txn_id'));
		$custom = 					sanitize_text_field(wpeevent_ipn_field($ipn, 'custom'));

		// expode custom value array
		$custom_array = explode("|", $custom);

		// get first value
		$custom = intval($custom_array[0]);

		// make sure txt id isset, if payment is recurring paypal will post successful ipn separately and that should not be logged
		if (!empty($txn_id)) {

			// assign posted variables to local variables
			$payment_status = 		sanitize_text_field(wpeevent_ipn_field($ipn, 'payment_status'));
			$payment_amount = 		sanitize_text_field(wpeevent_ipn_field($ipn, 'mc_gross'));
			$payment_currency = 	sanitize_text_field(wpeevent_ipn_field($ipn, 'mc_currency'));
			$payer_email = 			sanitize_email(wpeevent_ipn_field($ipn, 'payer_email'));
			$fee = 					sanitize_text_field(wpeevent_ipn_field($ipn, 'mc_fee'));

			// VERIFIED only means the message came from PayPal, which is true of any PayPal payment.
			// Issue tickets only for a completed payment to this event's PayPal account, in its
			// currency, that covers the event's prices for the quantities bought.
			$post_id_data = ($custom > 0) ? get_post($custom) : null;
			if (!$post_id_data || $post_id_data->post_type != 'wpplugin_evt_button') {
				wpeevent_ipn_reject("txn $txn_id: event $custom not found");
			}

			if ($payment_status != 'Completed') {
				wpeevent_ipn_reject("txn $txn_id: payment status is $payment_status, not Completed");
			}

			if (!wpeevent_ipn_paid_to_merchant($ipn, $custom, $options)) {
				wpeevent_ipn_reject("txn $txn_id: payment was sent to a different PayPal account");
			}

			$event_currency = wpeevent_ipn_currency($custom, $options);
			if (strtoupper($payment_currency) != $event_currency) {
				wpeevent_ipn_reject("txn $txn_id: paid in $payment_currency, event is priced in $event_currency");
			}

			$lines = wpeevent_ipn_cart_lines($ipn, $custom_array);
			if ($lines === false) {
				wpeevent_ipn_reject("txn $txn_id: quantities or amount paid ($payment_amount) do not match the event's prices");
			}

			// lookup post author to save ipn as based on author of button
			$post_id_author = 		$post_id_data->post_author;

			// save responce to db
			$item_name_1 = 			$lines[1]['name'];

			$ipn_post = array(
				'post_title'    => $item_name_1,
				'post_status'   => 'publish',
				'post_author'   => $post_id_author,
				'post_type'     => 'wpplugin_event'
			);

			// left here as a debugging tool
			//$payment_status = file_get_contents("php://input");

			// before inserting into db and sending emails, make sure we havnt already processed this txn id before
			$meta_key = 'wpeevent_button_txn_id';

			// Query posts with the specific meta value
			$args = array(
				'post_type' => 'wpplugin_event', // Replace with your post type
				'meta_query' => array(
					array(
						'key' => $meta_key,
						'value' => $txn_id,
						'compare' => '='
					)
				)
			);

			$query = new WP_Query($args);

			if ($query->have_posts()) {
				while ($query->have_posts()) {
					$query->the_post();
					$post_id = get_the_ID();

					// txn id found, exit since it's already in db
					exit;
				}
				wp_reset_postdata();
			}

			// event name
			$event_name_data = get_post($custom);
			$event_name = $event_name_data->post_title;

			$post_id = wp_insert_post($ipn_post);
			update_post_meta($post_id, 'wpeevent_button_payment_status', $payment_status);
			update_post_meta($post_id, 'wpeevent_button_payment_amount', $payment_amount);
			update_post_meta($post_id, 'wpeevent_button_payment_currency', $payment_currency);
			update_post_meta($post_id, 'wpeevent_button_txn_id', $txn_id);
			update_post_meta($post_id, 'wpeevent_button_payer_email', $payer_email);
			update_post_meta($post_id, 'wpeevent_button_event_name', $event_name);
			update_post_meta($post_id, 'wpeevent_button_custom', $custom);

			// generate qr code with secure hash
			// Use a unique, non-predictable token stored with the order
			$secure_token = get_post_meta($post_id, 'wpeevent_button_qr_token', true);
			if (empty($secure_token)) {
				// Generate a cryptographically secure random token
				$secure_token = bin2hex(random_bytes(32)); // 64 character hex string
				update_post_meta($post_id, 'wpeevent_button_qr_token', $secure_token);
			}
			$hash = hash_hmac('sha256', $post_id . '|' . $custom, $secure_token);
			$qr_url = get_admin_url() . "admin-post.php?action=add_wpeevent_button_qr&order=$custom|$post_id|$hash";
			$qr_url = urlencode($qr_url);
			$qr_code = "<img src='https://quickchart.io/chart?cht=qr&chs=150x150&chl=$qr_url&choe=UTF-8' />";

			// items - names and quantities come from the event's own price options, checked above
			foreach ($lines as $n => $line) {
				update_post_meta($post_id, "wpeevent_button_item_name_$n", $line['name']);
				update_post_meta($post_id, "wpeevent_button_item_qty_$n", $line['qty']);
				update_post_meta($post_id, "wpeevent_button_item_price_$n", $line['price']);
				if ($line['number'] !== '') {
					update_post_meta($post_id, "wpeevent_button_item_number_$n", $line['number']);
				}
			}

            // pre count for border seperator
            for( $i = 0; $i<20; $i++ ) {
                if (get_post_meta($post_id,"wpeevent_button_item_name_$i",true)) {
                    $count  = $i;
                }
            }

            $out = "<table width='400px'>";
            for( $i = 0; $i<20; $i++ ) {
                if (get_post_meta($post_id,"wpeevent_button_item_name_$i",true)) {
                    $out .= "<td colspan='3' style='border-top:1px dashed #888;'></td></tr><tr><td width='30px'>";
                    $out .= "#" . esc_html($i) . " </td><td width='120px'>";
                    $out .= esc_html(get_post_meta($custom,'wpeevent_button_h_name',true)); $out .= "</td><td>"; $out .= esc_html(get_post_meta($post_id,"wpeevent_button_item_name_$i",true)); $out .= "</td></tr><tr><td></td><td>";
                    $out .= esc_html(get_post_meta($custom,'wpeevent_button_h_title',true)); $out .= "</td><td>"; $out .= esc_html(get_post_meta($post_id,"wpeevent_button_item_qty_$i",true)); $out .="</td></tr><tr><td></td><td>";
                    $out .= esc_html(get_post_meta($custom,'wpeevent_button_h_price',true)); $out .= "</td><td>"; $amount = esc_html(get_post_meta($post_id,"wpeevent_button_item_price_$i",true)); $out .= number_format((float)$amount, 2, '.', '');
                    if ($count == $i) {
                        $out .= "</td></tr><tr><td colspan='3' style='border-top:1px dashed #888;'>";
                    } else {
                        $out .= "</td></tr><tr><td>";
                    }
                    $out .= "</td></tr><tr>";
                }
            }
            $out .= "</tr></table>";

            $item_name = $out;

			// send emails
			$send_admin_email = "1";
			$send_customer_email = "1";
			include_once ('private_emails.php');
		}

	}

}
}

// a field of the verified message, or '' when PayPal did not send it
function wpeevent_ipn_field($ipn, $key) {
	return isset($ipn[$key]) ? $ipn[$key] : '';
}

// stop without issuing a ticket. PayPal still gets a normal response, so it does not keep resending
// a message that can never be accepted. With WP_DEBUG on, the reason goes to the PHP error log.
function wpeevent_ipn_reject($reason) {
	if (defined('WP_DEBUG') && WP_DEBUG) {
		error_log('Easy PayPal Events & Tickets - IPN ignored, ' . $reason);
	}
	exit;
}

// true when the payment went to the PayPal account this event's button sends buyers to, chosen the
// same way as in public_shortcode.php. PayPal always puts the account's primary email in
// receiver_email, so business (the address the buyer paid) and receiver_id (the merchant ID) count too.
function wpeevent_ipn_paid_to_merchant($ipn, $button_id, $options) {

	$account = get_post_meta($button_id, 'wpeevent_button_account', true);

	if (empty($account)) {
		if (isset($options['mode']) && $options['mode'] == "1") {
			$account = isset($options['sandboxaccount']) ? $options['sandboxaccount'] : '';
		} else {
			$account = isset($options['liveaccount']) ? $options['liveaccount'] : '';
		}
	}

	$account = strtolower(trim($account));

	if ($account === '') {
		return false;
	}

	foreach (array('receiver_email', 'business', 'receiver_id') as $key) {
		if (strtolower(trim(wpeevent_ipn_field($ipn, $key))) === $account) {
			return true;
		}
	}

	return false;
}

// the currency this event's button charges in, chosen the same way as in public_shortcode.php
function wpeevent_ipn_currency($button_id, $options) {

	$codes = array(
		1 => 'AUD', 2 => 'BRL', 3 => 'CAD', 4 => 'CZK', 5 => 'DKK', 6 => 'EUR', 7 => 'HKD',
		8 => 'HUF', 9 => 'ILS', 10 => 'JPY', 11 => 'MYR', 12 => 'MXN', 13 => 'NOK', 14 => 'NZD',
		15 => 'PHP', 16 => 'PLN', 17 => 'GBP', 18 => 'RUB', 19 => 'SGD', 20 => 'SEK', 21 => 'CHF',
		22 => 'TWD', 23 => 'THB', 24 => 'TRY', 25 => 'USD'
	);

	$currency = get_post_meta($button_id, 'wpeevent_button_currency', true);

	if (empty($currency)) {
		$currency = isset($options['currency']) ? $options['currency'] : '';
	}

	$currency = intval($currency);

	// with no currency set the button sends none, and PayPal charges in USD
	return isset($codes[$currency]) ? $codes[$currency] : 'USD';
}

// match the PayPal cart to the event's own price options. custom is "event id|option|quantity|..."
// (built in public_redirect.php), where options 1-5 are price rows a-e, in the same order as the
// cart items. Each cart quantity must match, and the total paid must cover the event's prices for
// those quantities. Returns the order lines to save, or false.
function wpeevent_ipn_cart_lines($ipn, $custom_array) {

	$button_id = intval($custom_array[0]);
	$pairs = array_slice($custom_array, 1);

	// custom ends with a |
	if (end($pairs) === '') {
		array_pop($pairs);
	}

	if (empty($pairs) || count($pairs) % 2 != 0) {
		return false;
	}

	$rows = array(1 => 'a', 2 => 'b', 3 => 'c', 4 => 'd', 5 => 'e');
	$lines = array();
	$expected = 0; // in cents

	for ($i = 0; $i < count($pairs); $i += 2) {

		// item number in the PayPal cart
		$n = count($lines) + 1;

		if (!preg_match('/^[1-5]\z/', $pairs[$i]) || !preg_match('/^[0-9]+\z/', $pairs[$i + 1])) {
			return false;
		}

		$row = $rows[intval($pairs[$i])];
		$qty = intval($pairs[$i + 1]);
		$price = get_post_meta($button_id, "wpeevent_button_price_$row", true);
		$paid_qty = wpeevent_ipn_field($ipn, "quantity$n");

		if ($qty < 1 || !wpeevent_ipn_is_amount($price) || wpeevent_ipn_cents($price) <= 0) {
			return false;
		}

		if (!preg_match('/^[0-9]+\z/', $paid_qty) || intval($paid_qty) != $qty) {
			return false;
		}

		$expected += wpeevent_ipn_cents($price) * $qty;

		$name = sanitize_text_field(get_post_meta($button_id, "wpeevent_button_name_$row", true));
		if ($name === '') {
			$name = sanitize_text_field(wpeevent_ipn_field($ipn, "item_name$n"));
		}

		$lines[$n] = array(
			'name'   => $name,
			'qty'    => $qty,
			'price'  => sanitize_text_field(wpeevent_ipn_field($ipn, "mc_gross_$n")),
			'number' => sanitize_text_field(get_post_meta($button_id, "wpeevent_button_id_$row", true)),
		);
	}

	$paid = wpeevent_ipn_field($ipn, 'mc_gross');

	if (!wpeevent_ipn_is_amount($paid) || wpeevent_ipn_cents($paid) < $expected) {
		return false;
	}

	return $lines;
}

// a plain decimal amount such as 10 or 10.00
function wpeevent_ipn_is_amount($amount) {
	return is_scalar($amount) && preg_match('/^[0-9]+(\.[0-9]+)?\z/', (string) $amount);
}

function wpeevent_ipn_cents($amount) {
	return (int) round(((float) $amount) * 100);
}
