<?php
// Flash message set by the admin actions (stored in the session, shown once).
if (isset($_SESSION['message'])) :
    $is_error = stripos($_SESSION['message'], 'not') !== false;
?>
    <div class="alert <?= $is_error ? 'alert-danger' : 'alert-success' ?> alert-dismissible fade show" role="alert">
        <?= e($_SESSION['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php
    unset($_SESSION['message']);
endif;
