<?php
/* Expected: $feedbackEntityType, $feedbackEntityId, $feedbackSummary, $feedbackCurrent, $feedbackCanSubmit */
$feedbackCount = (int)($feedbackSummary['count'] ?? 0);
$feedbackAverage = (float)($feedbackSummary['average'] ?? 0);
?>
<div class="card mb-3" id="ticket-feedback"><div class="card-body p-4">
  <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div><h2 class="h5 fw-bold mb-1"><i class="bi bi-star-fill text-warning"></i> Closure Feedback</h2><div class="text-muted small">Measure the requester experience after the ticket is completed.</div></div>
    <?php if ($feedbackCount > 0): ?><span class="badge bg-warning-subtle text-warning-emphasis border px-3 py-2"><?= number_format($feedbackAverage, 1) ?>/5 · <?= $feedbackCount ?> response<?= $feedbackCount===1?'':'s' ?></span><?php endif; ?>
  </div>
  <?php if ($feedbackCount > 0): ?>
    <div class="row g-2 mb-3">
      <?php for($star=5;$star>=1;$star--): $count=(int)($feedbackSummary['distribution'][$star]??0); $pct=$feedbackCount>0?(int)round(($count/$feedbackCount)*100):0; ?>
      <div class="col-12"><div class="d-flex align-items-center gap-2 small"><span style="width:48px"><?=$star?> star</span><div class="progress flex-grow-1" style="height:7px"><div class="progress-bar bg-warning" style="width:<?=$pct?>%"></div></div><strong style="width:24px;text-align:right"><?=$count?></strong></div></div>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
  <?php if ($feedbackCanSubmit): ?>
    <form method="post" action="ticket_feedback.php">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES) ?>">
      <input type="hidden" name="entity_type" value="<?= htmlspecialchars($feedbackEntityType) ?>">
      <input type="hidden" name="entity_id" value="<?= (int)$feedbackEntityId ?>">
      <div class="mb-3"><label class="form-label fw-semibold"><?= $feedbackCurrent ? 'Update your rating' : 'Rate this completed ticket' ?></label><div class="d-flex flex-wrap gap-2">
        <?php for($star=1;$star<=5;$star++): ?><label class="btn btn-outline-warning"><input class="form-check-input me-1" type="radio" name="rating" value="<?=$star?>" <?= (int)($feedbackCurrent['rating']??0)===$star?'checked':'' ?> required> <?=$star?> <i class="bi bi-star-fill"></i></label><?php endfor; ?>
      </div></div>
      <div class="mb-3"><label class="form-label">Comments <span class="text-muted small">optional</span></label><textarea class="form-control" name="comments" rows="3" maxlength="1000" placeholder="What went well, and what should improve?"><?= htmlspecialchars((string)($feedbackCurrent['comments']??'')) ?></textarea></div>
      <button class="btn btn-warning"><i class="bi bi-send-check"></i> Save Feedback</button>
    </form>
  <?php elseif ($feedbackCount === 0): ?><div class="text-muted small">No feedback has been submitted yet.</div><?php endif; ?>
  <?php if ((is_admin() || auth_has_global_scope()) && $feedbackCount > 0): ?><hr><div class="vstack gap-2"><?php foreach(array_slice($feedbackSummary['entries'],0,5) as $entry): $reviewer=trim((string)($entry['full_name']??''))?:($entry['username']??'User'); ?><div class="border rounded p-2 small"><strong><?=htmlspecialchars($reviewer)?></strong> · <span class="text-warning"><?=str_repeat('★',(int)$entry['rating'])?></span><div class="text-muted"><?=htmlspecialchars((string)($entry['comments']?:'No written comment.'))?></div></div><?php endforeach;?></div><?php endif; ?>
</div></div>
