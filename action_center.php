<?php
/* =====================================================================
   FILE: action_center.php
   PURPOSE: Unified role-scoped queue of delivery, request, and service
            records that currently require action from the signed-in user.
===================================================================== */

require_once 'includes/auth.php';
require_once 'db.php';
require_once 'includes/operations_helper.php';
require_login();

$allItems = operations_action_items($conn, 1000);
$summary = operations_action_summary($conn);
$moduleFilter = strtolower(trim((string)($_GET['module'] ?? 'all')));
$priorityFilter = strtolower(trim((string)($_GET['priority'] ?? 'all')));
$search = trim((string)($_GET['q'] ?? ''));

$allowedModules = ['all', 'delivery', 'request', 'service'];
$allowedPriorities = ['all', 'urgent', 'high', 'normal', 'low'];
if (!in_array($moduleFilter, $allowedModules, true)) $moduleFilter = 'all';
if (!in_array($priorityFilter, $allowedPriorities, true)) $priorityFilter = 'all';

$items = array_values(array_filter($allItems, static function (array $item) use ($moduleFilter, $priorityFilter, $search): bool {
    if ($moduleFilter !== 'all' && (string)$item['module'] !== $moduleFilter) return false;
    if ($priorityFilter !== 'all' && strtolower((string)$item['priority']) !== $priorityFilter) return false;
    if ($search !== '') {
        $haystack = strtolower(implode(' ', [
            (string)($item['ticket_no'] ?? ''),
            (string)($item['title'] ?? ''),
            (string)($item['route'] ?? ''),
            (string)($item['status_label'] ?? ''),
            (string)($item['action']['label'] ?? ''),
        ]));
        if (strpos($haystack, strtolower($search)) === false) return false;
    }
    return true;
}));

$pageTitle = 'Action Center';
require_once 'includes/header.php';
?>

