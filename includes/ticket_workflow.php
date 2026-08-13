<?php
/* =====================================================================
   FILE: includes/ticket_workflow.php
   PURPOSE: Shared delivery workflow labels, permissions, receiving-point
            routing, return handling, and archive-review controls.
===================================================================== */

require_once __DIR__ . '/auth.php';


function ticket_table_column_exists(mysqli $conn, string $column): bool {
    static $cache = [];
    if (array_key_exists($column, $cache)) {
        return $cache[$column];
    }
    $escaped = $conn->real_escape_string($column);
    $result = $conn->query("SHOW COLUMNS FROM tickets LIKE '{$escaped}'");
    $cache[$column] = $result && $result->num_rows > 0;
    return $cache[$column];
}

function ticket_receiving_check_options(): array {
    return [
        'received_sealed' => 'Received sealed / unopened',
        'opened_checked' => 'Opened and checked by receiving team',
        'arrived_open_damaged' => 'Arrived open or seal damaged',
        'not_applicable' => 'Not applicable — no pouch or package',
    ];
}

function ticket_receiving_check_is_valid(string $status): bool {
    return array_key_exists($status, ticket_receiving_check_options());
}

function ticket_receiving_check_label(?string $status): string {
    $status = trim((string)$status);
    return ticket_receiving_check_options()[$status] ?? 'Not recorded';
}

function ticket_receiving_check_class(?string $status): string {
    $classes = [
        'received_sealed' => 'bg-info-subtle text-info-emphasis border',
        'opened_checked' => 'bg-success-subtle text-success-emphasis border',
        'arrived_open_damaged' => 'bg-danger-subtle text-danger-emphasis border',
        'not_applicable' => 'bg-secondary-subtle text-secondary-emphasis border',
    ];
    return $classes[trim((string)$status)] ?? 'bg-warning-subtle text-warning-emphasis border';
}

function ticket_receiving_check_icon(?string $status): string {
    $icons = [
        'received_sealed' => 'bi-lock-fill',
        'opened_checked' => 'bi-box-arrow-up-right',
        'arrived_open_damaged' => 'bi-exclamation-triangle-fill',
        'not_applicable' => 'bi-dash-circle',
    ];
    return $icons[trim((string)$status)] ?? 'bi-question-circle';
}

function ticket_receiving_check_description(?string $status): string {
    $descriptions = [
        'received_sealed' => 'The item or pouch was physically received and remained sealed.',
        'opened_checked' => 'The receiving team opened the pouch or package and checked it.',
        'arrived_open_damaged' => 'The item arrived already open, damaged, or with a broken seal.',
        'not_applicable' => 'No pouch or package check applies to this item.',
    ];
    return $descriptions[trim((string)$status)] ?? 'The first receiving team has not recorded the item or pouch check yet.';
}

function ticket_receiving_check_is_recorded(array $ticket): bool {
    return ticket_receiving_check_is_valid((string)($ticket['receiving_check_status'] ?? ''));
}

function can_update_receiving_check(array $ticket): bool {
    return can_modify_ticket_data()
        && !ticket_is_archived($ticket)
        && is_three_way_ticket($ticket)
        && (string)($ticket['status'] ?? '') === 'admin_received'
        && is_ticket_intermediary_user($ticket);
}

function ticket_is_followup(array $ticket): bool {
    return (int)($ticket['parent_ticket_id'] ?? 0) > 0;
}

function followup_is_resolved(array $ticket): bool {
    return ticket_is_followup($ticket) && (string)($ticket['status'] ?? '') === 'received';
}

function followup_status_label(array $ticket): string {
    return followup_is_resolved($ticket) ? 'Resolved' : 'Open';
}

function followup_status_class(array $ticket): string {
    return followup_is_resolved($ticket)
        ? 'bg-success-subtle text-success-emphasis border'
        : 'bg-warning-subtle text-warning-emphasis border';
}

function followup_status_icon(array $ticket): string {
    return followup_is_resolved($ticket) ? 'bi-check-circle-fill' : 'bi-chat-left-text-fill';
}

