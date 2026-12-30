CREATE DATABASE IF NOT EXISTS tanicost CHARACTER SET utf8mb4;
USE tanicost;

CREATE TABLE biaya_operasional (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE NOT NULL,
    kategori VARCHAR(30) NOT NULL,
    uraian VARCHAR(100) NOT NULL,
    nominal BIGINT UNSIGNED NOT NULL CHECK (nominal > 0)
) ENGINE=InnoDB;

INSERT INTO biaya_operasional (tanggal,kategori,uraian,nominal) VALUES
('2026-12-10','Benih','Benih padi Ciherang 10 kg',150000),
('2026-12-12','Sewa alat','Sewa traktor satu hari',450000),
('2026-12-15','Tenaga kerja','Upah tanam tiga pekerja',300000),
('2026-12-23','Pupuk','Pupuk organik 2 karung',120000);
