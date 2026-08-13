<?php
/* =====================================================================
   FILE: hub_operations.php
   PURPOSE: Dedicated Branch Hub drop-off and pickup control center for
            multi-destination Branch -> Hub -> Branch deliveries.
===================================================================== */

require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/operations_helper.php';
require_login();

$allTickets = operations_fetch_delivery_tickets(
    $conn,
    3000,
    "t.direction = 'branch_to_branch' AND COALESCE(t.hub_branch, '') <> ''"
);

$hubFilter = trim((string)($_GET['hub'] ?? 'all'));
$statusFilter = strtolower(trim((string)($_GET['status'] ?? 'active')));
$search = trim((string)($_GET['q'] ?? ''));
$allowedStatuses = ['active', 'incoming', 'ready_pickup', 'completed', 'all'];
if (!in_array($statusFilter, $allowedStatuses, true)) $statusFilter = 'active';

$hubOptions = [];
foreach ($allTickets as $ticket) {
    $hub = trim((string)($ticket['hub_branch'] ?? ''));
    if ($hub !== '') $hubOptions[strtolower($hub)] = $hub;
}
natcasesort($hubOptions);
if ($hubFilter !== 'all' && !isset($hubOptions[strtolower($hubFilter)])) $hubFilter = 'all';

$summary = ['total' => count($allTickets), 'incoming' => 0, 'ready_pickup' => 0, 'completed' => 0, 'actions' => 0, 'batches' => []];
foreach ($allTickets as $ticket) {
    $status = (string)($ticket['status'] ?? '');
    if ($status === 'in_transit') $summary['incoming']++;
    if ($status === 'hub_received') $summary['ready_pickup']++;
    if ($status === 'received') $summary['completed']++;
    if (($status === 'in_transit' && can_hub_receive($ticket))
        || ($status === 'hub_received' && can_hub_pickup($ticket))) {
        $summary['actions']++;
    }
    $batch = ticket_delivery_batch_no($ticket);
    if ($batch !== '') $summary['batches'][$batch] = true;
}
$summary['batches'] = count($summary['batches']);

$tickets = array_values(array_filter($allTickets, static function (array $ticket) use ($hubFilter, $statusFilter, $search): bool {
    if ($hubFilter !== 'all' && strcasecmp((string)($ticket['hub_branch'] ?? ''), $hubFilter) !== 0) return false;
    $status = (string)($ticket['status'] ?? '');
    if ($statusFilter === 'active' && !in_array($status, ['pending', 'in_transit', 'hub_received'], true)) return false;
    if ($statusFilter === 'incoming' && $status !== 'in_transit') return false;
    if ($statusFilter === 'ready_pickup' && $status !== 'hub_received') return false;
    if ($statusFilter === 'completed' && $status !== 'received') return false;
    if ($search !== '') {
        $haystack = strtolower(implode(' ', [
            (string)($ticket['ticket_no'] ?? ''),
            (string)($ticket['delivery_batch_no'] ?? ''),
            (string)($ticket['sender_branch'] ?? ''),
            (string)($ticket['receiver_branch'] ?? ''),
            (string)($ticket['hub_branch'] ?? ''),
            (string)($ticket['item_description'] ?? ''),
            (string)($ticket['hub_receiver_name'] ?? ''),
            (string)($ticket['hub_pickup_staff_name'] ?? ''),
        ]));
        if (strpos($haystack, strtolower($search)) === false) return false;
    }
    return true;
}));

usort($tickets, static function (array $a, array $b): int {
    $rank = ['hub_received' => 1, 'in_transit' => 2, 'pending' => 3, 'received' => 4];
    $statusCompare = ($rank[(string)($a['status'] ?? '')] ?? 9) <=> ($rank[(string)($b['status'] ?? '')] ?? 9);
    if ($statusCompare !== 0) return $statusCompare;
    return (strtotime((string)($a['updated_at'] ?? $a['created_at'] ?? '')) ?: 0)
        <=> (strtotime((string)($b['updated_at'] ?? $b['created_at'] ?? '')) ?: 0);
});

$pageTitle = 'Branch Hub Operations';
require_once 'includes/header.php';
?>