function can_update_followup_status(array $ticket): bool {
    if (!can_modify_ticket_data() || !ticket_is_followup($ticket) || ticket_is_archived($ticket)) {
        return false;
    }
    return is_admin()
        || is_original_sender_user($ticket)
        || is_ticket_intermediary_user($ticket)
        || is_final_receiver_user($ticket)
        || (int)($ticket['created_by'] ?? 0) === (int)current_user_id();
}

function ticket_requires_delivery_method(array $ticket): bool {
    // Follow-up tickets are operational records under a parent delivery.
    // They do not create a second courier/driver assignment.
    return !ticket_is_followup($ticket);
}

function can_update_delivery_method(array $ticket): bool {
    if (!can_modify_ticket_data() || ticket_is_archived($ticket) || !ticket_requires_delivery_method($ticket)) {
        return false;
    }
    if (in_array((string)($ticket['status'] ?? ''), ['received', 'returned', 'rejected', 'return_in_transit'], true)) {
        return false;
    }
    return is_admin() || is_original_sender_user($ticket) || is_ticket_intermediary_user($ticket);
}

function ticket_has_active_delivery_method(mysqli $conn, array $ticket): bool {
    if (!ticket_requires_delivery_method($ticket)) {
        return true;
    }
    $method = trim((string)($ticket['delivery_method'] ?? ''));
    return $method !== '' && ticket_option_is_active($conn, 'delivery_method', $method);
}

function can_create_followup_ticket(array $ticket): bool {
    if (!can_modify_ticket_data() || ticket_is_archived($ticket) || ticket_is_followup($ticket)) {
        return false;
    }
    if (!in_array((string)($ticket['status'] ?? ''), ['pending', 'in_transit', 'hub_received', 'admin_received', 'in_transit_to_department'], true)) {
        return false;
    }
    return is_admin()
        || is_original_sender_user($ticket)
        || is_ticket_intermediary_user($ticket)
        || is_final_receiver_user($ticket);
}

function ticket_stock_management_department(): string {
    return 'Stock Control / Stock Management';
}

function ticket_uses_branch_hub(array $ticket): bool {
    return !ticket_is_followup($ticket)
        && (string)($ticket['direction'] ?? '') === 'branch_to_branch'
        && trim((string)($ticket['hub_branch'] ?? '')) !== '';
}

function ticket_branch_hub_name(array $ticket): string {
    return trim((string)($ticket['hub_branch'] ?? ''));
}

function ticket_first_receiver_name(array $ticket): string {
    if (ticket_uses_branch_hub($ticket)) {
        return trim((string)($ticket['hub_receiver_name'] ?? ''));
    }
    if (is_three_way_ticket($ticket)) {
        return trim((string)($ticket['admin_receiver_name'] ?? ''));
    }
    return '';
}

function ticket_delivery_batch_no(array $ticket): string {
    return trim((string)($ticket['delivery_batch_no'] ?? ''));
}

function ticket_is_multi_branch_batch(array $ticket): bool {
    return ticket_uses_branch_hub($ticket) && ticket_delivery_batch_no($ticket) !== '';
}

function is_ticket_hub_user(array $ticket): bool {
    if (is_admin()) return true;
    return is_staff()
        && ticket_uses_branch_hub($ticket)
        && branch_equals(current_branch(), ticket_branch_hub_name($ticket));
}

function can_hub_receive(array $ticket): bool {
    return can_modify_ticket_data()
        && !ticket_is_archived($ticket)
        && !archive_request_is_pending($ticket)
        && ticket_uses_branch_hub($ticket)
        && (string)($ticket['status'] ?? '') === 'in_transit'
        && is_ticket_hub_user($ticket);
}

function can_hub_pickup(array $ticket): bool {
    return can_modify_ticket_data()
        && !ticket_is_archived($ticket)
        && !archive_request_is_pending($ticket)
        && ticket_uses_branch_hub($ticket)
        && (string)($ticket['status'] ?? '') === 'hub_received'
        && is_final_receiver_user($ticket);
}

function ticket_intermediary_department(array $ticket): string {
    return (($ticket['direction'] ?? '') === 'ho_to_branch')
        ? ticket_stock_management_department()
        : 'Admin';
}

