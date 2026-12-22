<?php if (isset($notify)): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <strong>MENSAJE: </strong> <?= htmlspecialchars((string) $notify); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
<?php endif; ?>