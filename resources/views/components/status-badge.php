<?php
$classes = [
    'present' => 'badge bg-success',
    'absent' => 'badge bg-danger',
    'permission' => 'badge bg-warning text-dark',
];
$class = $classes[$status] ?? 'badge bg-secondary';
?>
<span class="<?= $class ?>"><?= ucfirst($status) ?></span>