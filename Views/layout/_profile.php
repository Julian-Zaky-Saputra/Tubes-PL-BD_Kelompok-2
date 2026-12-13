<?php /** Dropdown profil sederhana: nama, role/jabatan, logout. Butuh $user dan $csrf. */ ?>
<details class="profile">
  <summary>
    <span class="avatar" aria-hidden="true"><?= e(strtoupper(substr($user['nama'], 0, 1))) ?></span>
    <span class="pname"><?= e($user['nama']) ?></span>
  </summary>
  <div class="pmenu">
    <strong><?= e($user['nama']) ?></strong>
    <span class="muted"><?= e(ucfirst($user['role'])) ?> · <?= e($user['jabatan']) ?></span>
    <form method="post" action="<?= url('login', ['action' => 'logout']) ?>">
      <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
      <button class="btn ghost sm block" type="submit">Logout</button>
    </form>
  </div>
</details>
