-- Jalankan sekali di Supabase > SQL Editor, pada project BARU khusus aplikasi ini.
-- Tidak membuat akun apa pun: admin pertama diambil dari ADMIN_USERNAME dan ADMIN_PASSWORD di Vercel.
CREATE TABLE IF NOT EXISTS users (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    username VARCHAR(255) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'bendahara',
    remember_token VARCHAR(100),
    created_at TIMESTAMP, updated_at TIMESTAMP
);
CREATE TABLE IF NOT EXISTS categories (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    type VARCHAR(50) NOT NULL,
    description VARCHAR(255),
    created_at TIMESTAMP, updated_at TIMESTAMP
);
CREATE TABLE IF NOT EXISTS budgets (
    id BIGSERIAL PRIMARY KEY,
    category_id BIGINT NOT NULL REFERENCES categories(id) ON DELETE CASCADE,
    year INTEGER NOT NULL,
    allocated_amount NUMERIC(15, 2) NOT NULL,
    notes TEXT,
    created_at TIMESTAMP, updated_at TIMESTAMP
);
CREATE TABLE IF NOT EXISTS transactions (
    id BIGSERIAL PRIMARY KEY,
    user_id BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    category_id BIGINT NOT NULL REFERENCES categories(id) ON DELETE CASCADE,
    type VARCHAR(50) NOT NULL,
    amount NUMERIC(15, 2) NOT NULL,
    transaction_date DATE NOT NULL,
    description VARCHAR(255) NOT NULL,
    created_at TIMESTAMP, updated_at TIMESTAMP
);
CREATE INDEX IF NOT EXISTS transactions_date_idx ON transactions (transaction_date);
CREATE TABLE IF NOT EXISTS financial_uploads (
    id BIGSERIAL PRIMARY KEY,
    user_id BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    file_name VARCHAR(255) NOT NULL,
    file_type VARCHAR(30) NOT NULL DEFAULT 'CSV',
    total_rows INTEGER NOT NULL DEFAULT 0,
    total_pemasukan NUMERIC(15, 2) NOT NULL DEFAULT 0,
    total_pengeluaran NUMERIC(15, 2) NOT NULL DEFAULT 0,
    rows_json TEXT,
    imported_to_transactions BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP, updated_at TIMESTAMP
);

-- Tutup akses lewat API publik Supabase; aplikasi terhubung langsung sebagai pemilik tabel.
ALTER TABLE users ENABLE ROW LEVEL SECURITY;
ALTER TABLE categories ENABLE ROW LEVEL SECURITY;
ALTER TABLE budgets ENABLE ROW LEVEL SECURITY;
ALTER TABLE transactions ENABLE ROW LEVEL SECURITY;
ALTER TABLE financial_uploads ENABLE ROW LEVEL SECURITY;

INSERT INTO categories (name, type)
SELECT * FROM (VALUES
    ('Iuran', 'pemasukan'), ('Donasi', 'pemasukan'), ('Usaha', 'pemasukan'),
    ('Listrik dan internet', 'pengeluaran'), ('Honor', 'pengeluaran'),
    ('Perlengkapan', 'pengeluaran'), ('Kegiatan', 'pengeluaran')
) AS bawaan (name, type)
WHERE NOT EXISTS (SELECT 1 FROM categories);
