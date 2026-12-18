-- Data contoh (dummy) PostgreSQL (Supabase) untuk simulasi prototype myUMM Parent

INSERT INTO guardians (id, nama, no_hp) VALUES
  (1, 'Bu Ratna (Contoh)', '0812-0000-0000')
ON CONFLICT (id) DO UPDATE SET nama = EXCLUDED.nama, no_hp = EXCLUDED.no_hp;

INSERT INTO students (id, guardian_id, nim, nama, prodi, semester_aktif) VALUES
  (1, 1, '202410370311000', 'Andi Pratama (Contoh)', 'Teknik Informatika', 'Semester Ganjil 2026/2027')
ON CONFLICT (id) DO UPDATE SET nama = EXCLUDED.nama, semester_aktif = EXCLUDED.semester_aktif;

INSERT INTO bills (id, student_id, jenis, semester, nominal, status, due_date, is_primary) VALUES
  (1, 1, 'SPP / UKT Semester Ganjil', 'Semester Ganjil 2026/2027', 4500000, 'belum_dibayar', '2026-09-30', 1),
  (2, 1, 'Biaya Praktikum Laboratorium', 'Semester Ganjil 2026/2027', 750000, 'belum_dibayar', '2026-10-15', 0),
  (3, 1, 'SPP / UKT Semester Genap', 'Semester Genap 2025/2026', 4500000, 'lunas', '2026-03-30', 0)
ON CONFLICT (id) DO UPDATE SET
  jenis = EXCLUDED.jenis,
  semester = EXCLUDED.semester,
  nominal = EXCLUDED.nominal,
  status = EXCLUDED.status,
  due_date = EXCLUDED.due_date,
  is_primary = EXCLUDED.is_primary;

SELECT setval(pg_get_serial_sequence('guardians', 'id'), COALESCE((SELECT MAX(id) FROM guardians), 1));
SELECT setval(pg_get_serial_sequence('students', 'id'), COALESCE((SELECT MAX(id) FROM students), 1));
SELECT setval(pg_get_serial_sequence('bills', 'id'), COALESCE((SELECT MAX(id) FROM bills), 1));
