<?php

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly


// styles for the orders table and the view order page
function wpeevent_orders_styles() {
	?>
	<style>
	.wpeevent-badge { display: inline-block; padding: 1px 8px; border-radius: 10px; font-size: 12px; line-height: 20px; font-weight: 500; white-space: nowrap; background: #e2e3e5; color: #3c434a; }
	.wpeevent-badge.is-success { background: #cfeed5; color: #005c12; }
	.wpeevent-badge.is-warning { background: #f8e7b0; color: #6b4a00; }
	.wpeevent-badge.is-error { background: #f7d2d4; color: #8a2424; }
	.wpeevent-muted { color: #646970; }

	/* orders table */
	.wpeevent-orders .wp-list-table .column-order { width: 9%; }
	.wpeevent-orders .wp-list-table .column-items { width: 20%; }
	.wpeevent-orders .wp-list-table .column-amount { width: 10%; }
	.wpeevent-orders .wp-list-table .column-event { width: 15%; }
	.wpeevent-orders .wp-list-table .column-status { width: 10%; }
	.wpeevent-orders .wp-list-table .column-scanned { width: 8%; }
	.wpeevent-orders .wp-list-table .column-email { width: 16%; }
	.wpeevent-orders .wp-list-table .column-date { width: 12%; }
	.wpeevent-orders .wp-list-table .column-email a { word-break: break-all; }

	/* view order page */
	.wpeevent-order .wpeevent-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; max-width: 1100px; margin: 20px 0; }
	.wpeevent-order .wpeevent-card { max-width: 1100px; margin: 0 0 20px; background: #fff; border: 1px solid #c3c4c7; box-shadow: 0 1px 1px rgba(0,0,0,.04); }
	.wpeevent-order .wpeevent-cards .wpeevent-card { margin: 0; }
	.wpeevent-order .wpeevent-card h2 { margin: 0; padding: 12px 16px; font-size: 14px; line-height: 1.4; border-bottom: 1px solid #f0f0f1; }
	.wpeevent-order .wpeevent-card-body { margin: 0; padding: 16px; }
	.wpeevent-order .wpeevent-details { width: 100%; border-collapse: collapse; }
	.wpeevent-order .wpeevent-details th,
	.wpeevent-order .wpeevent-details td { padding: 10px 16px; font-size: 13px; line-height: 1.5; text-align: start; vertical-align: top; border-top: 1px solid #f0f0f1; }
	.wpeevent-order .wpeevent-details tr:first-child th,
	.wpeevent-order .wpeevent-details tr:first-child td { border-top: 0; }
	.wpeevent-order .wpeevent-details th { width: 40%; font-weight: 400; color: #646970; }
	.wpeevent-order .wpeevent-details td { word-break: break-word; }
	.wpeevent-order .wpeevent-tickets { border: 0; box-shadow: none; }
	.wpeevent-order .wpeevent-tickets .wpeevent-col-num { width: 40px; }
	.wpeevent-order .wpeevent-tickets .wpeevent-col-price { text-align: end; }
	.wpeevent-order .wpeevent-card-body label { display: block; margin-bottom: 8px; font-weight: 600; }
	.wpeevent-order .wpeevent-resend-row { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
	.wpeevent-order .wpeevent-card-body .description { margin: 8px 0 0; }
	</style>
	<?php
}


// small colored label
function wpeevent_order_badge($label, $type = '') {
	$class = 'wpeevent-badge';
	if ($type) {
		$class .= ' is-' . $type;
	}
	return '<span class="' . esc_attr($class) . '">' . esc_html($label) . '</span>';
}


// payment status as a colored label
function wpeevent_order_status_badge($status) {
	if ($status == '') {
		return '&mdash;';
	}

	$key = strtolower($status);
	$type = '';

	if (in_array($key, array('completed', 'processed', 'canceled_reversal'))) {
		$type = 'success';
	} elseif (in_array($key, array('pending', 'created'))) {
		$type = 'warning';
	} elseif (in_array($key, array('refunded', 'reversed', 'denied', 'failed', 'expired', 'voided'))) {
		$type = 'error';
	}

	return wpeevent_order_badge(str_replace('_', ' ', $status), $type);
}


function wpeevent_plugin_orders() {


	if (!isset($_GET['action']) || $_GET['action'] == "delete" || (isset($_GET['action2']) && $_GET['action2'] == "delete") || ($_GET['action'] == "-1" && isset($_GET['s'])) ) {

		class wpeevent_button_orders_table extends WP_List_Table {


			function get_data() {

				// search
				if (isset($_GET['s'])) {
					$s = sanitize_text_field(wp_unslash($_GET['s']));
				} else {
					$s = "";
				}

				$args = array(
					'orderby' 			=> 'ID',
					'order' 			=> 'DESC',
					'posts_per_page'	=> -1,
					'post_type' 		=> 'wpplugin_event',
					'meta_query' 		=> array(
						'relation'=>'or',
						array(
							'key' 		=> 'wpeevent_button_payment_status',
							'value' 	=> $s,
							'compare' 	=> 'LIKE',
					   ),
					   	array(
							'key' 		=> 'wpeevent_button_txn_id',
							'value' 	=> $s,
							'compare' 	=> 'LIKE',
					   ),
					   	array(
							'key' 		=> 'wpeevent_button_payer_email',
							'value' 	=> $s,
							'compare' 	=> 'LIKE',
					   ),
					   	array(
							'key' 		=> 'wpeevent_button_event_name',
							'value' 	=> $s,
							'compare' 	=> 'LIKE',
					   ),
					   	array(
							'key' 		=> 'wpeevent_button_item_name_1',
							'value' 	=> $s,
							'compare' 	=> 'LIKE',
					   ),
					   	array(
							'key' 		=> 'wpeevent_button_item_name_2',
							'value' 	=> $s,
							'compare' 	=> 'LIKE',
					   ),
					   	array(
							'key' 		=> 'wpeevent_button_item_name_3',
							'value' 	=> $s,
							'compare' 	=> 'LIKE',
					   ),
					   	array(
							'key' 		=> 'wpeevent_button_item_number_1',
							'value' 	=> $s,
							'compare' 	=> 'LIKE',
					   ),
					   	array(
							'key' 		=> 'wpeevent_button_item_number_2',
							'value' 	=> $s,
							'compare' 	=> 'LIKE',
					   ),
					   	array(
							'key' 		=> 'wpeevent_button_item_number_3',
							'value' 	=> $s,
							'compare' 	=> 'LIKE',
					   )
					)
				);

				$posts = get_posts($args);

				$data = array();
				foreach ($posts as $post) {

					$id = $post->ID;

					// tickets sold
					$items = array();
					for ($i = 0; $i < 20; $i++) {
						$item_name = get_post_meta($id, "wpeevent_button_item_name_$i", true);
						if ($item_name) {
							$items[] = array(
								'name' => $item_name,
								'qty'  => get_post_meta($id, "wpeevent_button_item_qty_$i", true),
							);
						}
					}

					$data[] = array(
						'ID'       => $id,
						'order'    => $id,
						'items'    => $items,
						'amount'   => get_post_meta($id, 'wpeevent_button_payment_amount', true),
						'currency' => get_post_meta($id, 'wpeevent_button_payment_currency', true),
						'event'    => get_post_meta($id, 'wpeevent_button_event_name', true),
						'status'   => get_post_meta($id, 'wpeevent_button_payment_status', true),
						'scanned'  => get_post_meta($id, 'wpeevent_button_scanned', true),
						'email'    => get_post_meta($id, 'wpeevent_button_payer_email', true),
						'date'     => $post->post_date,
					);
				}

				return $data;
			}



			function __construct() {
				global $status, $page;

				parent::__construct( array(
					'singular'  => 'order',
					'plural'    => 'orders',
					'ajax'      => false
				) );
			}


			function column_default($item, $column_name) {
				switch($column_name){
					case 'event':
						return ($item['event'] != '') ? esc_html($item['event']) : '&mdash;';
					default:
						return '';
				}
			}

			function column_order($item){

				// view
				$view_bare = '?page=wpeevent_menu&action=view&order='.$item['ID'];
				$view_url = wp_nonce_url($view_bare, 'view_'.$item['ID']);

				// delete
				$delete_bare = '?page=wpeevent_menu&action=delete&inline=true&order='.$item['ID'];
				$delete_url = wp_nonce_url($delete_bare, 'bulk-'.$this->_args['plural']);

				$actions = array(
					'view'   => '<a href="' . esc_url($view_url) . '" aria-label="' . esc_attr('View order #' . $item['ID']) . '">View</a>',
					'delete' => '<a href="' . esc_url($delete_url) . '" aria-label="' . esc_attr('Delete order #' . $item['ID']) . '">Delete</a>'
				);

				return sprintf('<strong><a class="row-title" href="%1$s">#%2$s</a></strong>%3$s',
					esc_url($view_url),
					esc_html($item['order']),
					$this->row_actions($actions)
				);
			}

			function column_items($item) {
				if (empty($item['items'])) {
					return '&mdash;';
				}

				$lines = array();
				foreach (array_slice($item['items'], 0, 3) as $ticket) {
					$lines[] = esc_html($ticket['name']) . ' <span class="wpeevent-muted">&times; ' . esc_html($ticket['qty']) . '</span>';
				}

				$more = count($item['items']) - 3;
				if ($more > 0) {
					$lines[] = '<span class="wpeevent-muted">+ ' . esc_html($more) . ' more</span>';
				}

				return implode('<br />', $lines);
			}

			function column_amount($item) {
				if ($item['amount'] == '') {
					return '&mdash;';
				}
				return esc_html(trim($item['amount'] . ' ' . $item['currency']));
			}

			function column_status($item) {
				return wpeevent_order_status_badge($item['status']);
			}

			function column_scanned($item) {
				return ($item['scanned'] == "1") ? wpeevent_order_badge('Yes', 'success') : wpeevent_order_badge('No');
			}

			function column_email($item) {
				if ($item['email'] == '') {
					return '&mdash;';
				}
				return '<a href="' . esc_url('mailto:' . $item['email']) . '">' . esc_html($item['email']) . '</a>';
			}

			function column_date($item) {
				return esc_html(mysql2date(get_option('date_format'), $item['date'])) . '<br /><span class="wpeevent-muted">' . esc_html(mysql2date(get_option('time_format'), $item['date'])) . '</span>';
			}


			function column_cb($item) {
				return sprintf(
					'<input id="cb-select-%2$s" type="checkbox" name="%1$s[]" value="%2$s" /><label for="cb-select-%2$s"><span class="screen-reader-text">Select order #%2$s</span></label>',
					esc_attr($this->_args['singular']),
					esc_attr($item['ID'])
				);
			}


			function get_columns() {
				$columns = array(
					'cb'      => '<input type="checkbox" />',
					'order'   => 'Order',
					'items'   => 'Tickets',
					'amount'  => 'Total',
					'status'  => 'Status',
					'scanned' => 'Scanned',
					'email'   => 'Email',
					'event'   => 'Event',
					'date'    => 'Date'
				);
				return $columns;
			}


			function get_sortable_columns() {
				$sortable_columns = array(
					'order' => array('order',false)
				);
				return $sortable_columns;
			}


			function no_items() {
				esc_html_e( 'No orders found.', 'easy-paypal-events-tickets' );
			}

			function get_bulk_actions() {
					$actions = array(
						'delete'    => 'Delete'
					);
					return $actions;
			}

			public function process_bulk_action() {
				if ( isset( $_GET['_wpnonce'] ) && ! empty( $_GET['_wpnonce'] ) ) {
					$nonce  = $_GET['_wpnonce'];
					$action = 'bulk-' . $this->_args['plural'];

					if ( ! wp_verify_nonce( $nonce, $action ) ) {
						wp_die('Security check fail');
					}
				}
			}

			function prepare_items() {
				global $wpdb;

				$per_page = 8;

				$columns = $this->get_columns();
				$hidden = array();
				$sortable = $this->get_sortable_columns();

				$this->_column_headers = array($columns, $hidden, $sortable);

				$this->process_bulk_action();

				$data = $this->get_data();

				if (isset($_REQUEST['orderby'])) {
					function usort_reorder($a,$b) {
						$orderby = (!empty($_REQUEST['orderby'])) ? sanitize_text_field($_REQUEST['orderby']) : 'order';
						$order = (!empty($_REQUEST['order'])) ? sanitize_text_field($_REQUEST['order']) : 'asc';
						$result = strcmp($a[$orderby], $b[$orderby]);
						return ($order==='asc') ? $result : -$result;
					}
					usort($data, 'usort_reorder');
				}

				$current_page = $this->get_pagenum();



				$total_items = count($data);

				$data = array_slice($data,(($current_page-1)*$per_page),$per_page);




				$this->items = $data;

				$this->set_pagination_args( array(
					'total_items' => $total_items,
					'per_page'    => $per_page,
					'total_pages' => ceil($total_items/$per_page)
				) );
			}
		}


		function wpeevent_tt_render_list_pagea() {

			$testListTable = new wpeevent_button_orders_table();
			$testListTable->prepare_items();

			$messages = array(
				'deleted'         => array('success', 'Order(s) deleted.'),
				'nothing'         => array('warning', 'No action selected.'),
				'nothing_deleted' => array('warning', 'Nothing selected to delete.'),
				'not_found'       => array('error', 'Order not found.'),
				'error'           => array('error', 'Something went wrong. Please try again.'),
			);
			$message = isset($_GET['message']) ? sanitize_key($_GET['message']) : '';

			$search = (isset($_GET['s']) && is_string($_GET['s'])) ? wp_unslash($_GET['s']) : '';

			wpeevent_orders_styles();
			?>

			<div class="wrap wpeevent-orders">

				<h1 class="wp-heading-inline">Orders</h1>
				<?php if ($search != '') { ?>
					<span class="subtitle">Search results for: <strong><?php echo esc_html($search); ?></strong></span>
				<?php } ?>
				<hr class="wp-header-end">

				<?php
				if (isset($messages[$message])) {
					echo '<div class="notice notice-' . esc_attr($messages[$message][0]) . ' is-dismissible"><p>' . esc_html($messages[$message][1]) . '</p></div>';
				}
				?>

				<form id="products-filter" method="get">
					<input type="hidden" name="page" value="wpeevent_menu" />
					<?php
					$testListTable->search_box( 'Search Orders', 'search_id' );
					$testListTable->display();
					?>
				</form>

			</div>

			<?php
		}

		wpeevent_tt_render_list_pagea();
	}


	// end admin orders page view orders




	// admin orders page view order
	if (isset($_GET['action']) && $_GET['action'] == "view") {

		$post_id = isset($_GET['order']) ? intval($_GET['order']) : 0;

		if (!$post_id) {
			echo'<script>window.location="admin.php?page=wpeevent_menu"; </script>';
			exit;
		}

		check_admin_referer('view_'.$post_id);

		$post_data = get_post($post_id);

		if (!$post_data || $post_data->post_type != 'wpplugin_event') {
			echo'<script>window.location="admin.php?page=wpeevent_menu&message=not_found"; </script>';
			exit;
		}

		// link back to this page, with a fresh nonce
		$view_link = '?page=wpeevent_menu&action=view&order=' . $post_id . '&_wpnonce=' . wp_create_nonce('view_' . $post_id);


		// resend eTicket
		if (isset($_POST['send_customer_email'])) {
			$send_customer_email = "1";

			$payer_email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';

			if (empty($payer_email)) {
				echo '<script>window.location="' . $view_link . '&status=2"; </script>';
				exit;
			}

			$txn_id = esc_attr(get_post_meta($post_id,'wpeevent_button_txn_id',true));
			$payment_amount = esc_attr(get_post_meta($post_id,'wpeevent_button_payment_amount',true));
			$event_name = esc_attr(get_post_meta($post_id,'wpeevent_button_event_name',true));


			// pre count for border seperator
			for( $i = 0; $i<20; $i++ ) {
				if (get_post_meta($post_id,"wpeevent_button_item_name_$i",true)) {
					$count  = $i;
				}
			}

			$custom = get_post_meta($post_id,'wpeevent_button_custom',true);

			$out = "<table width='400px'>";
			for( $i = 0; $i<20; $i++ ) {
				if (get_post_meta($post_id,"wpeevent_button_item_name_$i",true)) {
					$out .= "<td colspan='3' style='border-top:1px dashed #888;'></td></tr><tr><td width='30px'>";
					$out .= "#$i </td><td width='120px'>";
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


			// Generate secure QR code hash
			$secure_token = get_post_meta($post_id, 'wpeevent_button_qr_token', true);
			if (empty($secure_token)) {
				// Generate a cryptographically secure random token
				$secure_token = bin2hex(random_bytes(32)); // 64 character hex string
				update_post_meta($post_id, 'wpeevent_button_qr_token', $secure_token);
			}
			$custom = $post_id;
			$hash = hash_hmac('sha256', $post_id . '|' . $custom, $secure_token);
			$qr_url = get_admin_url() . "admin-post.php?action=add_wpeevent_button_qr&order=$custom|$post_id|$hash";
			$qr_url = urlencode($qr_url);
			$qr_code = "<img src='https://quickchart.io/chart?cht=qr&chs=150x150&chl=$qr_url&choe=UTF-8' />";

			include_once ('private_emails.php');

			echo '<script>window.location="' . $view_link . '&status=1"; </script>';
			exit;
		}


		// order details
		$txn_id      = get_post_meta($post_id, 'wpeevent_button_txn_id', true);
		$status      = get_post_meta($post_id, 'wpeevent_button_payment_status', true);
		$amount      = get_post_meta($post_id, 'wpeevent_button_payment_amount', true);
		$currency    = get_post_meta($post_id, 'wpeevent_button_payment_currency', true);
		$payer_email = get_post_meta($post_id, 'wpeevent_button_payer_email', true);
		$event_name  = get_post_meta($post_id, 'wpeevent_button_event_name', true);
		$scanned     = get_post_meta($post_id, 'wpeevent_button_scanned', true);
		$custom      = intval(get_post_meta($post_id, 'wpeevent_button_custom', true));

		// column names set on the event
		$h_name  = rtrim(get_post_meta($custom, 'wpeevent_button_h_name', true), ': ');
		$h_qty   = rtrim(get_post_meta($custom, 'wpeevent_button_h_title', true), ': ');
		$h_price = rtrim(get_post_meta($custom, 'wpeevent_button_h_price', true), ': ');

		// tickets sold
		$tickets = array();
		$has_ids = false;
		for ($i = 0; $i < 20; $i++) {
			$item_name = get_post_meta($post_id, "wpeevent_button_item_name_$i", true);
			if ($item_name) {
				$number = get_post_meta($post_id, "wpeevent_button_item_number_$i", true);
				if ($number != '') {
					$has_ids = true;
				}
				$tickets[] = array(
					'num'    => $i,
					'name'   => $item_name,
					'qty'    => get_post_meta($post_id, "wpeevent_button_item_qty_$i", true),
					'number' => $number,
					'price'  => number_format((float) get_post_meta($post_id, "wpeevent_button_item_price_$i", true), 2, '.', ''),
				);
			}
		}

		wpeevent_orders_styles();
		?>

		<div class="wrap wpeevent-order">

			<h1 class="wp-heading-inline">Order #<?php echo esc_html($post_id); ?></h1>
			<a href="?page=wpeevent_menu" class="page-title-action">Back to Orders</a>
			<hr class="wp-header-end">

			<?php if (isset($_GET['status']) && $_GET['status'] == "1") { ?>
				<div class="notice notice-success is-dismissible"><p>eTicket email sent.</p></div>
			<?php } elseif (isset($_GET['status']) && $_GET['status'] == "2") { ?>
				<div class="notice notice-error is-dismissible"><p>Please enter a valid email address.</p></div>
			<?php } ?>

			<div class="wpeevent-cards">

				<div class="wpeevent-card">
					<h2>Payment</h2>
					<table class="wpeevent-details">
						<tr>
							<th scope="row">Status</th>
							<td><?php echo wpeevent_order_status_badge($status); ?></td>
						</tr>
						<tr>
							<th scope="row">Total</th>
							<td><?php echo ($amount != '') ? esc_html(trim($amount . ' ' . $currency)) : '&mdash;'; ?></td>
						</tr>
						<tr>
							<th scope="row">PayPal transaction ID</th>
							<td>
								<?php if ($txn_id != '') { ?>
									<a href="<?php echo esc_url('https://www.paypal.com/us/cgi-bin/webscr?cmd=_view-a-trans&id=' . rawurlencode($txn_id)); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($txn_id); ?></a>
								<?php } else { echo '&mdash;'; } ?>
							</td>
						</tr>
						<tr>
							<th scope="row">Order date</th>
							<td><?php echo esc_html(mysql2date(get_option('date_format') . ' ' . get_option('time_format'), $post_data->post_date)); ?></td>
						</tr>
					</table>
				</div>

				<div class="wpeevent-card">
					<h2>Customer</h2>
					<table class="wpeevent-details">
						<tr>
							<th scope="row">Email</th>
							<td><?php echo ($payer_email != '') ? '<a href="' . esc_url('mailto:' . $payer_email) . '">' . esc_html($payer_email) . '</a>' : '&mdash;'; ?></td>
						</tr>
						<tr>
							<th scope="row">Event</th>
							<td><?php echo ($event_name != '') ? esc_html($event_name) : '&mdash;'; ?></td>
						</tr>
						<tr>
							<th scope="row">eTicket scanned</th>
							<td><?php echo ($scanned == "1") ? wpeevent_order_badge('Yes', 'success') : wpeevent_order_badge('No'); ?></td>
						</tr>
					</table>
				</div>

			</div>

			<div class="wpeevent-card">
				<h2>Tickets</h2>
				<table class="widefat striped wpeevent-tickets">
					<thead>
						<tr>
							<th class="wpeevent-col-num">#</th>
							<th><?php echo esc_html($h_name != '' ? $h_name : 'Ticket'); ?></th>
							<th><?php echo esc_html($h_qty != '' ? $h_qty : 'Quantity'); ?></th>
							<?php if ($has_ids) { ?><th>ID</th><?php } ?>
							<th class="wpeevent-col-price"><?php echo esc_html($h_price != '' ? $h_price : 'Price'); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if (empty($tickets)) { ?>
							<tr><td colspan="<?php echo $has_ids ? '5' : '4'; ?>">No tickets found for this order.</td></tr>
						<?php } ?>
						<?php foreach ($tickets as $ticket) { ?>
							<tr>
								<td class="wpeevent-col-num"><?php echo esc_html($ticket['num']); ?></td>
								<td><?php echo esc_html($ticket['name']); ?></td>
								<td><?php echo esc_html($ticket['qty']); ?></td>
								<?php if ($has_ids) { ?><td><?php echo esc_html($ticket['number']); ?></td><?php } ?>
								<td class="wpeevent-col-price"><?php echo esc_html($ticket['price']); ?></td>
							</tr>
						<?php } ?>
					</tbody>
				</table>
			</div>

			<div class="wpeevent-card">
				<h2>Resend eTicket</h2>
				<form method="post" class="wpeevent-card-body">
					<label for="wpeevent-resend-email">Send the eTicket email to</label>
					<div class="wpeevent-resend-row">
						<input type="email" id="wpeevent-resend-email" name="email" class="regular-text" value="<?php echo esc_attr($payer_email); ?>" required />
						<input type="hidden" name="send_customer_email" value="1" />
						<button type="submit" class="button button-primary">Resend eTicket</button>
					</div>
					<p class="description">The customer gets a new copy of their eTicket email, with the QR code.</p>
				</form>
			</div>

		</div>

		<?php

	}
	// end admin orders page view order


	// admin orders page delete order
	if (isset($_GET['action']) && $_GET['action'] == "delete" || isset($_GET['action2']) && $_GET['action2'] == "delete") {

		// security check
		if (!current_user_can('manage_options')) {
			wp_die('You do not have permission to do this.');
		}
		check_admin_referer('bulk-orders');

		if (isset($_GET['inline']) && $_GET['inline'] == "true") {
			$post_id = array(isset($_GET['order']) ? intval($_GET['order']) : 0);
		} else {
			$post_id = isset($_GET['order']) ? array_map('intval', (array) $_GET['order']) : array();
		}

		if (empty($post_id)) {
			echo'<script>window.location="?page=wpeevent_menu&message=nothing_deleted"; </script>';
			exit;
		}

		foreach ($post_id as $to_delete) {
			// only orders can be deleted here
			if (!$to_delete || get_post_type($to_delete) != 'wpplugin_event') {
				echo'<script>window.location="?page=wpeevent_menu&message=error"; </script>';
				exit;
			}

			wp_delete_post($to_delete,1);
			delete_post_meta($to_delete,'wpeevent_button_item_number');
			delete_post_meta($to_delete,'wpeevent_button_payment_status');
			delete_post_meta($to_delete,'wpeevent_button_payment_amount');
			delete_post_meta($to_delete,'wpeevent_button_payment_cycle');
			delete_post_meta($to_delete,'wpeevent_button_txn_id');
			delete_post_meta($to_delete,'wpeevent_button_payer_email');

		}

		echo'<script>window.location="?page=wpeevent_menu&message=deleted"; </script>';

	}
	// end admin orders page delete order

	// admin orders page no action taken
	if (isset($_GET['action']) && $_GET['action'] == "-1" && !isset($_GET['s']) ) {

		echo'<script>window.location="?page=wpeevent_menu&message=nothing"; </script>';

	}
	// end admin orders page no action taken

}