function ticket_intermediary_label(array $ticket): string {
    return (($ticket['direction'] ?? '') === 'ho_to_branch')
        ? 'Stock Management Receiving'
        : 'Admin Receiving';
}

function ticket_sender_label(array $ticket): string {
    $direction = (string)($ticket['direction'] ?? '');
    if ($direction === 'ho_to_branch') {
        $department = trim((string)($ticket['dept_tag'] ?? ''));
        return $department !== '' ? $department : 'Head Office Department';
    }
    return trim((string)($ticket['sender_branch'] ?? ''));
}

function ticket_final_destination_label(array $ticket): string {
    $direction = (string)($ticket['direction'] ?? '');
    if ($direction === 'branch_to_ho') {
        $department = trim((string)($ticket['dept_tag'] ?? ''));
        return $department !== '' ? $department : 'Head Office';
    }
    return trim((string)($ticket['receiver_branch'] ?? ''));
}

function ticket_direction_label(string $direction): string {
    return match ($direction) {
        'branch_to_ho' => 'Branch → Head Office',
        'ho_to_branch' => 'Head Office Department → Branch',
        'branch_to_branch' => 'Branch → Hub → Branch',
        'department_to_department' => 'Department → Department',
        default => 'Unknown Direction',
    };
}

/**
 * Three-step routes:
 *  - Branch -> Admin Receiving -> Target Department
 *  - Ticketing Department -> Stock Management Receiving -> Branch
 */
function is_three_way_ticket(array $ticket): bool {
    if (ticket_is_followup($ticket)) {
        return false;
    }
    $direction = (string)($ticket['direction'] ?? '');
    $department = trim((string)($ticket['dept_tag'] ?? ''));

    if ($direction === 'branch_to_ho') {
        return $department !== '' && strcasecmp($department, 'Admin') !== 0;
    }
    if ($direction === 'ho_to_branch') {
        return $department !== '' && trim((string)($ticket['receiver_branch'] ?? '')) !== '';
    }
    return false;
}

function ticket_status_values(): array {
    return [
        'pending',
        'in_transit',
        'hub_received',
        'admin_received',
        'in_transit_to_department',
        'received',
        'rejected',
        'return_in_transit',
        'returned',
    ];
}

function is_valid_ticket_status(string $status): bool {
    return in_array($status, ticket_status_values(), true);
}

function ticket_status_label(string $status, ?array $ticket = null): string {
    if ($ticket !== null) {
        $direction = (string)($ticket['direction'] ?? '');
        if (ticket_uses_branch_hub($ticket)) {
            $hub = ticket_branch_hub_name($ticket);
            if ($status === 'in_transit') return 'In Transit to ' . ($hub !== '' ? $hub . ' Hub' : 'Branch Hub');
            if ($status === 'hub_received') return 'Ready for Pickup at ' . ($hub !== '' ? $hub . ' Hub' : 'Branch Hub');
            if ($status === 'received') return 'Picked Up / Complete';
        }
        if ($status === 'in_transit') {
            if ($direction === 'branch_to_ho') return 'In Transit to Admin';
            if ($direction === 'ho_to_branch') return 'In Transit to Stock Management';
            return 'In Transit';
        }
        if ($status === 'admin_received') {
            return $direction === 'ho_to_branch' ? 'Received by Stock Management' : 'Received by Admin';
        }
        if ($status === 'in_transit_to_department') {
            return $direction === 'ho_to_branch' ? 'For Branch Delivery' : 'For Department Delivery';
        }
    }

    $labels = [
        'pending' => 'Pending Dispatch',
        'in_transit' => 'In Transit',
        'hub_received' => 'Ready for Hub Pickup',
        'admin_received' => 'Receiving Team Confirmed',
        'in_transit_to_department' => 'For Final Delivery',
        'received' => 'Received / Complete',
        'rejected' => 'Rejected Before Dispatch',
        'return_in_transit' => 'Rejected / Returning',
        'returned' => 'Return Completed',
    ];
    return $labels[$status] ?? 'Workflow Status Error';
}

