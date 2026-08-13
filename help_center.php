<?php
require_once 'includes/auth.php';
require_once 'db.php';
require_login();
$pageTitle = 'Help & User Guide';
require_once 'includes/header.php';
?>
<div class="page-hero">
  <div class="page-hero-copy"><div class="page-hero-icon"><i class="bi bi-question-circle-fill"></i></div><div><h1 class="page-title">Help &amp; User Guide</h1><div class="page-subtitle">Quick workflow references for daily ArgentSphere operations.</div></div></div>
  <div class="page-hero-actions"><a href="directory.php?scope=admin" class="btn btn-outline-primary"><i class="bi bi-gear"></i> Contact MIS</a></div>
</div>
<div class="help-grid">
  <section class="help-card"><span class="help-icon delivery"><i class="bi bi-truck"></i></span><h2>Delivery Workflow</h2><p>Create the route and item record, assign the available delivery method, record every receiving handover, and close only after the final receiver confirms receipt.</p><a href="dashboard.php">Open Delivery Workspace <i class="bi bi-arrow-right"></i></a></section>
  <section class="help-card"><span class="help-icon hub"><i class="bi bi-building"></i></span><h2>Branch Hub Pickup</h2><p>The hub confirms drop-off first. Each destination branch collects only its assigned ticket and records the pickup staff separately.</p><a href="hub_operations.php">Open Hub Operations <i class="bi bi-arrow-right"></i></a></section>
  <section class="help-card"><span class="help-icon request"><i class="bi bi-inbox"></i></span><h2>Requests &amp; Services</h2><p>Track pending review, acknowledgment, active work, requester follow-up, and completion from one role-scoped queue.</p><a href="my_work.php">Open My Work Queue <i class="bi bi-arrow-right"></i></a></section>
  <section class="help-card"><span class="help-icon chat"><i class="bi bi-chat-square-text"></i></span><h2>Chat &amp; Ticket Links</h2><p>Use Insert Ticket in the composer to attach an accessible ticket card. Recipients can open the exact delivery, request, or service record directly from the message.</p><a href="chat.php">Open Internal Chat <i class="bi bi-arrow-right"></i></a></section>
  <section class="help-card"><span class="help-icon sla"><i class="bi bi-stopwatch"></i></span><h2>SLA &amp; Action Center</h2><p>Use Action Center for items waiting on your account and SLA &amp; Performance for response or resolution deadlines.</p><a href="action_center.php">Open Action Center <i class="bi bi-arrow-right"></i></a></section>
  <section class="help-card"><span class="help-icon records"><i class="bi bi-search"></i></span><h2>Search &amp; Records</h2><p>Universal Search finds active and closed tickets across workspaces. Records Center separates completed and archived records.</p><a href="unified_search.php">Search All Tickets <i class="bi bi-arrow-right"></i></a></section>
  <section class="help-card"><span class="help-icon productivity"><i class="bi bi-lightning-charge"></i></span><h2>Productivity Suite</h2><p>Use bulk ticket actions, recurring Request or Service schedules, ticket feedback, @mentions, and Excel/PDF operational reports.</p><a href="recurring_tickets.php">Open Productivity Tools <i class="bi bi-arrow-right"></i></a></section>
</div>

