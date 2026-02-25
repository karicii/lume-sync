<?php
/**
 * Reusable toast partial — include in any layout.
 * Expects $success and $error variables to be optionally set.
 */
$_toastSuccess = $success ?? null;
$_toastError   = $error   ?? null;
?>
<?php if ($_toastSuccess): ?>
    <div class="toast" style="background:rgba(16,185,129,0.15);border:1px solid rgba(16,185,129,0.3);color:#34d399;" id="toast-msg">✓ <?= h($_toastSuccess) ?></div>
<?php elseif ($_toastError): ?>
    <div class="toast" style="background:rgba(239,68,68,0.15);border:1px solid rgba(239,68,68,0.3);color:#f87171;" id="toast-msg">✕ <?= h($_toastError) ?></div>
<?php endif; ?>
