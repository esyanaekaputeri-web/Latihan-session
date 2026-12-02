-- Tantangan: hitungan login per user di database (bukan cookie).
-- Jalankan setelah rbac/database.sql.
USE latihan_session;
ALTER TABLE users ADD COLUMN login_count INT NOT NULL DEFAULT 0;

-- Tambahkan di rbac/login.php, setelah password_verify() berhasil:
--   $pdo->prepare('UPDATE users SET login_count = login_count + 1 WHERE id = ?')
--       ->execute([$u['id']]);
--   $stmt = $pdo->prepare('SELECT login_count FROM users WHERE id = ?');
--   $stmt->execute([$u['id']]);
--   $_SESSION['login_count'] = (int)$stmt->fetchColumn();