<div class="card p-4 mt-3 workflow-guide-card">
  <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div><h2 class="h5 mb-1"><i class="bi bi-diagram-3-fill text-primary"></i> Ticket Workflow Reference</h2><p class="text-muted small mb-0">Use these approved paths so status changes remain consistent, auditable, and easy to report.</p></div>
    <a href="action_center.php" class="btn btn-sm btn-outline-primary"><i class="bi bi-lightning-charge"></i> Open My Required Actions</a>
  </div>
  <div class="workflow-guide-grid">
    <section>
      <h3><i class="bi bi-truck"></i> Standard Delivery</h3>
      <div class="workflow-path"><span>Pending Dispatch</span><i class="bi bi-arrow-right"></i><span>In Transit</span><i class="bi bi-arrow-right"></i><span>Received / Complete</span></div>
      <p>The sender dispatches. The recorded destination confirms final receipt.</p>
    </section>
    <section>
      <h3><i class="bi bi-signpost-split"></i> Three-Way Delivery</h3>
      <div class="workflow-path"><span>Pending</span><i class="bi bi-arrow-right"></i><span>In Transit</span><i class="bi bi-arrow-right"></i><span>Receiving Team Confirmed</span><i class="bi bi-arrow-right"></i><span>For Final Delivery</span><i class="bi bi-arrow-right"></i><span>Received</span></div>
      <p>The intermediary records the first handover and forwarding before the final destination closes the delivery.</p>
    </section>
    <section>
      <h3><i class="bi bi-building"></i> Branch Hub Delivery</h3>
      <div class="workflow-path"><span>Pending</span><i class="bi bi-arrow-right"></i><span>In Transit to Hub</span><i class="bi bi-arrow-right"></i><span>Ready for Hub Pickup</span><i class="bi bi-arrow-right"></i><span>Picked Up / Complete</span></div>
      <p>The hub confirms drop-off. The assigned destination branch records pickup.</p>
    </section>
    <section class="rejection-flow">
      <h3><i class="bi bi-x-octagon-fill"></i> Delivery Rejection</h3>
      <div class="workflow-path"><span>Before Dispatch</span><i class="bi bi-arrow-right"></i><span>Rejected</span></div>
      <div class="workflow-path mt-2"><span>After Dispatch</span><i class="bi bi-arrow-right"></i><span>Rejected / Returning</span><i class="bi bi-arrow-right"></i><span>Return Completed</span></div>
      <p>A reason is mandatory. The sender, destination, hub/intermediary, and MIS receive an immediate in-app notification; configured email copies are queued automatically.</p>
    </section>
    <section>
      <h3><i class="bi bi-inbox"></i> Request / Service</h3>
      <div class="workflow-path"><span>Pending Review</span><i class="bi bi-arrow-right"></i><span>Acknowledged</span><i class="bi bi-arrow-right"></i><span>In Progress</span><i class="bi bi-arrow-right"></i><span>Completed</span></div>
      <div class="workflow-path mt-2"><span>In Progress</span><i class="bi bi-arrow-right-left"></i><span>Waiting for Requester</span></div>
      <p>The target department owns progress updates. Waiting for Requester pauses the SLA until work resumes.</p>
    </section>
    <section class="rejection-flow">
      <h3><i class="bi bi-slash-circle"></i> Request / Service Rejection</h3>
      <div class="workflow-path"><span>Any Active Stage</span><i class="bi bi-arrow-right"></i><span>Rejected</span></div>
      <p>Only the responsible target department or an authorized MIS administrator can reject. Rejection is separate from cancellation and stores the reason, actor, and timestamp.</p>
    </section>
  </div>
  <div class="alert alert-light border mt-3 mb-0 small"><strong>Control rules:</strong> completed, cancelled, rejected, and returned tickets are terminal; archived tickets cannot be changed; rejection and closure notes are mandatory; simultaneous updates are blocked by row locking or status checks.</div>
</div>

<div class="card p-4 mt-3">
  <h2 class="h5"><i class="bi bi-display"></i> Display and Navigation Tips</h2>
  <p class="text-muted mb-2">Use the three-line button in the top bar to hide or restore the desktop sidebar. ArgentSphere remembers the setting on that browser.</p>
  <p class="text-muted mb-0">On smaller screens, tables automatically change to stacked record cards when practical; wide operational tables remain horizontally scrollable with visible headers.</p>
</div>
<style>
.help-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,300px),1fr));gap:1rem}.help-card{background:#fff;border:1px solid #e3eaf3;border-radius:18px;padding:1.15rem;box-shadow:0 2px 9px rgba(15,23,42,.04)}.help-card h2{font-size:1rem;margin:.85rem 0 .4rem}.help-card p{font-size:.8rem;color:#64748b;line-height:1.55}.help-card a{font-size:.78rem;font-weight:750;text-decoration:none}.help-icon{width:44px;height:44px;border-radius:13px;display:grid;place-items:center;font-size:1.15rem}.help-icon.delivery{background:#e0f2fe;color:#0284c7}.help-icon.hub{background:#e8f0ff;color:#2563eb}.help-icon.request{background:#eef2ff;color:#4f46e5}.help-icon.chat{background:#e9f9ef;color:#15803d}.help-icon.sla{background:#fff2df;color:#c2670c}.help-icon.records{background:#eef1f5;color:#475569}.help-icon.productivity{background:#fff7d6;color:#9a6700}
.workflow-guide-card{border:1px solid #dbe5f0}.workflow-guide-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,360px),1fr));gap:.85rem}.workflow-guide-grid section{border:1px solid #e5eaf1;border-radius:14px;padding:1rem;background:#f8fafc}.workflow-guide-grid section.rejection-flow{background:#fff7f7;border-color:#fecaca}.workflow-guide-grid h3{font-size:.88rem;font-weight:800;margin:0 0 .65rem;color:#172033}.workflow-guide-grid p{font-size:.75rem;color:#64748b;line-height:1.5;margin:.7rem 0 0}.workflow-path{display:flex;align-items:center;flex-wrap:wrap;gap:.35rem}.workflow-path span{font-size:.68rem;font-weight:750;padding:.35rem .5rem;border-radius:999px;background:#fff;border:1px solid #dce4ee;color:#334155}.rejection-flow .workflow-path span{border-color:#fecaca;color:#991b1b}.workflow-path i{font-size:.65rem;color:#94a3b8}
</style>
<?php require_once 'includes/footer.php'; ?>
