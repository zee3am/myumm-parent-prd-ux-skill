-- Data contoh (dummy) untuk simulasi prototype myUMM Parent

INSERT INTO guardians (id, nama, no_hp) VALUES
  (1, 'Bu Ratna (Contoh)', '0812-0000-0000')
ON DUPLICATE KEY UPDATE nama = VALUES(nama), no_hp = VALUES(no_hp);

INSERT INTO students (id, guardian_id, nim, nama, prodi, semester_aktif) VALUES
  (1, 1, '202410370311000', 'Andi Pratama (Contoh)', 'Teknik Informatika', 'Semester Ganjil 2026/2027')
ON DUPLICATE KEY UPDATE nama = VALUES(nama), semester_aktif = VALUES(semester_aktif);

INSERT INTO bills (id, student_id, jenis, semester, nominal, status, due_date, is_primary) VALUES
  (1, 1, 'SPP / UKT Semester Ganjil', 'Semester Ganjil 2026/2027', 4500000, 'belum_dibayar', '2026-09-30', 1),
  (2, 1, 'Biaya Praktikum Laboratorium', 'Semester Ganjil 2026/2027', 750000, 'belum_dibayar', '2026-10-15', 0),
  (3, 1, 'SPP / UKT Semester Genap', 'Semester Genap 2025/2026', 4500000, 'lunas', '2026-03-30', 0)
ON DUPLICATE KEY UPDATE
  jenis = VALUES(jenis),
  semester = VALUES(semester),
  nominal = VALUES(nominal),
  status = VALUES(status),
  due_date = VALUES(due_date),
  is_primary = VALUES(is_primary);
