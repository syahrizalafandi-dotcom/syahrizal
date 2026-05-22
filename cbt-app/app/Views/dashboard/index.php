<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dashboard CBT</title></head>
<body>
  <h1>Dashboard CBT</h1>
  <p>Selamat datang, <?= htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($roleCode, ENT_QUOTES, 'UTF-8') ?>)</p>
  <form method="post" action="/logout">
    <input type="hidden" name="<?= htmlspecialchars(Core\Csrf::tokenName(), ENT_QUOTES, 'UTF-8') ?>" value="<?= htmlspecialchars(Core\Csrf::generate(), ENT_QUOTES, 'UTF-8') ?>">
    <button type="submit">Logout</button>
  </form>
</body>
</html>
