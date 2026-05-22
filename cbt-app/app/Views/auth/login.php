<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login CBT</title></head>
<body>
  <h1>Login CBT</h1>
  <form method="post" action="/login">
    <input type="hidden" name="<?= htmlspecialchars($csrfName, ENT_QUOTES, 'UTF-8') ?>" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <label>Username <input type="text" name="username" required></label><br>
    <label>Password <input type="password" name="password" required></label><br>
    <button type="submit">Masuk</button>
  </form>
</body>
</html>
