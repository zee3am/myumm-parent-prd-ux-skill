-- Skema database PostgreSQL (Supabase) untuk prototype myUMM Parent (Data Contoh / Simulasi)

CREATE TABLE IF NOT EXISTS guardians (
  id SERIAL PRIMARY KEY,
  nama VARCHAR(120) NOT NULL,
  no_hp VARCHAR(30) NOT NULL
);

CREATE TABLE IF NOT EXISTS students (
  id SERIAL PRIMARY KEY,
  guardian_id INT NOT NULL REFERENCES guardians(id) ON DELETE CASCADE,
  nim VARCHAR(30) NOT NULL,
  nama VARCHAR(120) NOT NULL,
  prodi VARCHAR(120) NOT NULL,
  semester_aktif VARCHAR(80) NOT NULL
);

CREATE TABLE IF NOT EXISTS bills (
  id SERIAL PRIMARY KEY,
  student_id INT NOT NULL REFERENCES students(id) ON DELETE CASCADE,
  jenis VARCHAR(150) NOT NULL,
  semester VARCHAR(80) NOT NULL,
  nominal INT NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'belum_dibayar' CHECK (status IN ('belum_dibayar', 'lunas')),
  due_date DATE NOT NULL,
  is_primary SMALLINT NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS payments (
  id SERIAL PRIMARY KEY,
  bill_id INT NOT NULL REFERENCES bills(id) ON DELETE CASCADE,
  status VARCHAR(20) NOT NULL CHECK (status IN ('sukses', 'gagal')),
  ref_code VARCHAR(50) NOT NULL,
  paid_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS notifications (
  id SERIAL PRIMARY KEY,
  guardian_id INT NOT NULL REFERENCES guardians(id) ON DELETE CASCADE,
  bill_id INT NOT NULL REFERENCES bills(id) ON DELETE CASCADE,
  pesan VARCHAR(255) NOT NULL,
  created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);