<style>
.hubops-hero{display:flex;align-items:center;justify-content:space-between;gap:1rem;padding:1.25rem 1.35rem;border-radius:1rem;background:linear-gradient(135deg,#eff8ff,#f8fbff);border:1px solid #d8e9f7;margin-bottom:1rem}
.hubops-icon{width:52px;height:52px;border-radius:1rem;display:grid;place-items:center;background:#dff4ff;color:#0284c7;font-size:1.35rem;flex:0 0 auto}
.hubops-summary{display:grid;grid-template-columns:repeat(5,minmax(120px,1fr));gap:.75rem;margin-bottom:1rem}
.hubops-stat{background:#fff;border:1px solid #e3eaf2;border-radius:.9rem;padding:.9rem 1rem;box-shadow:0 2px 8px rgba(15,23,42,.04)}
.hubops-stat small{display:block;color:#64748b;text-transform:uppercase;letter-spacing:.05em;font-size:.66rem;font-weight:800}.hubops-stat strong{font-size:1.4rem;color:#0f172a;line-height:1.15}
.hubops-filter{background:#fff;border:1px solid #e3eaf2;border-radius:.9rem;padding:.85rem;margin-bottom:1rem}
.hubops-table-card{background:#fff;border:1px solid #e3eaf2;border-radius:1rem;overflow:hidden;box-shadow:0 2px 8px rgba(15,23,42,.04)}
.hubops-route{font-weight:750;color:#0f172a}.hubops-route small{display:block;color:#64748b;font-weight:500;margin-top:.12rem}.hubops-proof{font-size:.74rem;color:#64748b;line-height:1.45}
.hubops-batch{font-size:.68rem;font-weight:800;letter-spacing:.04em;color:#475569}.hubops-item{max-width:260px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
@media(max-width:1199.98px){.hubops-summary{grid-template-columns:repeat(3,minmax(120px,1fr))}}
@media(max-width:767.98px){.hubops-summary{grid-template-columns:repeat(2,minmax(120px,1fr))}.hubops-hero{align-items:flex-start}.hubops-hero .btn{display:none}}
</style>

<div class="hubops-hero">
  <div class="d-flex align-items-center gap-3 min-w-0">
    <div class="hubops-icon"><i class="bi bi-building"></i></div>
    <div class="min-w-0">
      <h1 class="page-title mb-1">Branch Hub Operations</h1>
      <div class="page-subtitle">Track dedicated hub drop-offs, destination-specific pickup queues, and completed Branch → Hub → Branch transfers.</div>
    </div>
  </div>
  <?php if (auth_can('delivery_create')): ?><a href="create_ticket.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle"></i> New Hub Delivery</a><?php endif; ?>
</div>

<div class="hubops-summary">
  <a class="hubops-stat text-decoration-none" href="hub_operations.php?status=active"><small>Active Hub Tickets</small><strong><?= (int)($summary['incoming'] + $summary['ready_pickup']) ?></strong></a>
  <a class="hubops-stat text-decoration-none" href="hub_operations.php?status=incoming"><small>Incoming to Hub</small><strong><?= (int)$summary['incoming'] ?></strong></a>
  <a class="hubops-stat text-decoration-none" href="hub_operations.php?status=ready_pickup"><small>Ready for Pickup</small><strong><?= (int)$summary['ready_pickup'] ?></strong></a>
  <a class="hubops-stat text-decoration-none" href="hub_operations.php?status=completed"><small>Completed Pickups</small><strong><?= (int)$summary['completed'] ?></strong></a>
  <a class="hubops-stat text-decoration-none" href="action_center.php?module=delivery"><small>Actions for Me</small><strong><?= (int)$summary['actions'] ?></strong></a>
</div>

<form class="hubops-filter" method="GET">
  <div class="row g-2 align-items-end">
    <div class="col-lg-4">
      <label class="form-label small fw-semibold">Search hub deliveries</label>
      <input type="search" class="form-control form-control-sm" name="q" value="<?= htmlspecialchars($search, ENT_QUOTES) ?>" placeholder="Ticket, batch, branch, hub, item, or receiver">
    </div>
    <div class="col-sm-4 col-lg-3">
      <label class="form-label small fw-semibold">Dedicated hub</label>
      <select class="form-select form-select-sm" name="hub">
        <option value="all">All visible hubs</option>
        <?php foreach ($hubOptions as $hub): ?><option value="<?= htmlspecialchars($hub, ENT_QUOTES) ?>" <?= strcasecmp($hubFilter, $hub) === 0 ? 'selected' : '' ?>><?= htmlspecialchars($hub) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="col-sm-4 col-lg-3">
      <label class="form-label small fw-semibold">Queue</label>
      <select class="form-select form-select-sm" name="status">
        <?php foreach (['active' => 'Active hub tickets', 'incoming' => 'Incoming to hub', 'ready_pickup' => 'Ready for pickup', 'completed' => 'Completed pickups', 'all' => 'All hub records'] as $value => $label): ?>
          <option value="<?= $value ?>" <?= $statusFilter === $value ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-sm-4 col-lg-2 d-grid"><button class="btn btn-primary btn-sm"><i class="bi bi-funnel"></i> Apply</button></div>
  </div>
</form>

<div class="hubops-table-card">
  <?php if (empty($tickets)): ?>
    <div class="empty-state py-5"><i class="bi bi-building"></i><h3>No hub deliveries found</h3><p>No visible Branch Hub record matches the current filters.</p></div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead class="table-light"><tr><th>Ticket / Batch</th><th>Route</th><th>Item</th><th>Status</th><th>Hub Receipt</th><th>Destination Pickup</th><th class="text-end">Action</th></tr></thead>
        <tbody>
          <?php foreach ($tickets as $ticket):
            $action = operations_delivery_action($conn, $ticket);
            $batch = ticket_delivery_batch_no($ticket);
          ?>
            <tr>
              <td>
                <a class="fw-bold text-decoration-none" href="ticket_details.php?id=<?= (int)$ticket['id'] ?>"><?= htmlspecialchars($ticket['ticket_no']) ?></a>
                <div class="hubops-batch"><?= $batch !== '' ? 'BATCH ' . htmlspecialchars($batch) : 'SINGLE DESTINATION' ?></div>
              </td>
              <td><div class="hubops-route"><?= htmlspecialchars($ticket['sender_branch']) ?> → <?= htmlspecialchars($ticket['hub_branch']) ?> Hub<small>Pickup destination: <?= htmlspecialchars($ticket['receiver_branch']) ?></small></div></td>
              <td><div class="hubops-item" title="<?= htmlspecialchars((string)$ticket['item_description'], ENT_QUOTES) ?>"><?= htmlspecialchars($ticket['item_description']) ?></div><small class="text-muted">Qty: <?= (int)$ticket['quantity'] ?></small></td>
              <td><span class="badge <?= htmlspecialchars(ticket_status_class((string)$ticket['status'])) ?>"><?= htmlspecialchars(ticket_status_label((string)$ticket['status'], $ticket)) ?></span><div class="small text-muted mt-1">Updated <?= htmlspecialchars(operations_age_label((string)($ticket['updated_at'] ?? $ticket['created_at'] ?? ''))) ?> ago</div></td>
              <td class="hubops-proof">
                <?php if (!empty($ticket['hub_received_at'])): ?>
                  <strong><?= htmlspecialchars((string)($ticket['hub_receiver_name'] ?? 'Recorded')) ?></strong><br><?= date('M d, Y g:i A', strtotime((string)$ticket['hub_received_at'])) ?>
                <?php else: ?>
                  <span class="text-muted">Awaiting hub confirmation</span>
                <?php endif; ?>
              </td>
              <td class="hubops-proof">
                <?php if (!empty($ticket['hub_picked_up_at'])): ?>
                  <strong><?= htmlspecialchars((string)($ticket['hub_pickup_staff_name'] ?? 'Recorded')) ?></strong><br><?= date('M d, Y g:i A', strtotime((string)$ticket['hub_picked_up_at'])) ?>
                <?php elseif ((string)$ticket['status'] === 'hub_received'): ?>
                  <span class="text-primary fw-semibold">Ready for <?= htmlspecialchars($ticket['receiver_branch']) ?></span>
                <?php else: ?>
                  <span class="text-muted">Not ready for pickup</span>
                <?php endif; ?>
              </td>
              <td class="text-end">
                <?php if ($action): ?><a href="<?= htmlspecialchars($action['url'], ENT_QUOTES) ?>" class="btn btn-<?= htmlspecialchars($action['tone']) ?> btn-sm"><i class="bi <?= htmlspecialchars($action['icon']) ?>"></i> <?= htmlspecialchars($action['label']) ?></a><?php else: ?><a href="ticket_details.php?id=<?= (int)$ticket['id'] ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-eye"></i> View</a><?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
