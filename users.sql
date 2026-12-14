CREATE TABLE IF NOT EXISTS users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role VARCHAR(30) NOT NULL,      -- = nama folder: admin_hubreg, penjual, planner, dst.
  id_ref INT NULL                 -- id_pelanggan milik akun ini (dipakai role penjual sbg id_pengirim)
);