function ticket_status_class(string $status): string {
    $classes = [
        'pending' => 'status-pending',
        'in_transit' => 'status-in_transit',
        'hub_received' => 'bg-primary-subtle text-primary-emphasis border',
        'admin_received' => 'status-admin_received',
        'in_transit_to_department' => 'status-in_transit_to_department',
        'received' => 'status-received',
        'rejected' => 'bg-danger text-white',
        'return_in_transit' => 'bg-danger-subtle text-danger-emphasis border border-danger-subtle',
        'returned' => 'bg-secondary text-white',
    ];
    return $classes[$status] ?? 'bg-danger text-white';
}

function ticket_status_icon(string $status): string {
    $icons = [
        'pending' => 'bi-hourglass-split',
        'in_transit' => 'bi-truck',
        'hub_received' => 'bi-building',
        'admin_received' => 'bi-box-arrow-in-down',
        'in_transit_to_department' => 'bi-arrow-right-circle',
        'received' => 'bi-check-circle',
        'rejected' => 'bi-x-octagon-fill',
        'return_in_transit' => 'bi-arrow-return-left',
        'returned' => 'bi-box-arrow-left',
    ];
    return $icons[$status] ?? 'bi-exclamation-triangle';
}

function archive_request_status(array $ticket): string {
    $status = trim((string)($ticket['archive_request_status'] ?? 'none'));
    return $status !== '' ? $status : 'none';
}
function archive_request_is_pending(array $ticket): bool { return archive_request_status($ticket) === 'pending'; }
function archive_request_status_label(string $status): string {
    $labels = [
        'none' => 'No Request', 'pending' => 'Awaiting Admin Review', 'approved' => 'Approved',
        'rejected' => 'Rejected', 'cancelled' => 'Cancelled by Branch', 'restored' => 'Restored by Admin',
    ];
    return $labels[$status] ?? ucfirst($status);
}

function is_admin_receiving_user(): bool {
    return is_admin() || (is_department() && strcasecmp((string)current_department(), 'Admin') === 0);
}

function is_stock_management_user(): bool {
    return is_admin() || (is_department() && strcasecmp((string)current_department(), ticket_stock_management_department()) === 0);
}

function is_ticket_intermediary_user(array $ticket): bool {
    if (is_admin()) return true;
    if (!is_department()) return false;
    return strcasecmp((string)current_department(), ticket_intermediary_department($ticket)) === 0;
}

function department_can_view_ticket(array $ticket, ?string $department = null): bool {
    $department = $department ?? current_department();

    if (archive_request_status($ticket) !== 'none' || ticket_is_archived($ticket)) {
        if (strcasecmp($department, 'Admin') === 0) return true;
    }

    $direction = (string)($ticket['direction'] ?? '');
    if ($direction === 'branch_to_ho') {
        return strcasecmp($department, 'Admin') === 0
            || strcasecmp((string)($ticket['dept_tag'] ?? ''), $department) === 0;
    }
    if ($direction === 'ho_to_branch') {
        return strcasecmp($department, ticket_stock_management_department()) === 0
            || strcasecmp((string)($ticket['dept_tag'] ?? ''), $department) === 0;
    }
    if ($direction === 'department_to_department') {
        return strcasecmp((string)($ticket['sender_branch'] ?? ''), $department) === 0
            || strcasecmp((string)($ticket['receiver_branch'] ?? ''), $department) === 0;
    }
    return strcasecmp((string)($ticket['dept_tag'] ?? ''), $department) === 0;
}

function ticket_is_skipped(array $ticket): bool {
    return (int)($ticket['is_skipped'] ?? 0) === 1
        || (int)($ticket['is_archived'] ?? 0) === 1
        || archive_request_status($ticket) === 'approved';
}
function ticket_is_archived(array $ticket): bool { return ticket_is_skipped($ticket); }

