-- Index untuk mempercepat query (jalankan sekali di phpMyAdmin)
-- Jika sebuah index sudah ada, MySQL akan menampilkan error 'Duplicate key name' - abaikan saja.
CREATE INDEX idx_pesanan_pengirim ON pesanan (id_pengirim);
CREATE INDEX idx_pesanan_penerima ON pesanan (id_penerima);
CREATE INDEX idx_pesanan_resi     ON pesanan (resi);
CREATE INDEX idx_pesanan_status   ON pesanan (status);