<style>
.action-hero{display:flex;justify-content:space-between;align-items:center;gap:1rem;padding:1.25rem 1.35rem;border:1px solid #dce7f5;border-radius:1rem;background:linear-gradient(135deg,#f8fbff,#eef5ff);margin-bottom:1rem}
.action-hero-icon{width:52px;height:52px;border-radius:1rem;display:grid;place-items:center;background:#dbeafe;color:#1d4ed8;font-size:1.35rem;flex:0 0 auto}
.action-summary{display:grid;grid-template-columns:repeat(4,minmax(130px,1fr));gap:.75rem;margin-bottom:1rem}
.action-summary-card{background:#fff;border:1px solid #e4eaf2;border-radius:.9rem;padding:.9rem 1rem;box-shadow:0 2px 8px rgba(15,23,42,.04)}
.action-summary-card small{display:block;color:#64748b;font-size:.68rem;text-transform:uppercase;letter-spacing:.05em;font-weight:700}
.action-summary-card strong{display:block;font-size:1.45rem;color:#0f172a;line-height:1.1;margin-top:.2rem}
.action-filter{background:#fff;border:1px solid #e4eaf2;border-radius:.9rem;padding:.85rem;margin-bottom:1rem}
.action-list{display:flex;flex-direction:column;gap:.75rem}
.action-item{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:1rem;align-items:center;background:#fff;border:1px solid #e4eaf2;border-radius:1rem;padding:1rem 1.1rem;box-shadow:0 2px 8px rgba(15,23,42,.04)}
.action-item-main{display:flex;align-items:flex-start;gap:.85rem;min-width:0}
.action-module-icon{width:42px;height:42px;border-radius:.8rem;display:grid;place-items:center;flex:0 0 auto;font-size:1.05rem}
.action-module-icon.delivery{background:#e0f2fe;color:#0369a1}.action-module-icon.request{background:#e8efff;color:#1d4ed8}.action-module-icon.service{background:#f1e8ff;color:#7e22ce}
.action-ticket{font-size:.72rem;text-transform:uppercase;letter-spacing:.045em;color:#64748b;font-weight:800}
.action-title{font-size:.95rem;font-weight:800;color:#111827;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.action-meta{font-size:.76rem;color:#64748b;margin-top:.2rem;display:flex;flex-wrap:wrap;gap:.4rem .65rem}
.action-cta{text-align:right;min-width:190px}.action-age{font-size:.72rem;color:#64748b;margin-top:.35rem}
@media(max-width:991.98px){.action-summary{grid-template-columns:repeat(2,minmax(120px,1fr))}.action-item{grid-template-columns:1fr}.action-cta{text-align:left;min-width:0}}
@media(max-width:575.98px){.action-summary{grid-template-columns:1fr 1fr}.action-hero{align-items:flex-start}.action-hero .btn{display:none}.action-item-main{align-items:flex-start}}
</style>

<div class="action-hero">
  <div class="d-flex align-items-center gap-3 min-w-0">
    <div class="action-hero-icon"><i class="bi bi-lightning-charge-fill"></i></div>
    <div class="min-w-0">
      <h1 class="page-title mb-1">Action Center</h1>
      <div class="page-subtitle">One queue for every delivery, request, or service ticket that currently needs your account's attention.</div>
    </div>
  </div>
  <a href="home.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-grid-1x2"></i> Main Dashboard</a>
</div>

<div class="action-summary">
  <a href="action_center.php" class="action-summary-card text-decoration-none">
    <small>All Actions</small><strong><?= (int)$summary['total'] ?></strong>
  </a>
  <a href="action_center.php?module=delivery" class="action-summary-card text-decoration-none">
    <small>Delivery</small><strong><?= (int)$summary['delivery'] ?></strong>
  </a>
  <a href="action_center.php?module=request" class="action-summary-card text-decoration-none">
    <small>Requests</small><strong><?= (int)$summary['request'] ?></strong>
  </a>
  <a href="action_center.php?module=service" class="action-summary-card text-decoration-none">
    <small>Services</small><strong><?= (int)$summary['service'] ?></strong>
  </a>
</div>

<form method="GET" class="action-filter">
  <div class="row g-2 align-items-end">
    <div class="col-lg-4">
      <label class="form-label small fw-semibold">Search action queue</label>
      <input type="search" class="form-control form-control-sm" name="q" value="<?= htmlspecialchars($search, ENT_QUOTES) ?>" placeholder="Ticket no., item, subject, route, or action">
    </div>
    <div class="col-sm-4 col-lg-3">
      <label class="form-label small fw-semibold">Workspace</label>
      <select class="form-select form-select-sm" name="module">
        <?php foreach (['all' => 'All workspaces', 'delivery' => 'Delivery', 'request' => 'Requests', 'service' => 'Services'] as $value => $label): ?>
          <option value="<?= $value ?>" <?= $moduleFilter === $value ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-sm-4 col-lg-3">
      <label class="form-label small fw-semibold">Priority</label>
      <select class="form-select form-select-sm" name="priority">
        <?php foreach (['all' => 'All priorities', 'urgent' => 'Urgent', 'high' => 'High', 'normal' => 'Normal', 'low' => 'Low'] as $value => $label): ?>
          <option value="<?= $value ?>" <?= $priorityFilter === $value ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-sm-4 col-lg-2 d-grid">
      <button class="btn btn-primary btn-sm"><i class="bi bi-funnel"></i> Apply</button>
    </div>
  </div>
</form>

<?php if (empty($items)): ?>
  <div class="card p-4 text-center">
    <div class="empty-state py-4">
      <i class="bi bi-check2-circle text-success"></i>
      <h3>No actions waiting</h3>
      <p>Your current filters have no delivery, request, or service ticket requiring action.</p>
      <?php if ($moduleFilter !== 'all' || $priorityFilter !== 'all' || $search !== ''): ?><a href="action_center.php" class="btn btn-outline-primary btn-sm">Clear Filters</a><?php endif; ?>
    </div>
  </div>
<?php else: ?>
  <div class="d-flex justify-content-between align-items-center mb-2">
    <div class="small text-muted"><strong><?= count($items) ?></strong> action<?= count($items) === 1 ? '' : 's' ?> shown</div>
    <?php if ((int)$summary['urgent'] > 0): ?><span class="badge bg-danger-subtle text-danger-emphasis border"><i class="bi bi-exclamation-triangle"></i> <?= (int)$summary['urgent'] ?> urgent</span><?php endif; ?>
  </div>
  <div class="action-list">
    <?php foreach ($items as $item):
      $module = (string)$item['module'];
      $icon = $module === 'delivery' ? 'bi-truck' : ($module === 'service' ? 'bi-tools' : 'bi-inbox');
      $priority = strtolower((string)$item['priority']);
      $priorityClass = work_ticket_priority_class($priority);
    ?>
      <div class="action-item">
        <div class="action-item-main">
          <div class="action-module-icon <?= htmlspecialchars($module) ?>"><i class="bi <?= $icon ?>"></i></div>
          <div class="min-w-0">
            <div class="action-ticket"><?= htmlspecialchars($item['module_label']) ?> · <?= htmlspecialchars($item['ticket_no']) ?></div>
            <div class="action-title" title="<?= htmlspecialchars($item['title'], ENT_QUOTES) ?>"><?= htmlspecialchars($item['title']) ?></div>
            <div class="action-meta">
              <span><i class="bi bi-arrow-left-right"></i> <?= htmlspecialchars($item['route']) ?></span>
              <span class="badge <?= htmlspecialchars($item['status_class']) ?>"><?= htmlspecialchars($item['status_label']) ?></span>
              <span class="badge <?= htmlspecialchars($priorityClass) ?>"><?= htmlspecialchars(work_ticket_priority_label($priority)) ?></span>
            </div>
          </div>
        </div>
        <div class="action-cta">
          <a href="<?= htmlspecialchars($item['action']['url'], ENT_QUOTES) ?>" class="btn btn-<?= htmlspecialchars($item['action']['tone']) ?> btn-sm">
            <i class="bi <?= htmlspecialchars($item['action']['icon']) ?>"></i> <?= htmlspecialchars($item['action']['label']) ?>
          </a>
          <div class="action-age"><i class="bi bi-clock"></i> Waiting <?= htmlspecialchars(operations_age_label((string)($item['updated_at'] ?: $item['created_at']))) ?></div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