function is_branch_ticket_owner(array $ticket): bool {
    if (is_staff()) {
        return (int)($ticket['created_by'] ?? 0) === (int)current_user_id()
            || branch_equals(current_branch(), $ticket['sender_branch'] ?? '');
    }
    if (is_department()) {
        if ((int)($ticket['created_by'] ?? 0) === (int)current_user_id()) {
            return true;
        }
        $direction = (string)($ticket['direction'] ?? '');
        if ($direction === 'ho_to_branch') {
            return strcasecmp((string)current_department(), (string)($ticket['dept_tag'] ?? '')) === 0;
        }
        if ($direction === 'department_to_department') {
            return strcasecmp((string)current_department(), (string)($ticket['sender_branch'] ?? '')) === 0;
        }
    }
    return false;
}

function can_branch_edit_ticket(array $ticket): bool {
    return can_modify_ticket_data() && is_branch_ticket_owner($ticket)
        && !ticket_is_archived($ticket) && !archive_request_is_pending($ticket)
        && ($ticket['status'] ?? '') === 'pending';
}
function can_branch_request_archive(array $ticket): bool {
    if (ticket_is_followup($ticket)) {
        return false;
    }
    return can_request_ticket_archive_by_access() && is_branch_ticket_owner($ticket)
        && !ticket_is_archived($ticket) && !archive_request_is_pending($ticket)
        && ($ticket['status'] ?? '') === 'pending';
}
function can_branch_archive_ticket(array $ticket): bool { return can_branch_request_archive($ticket); }
function can_branch_cancel_archive_request(array $ticket): bool { return false; }
function can_review_archive_request(array $ticket): bool {
    return is_admin_receiving_user() && has_full_access() && archive_request_is_pending($ticket)
        && ($ticket['status'] ?? '') === 'pending';
}
function can_restore_archived_ticket(array $ticket): bool {
    return is_admin_receiving_user() && has_full_access() && ticket_is_archived($ticket)
        && !archive_request_is_pending($ticket) && ($ticket['status'] ?? '') === 'pending';
}

function user_can_view_ticket(array $ticket): bool {
    if (ticket_is_archived($ticket) && !auth_can('delivery_archive')) {
        return false;
    }
    if (is_admin() || auth_has_global_scope()) {
        return true;
    }
    if (is_staff()) {
        return branch_equals(current_branch(), $ticket['sender_branch'] ?? '')
            || branch_equals(current_branch(), $ticket['receiver_branch'] ?? '')
            || (ticket_uses_branch_hub($ticket) && branch_equals(current_branch(), $ticket['hub_branch'] ?? ''));
    }
    return is_department() && department_can_view_ticket($ticket, current_department());
}

function is_target_department_user(array $ticket): bool {
    return (($ticket['direction'] ?? '') === 'branch_to_ho')
        && (is_admin() || (is_department()
            && strcasecmp((string)current_department(), (string)($ticket['dept_tag'] ?? '')) === 0));
}

function is_final_receiver_user(array $ticket): bool {
    if (is_admin()) return true;
    $direction = (string)($ticket['direction'] ?? '');
    if ($direction === 'branch_to_ho') {
        return is_department()
            && strcasecmp((string)current_department(), (string)($ticket['dept_tag'] ?? '')) === 0;
    }
    if ($direction === 'ho_to_branch' || $direction === 'branch_to_branch') {
        return is_staff() && branch_equals(current_branch(), $ticket['receiver_branch'] ?? '');
    }
    if ($direction === 'department_to_department') {
        return is_department()
            && strcasecmp((string)current_department(), (string)($ticket['receiver_branch'] ?? '')) === 0;
    }
    return false;
}

function is_original_sender_user(array $ticket): bool {
    if (is_admin()) return true;
    $direction = (string)($ticket['direction'] ?? '');
    if ($direction === 'ho_to_branch') {
        return is_department()
            && strcasecmp((string)current_department(), (string)($ticket['dept_tag'] ?? '')) === 0;
    }
    if ($direction === 'department_to_department') {
        return is_department()
            && strcasecmp((string)current_department(), (string)($ticket['sender_branch'] ?? '')) === 0;
    }
    return is_staff() && branch_equals(current_branch(), $ticket['sender_branch'] ?? '');
}

function is_sender_user(array $ticket): bool { return is_original_sender_user($ticket); }

function can_dispatch_ticket(array $ticket): bool {
    if (!can_modify_ticket_data() || ticket_is_followup($ticket)) return false;
    $direction = (string)($ticket['direction'] ?? '');
    if (in_array($direction, ['branch_to_ho', 'branch_to_branch'], true)) {
        return is_admin() || (is_staff() && branch_equals(current_branch(), $ticket['sender_branch'] ?? ''));
    }
    if ($direction === 'ho_to_branch') {
        return is_admin() || (is_department()
            && strcasecmp((string)current_department(), (string)($ticket['dept_tag'] ?? '')) === 0);
    }
    if ($direction === 'department_to_department') {
        return is_admin() || (is_department()
            && strcasecmp((string)current_department(), (string)($ticket['sender_branch'] ?? '')) === 0);
    }
    return false;
}

function can_standard_receive(array $ticket): bool {
    if (!can_modify_ticket_data() || ticket_is_followup($ticket) || is_three_way_ticket($ticket) || ticket_uses_branch_hub($ticket)) return false;
    if (is_admin()) return true;
    if (is_staff()) return branch_equals(current_branch(), $ticket['receiver_branch'] ?? '');
    if (is_department() && ($ticket['direction'] ?? '') === 'branch_to_ho') {
        $tag = trim((string)($ticket['dept_tag'] ?? ''));
        return strcasecmp((string)current_department(), 'Admin') === 0
            && ($tag === '' || strcasecmp($tag, 'Admin') === 0);
    }
    if (is_department() && ($ticket['direction'] ?? '') === 'department_to_department') {
        return strcasecmp((string)current_department(), (string)($ticket['receiver_branch'] ?? '')) === 0;
    }
    return false;
}

function ticket_rejection_requires_return(array $ticket): bool {
    return (string)($ticket['status'] ?? '') !== 'pending';
}

function ticket_rejection_action_label(array $ticket): string {
    return ticket_rejection_requires_return($ticket)
        ? 'Reject & Return Delivery'
        : 'Reject Ticket Instantly';
}

/**
 * Allows the currently responsible receiving side to reject an active
 * delivery without waiting for a later stage. Pending tickets close as
 * rejected because the item has not left the sender. Any physical stage
 * moves into Return in Transit and must be acknowledged by the sender.
 */
function can_instant_reject_delivery(array $ticket): bool {
    if (!can_modify_ticket_data()
        || ticket_is_followup($ticket)
        || ticket_is_archived($ticket)
        || archive_request_is_pending($ticket)) {
        return false;
    }

    $status = (string)($ticket['status'] ?? '');
    if (!in_array($status, ['pending', 'in_transit', 'hub_received', 'admin_received', 'in_transit_to_department'], true)) {
        return false;
    }

    if (is_admin()) {
        return true;
    }

    if ($status === 'pending') {
        if (ticket_uses_branch_hub($ticket)) {
            return is_ticket_hub_user($ticket) || is_final_receiver_user($ticket);
        }
        if (is_three_way_ticket($ticket)) {
            return is_ticket_intermediary_user($ticket) || is_final_receiver_user($ticket);
        }
        return is_final_receiver_user($ticket) || can_standard_receive($ticket);
    }

    if ($status === 'in_transit') {
        if (ticket_uses_branch_hub($ticket)) {
            return is_ticket_hub_user($ticket);
        }
        if (is_three_way_ticket($ticket)) {
            return is_ticket_intermediary_user($ticket);
        }
        return can_standard_receive($ticket);
    }

    if ($status === 'hub_received') {
        return is_final_receiver_user($ticket);
    }
    if ($status === 'admin_received') {
        return is_ticket_intermediary_user($ticket);
    }
    return $status === 'in_transit_to_department' && is_final_receiver_user($ticket);
}

// Backward-compatible name used by older templates.
function can_reject_final_delivery(array $ticket): bool {
    return can_instant_reject_delivery($ticket);
}

function can_confirm_returned_delivery(array $ticket): bool {
    return can_modify_ticket_data()
        && ($ticket['status'] ?? '') === 'return_in_transit'
        && is_original_sender_user($ticket);
}
?>
