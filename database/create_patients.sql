-- Run in Supabase SQL Editor for project ulcmjbzuqqxkqfcxnmqp.
-- This checks the SQL Editor connection, NOT the Vercel application connection.
SELECT current_database() AS database, current_user AS role, version() AS server_version;

BEGIN;
-- Fail safely if this table already exists; inspect it rather than replacing it.
CREATE TABLE public.patients (
    id bigserial PRIMARY KEY,
    kode varchar(40) NOT NULL UNIQUE,
    usia smallint NOT NULL CHECK (usia BETWEEN 0 AND 130),
    riwayat varchar(255) NOT NULL,
    egfr double precision NULL CHECK (egfr IS NULL OR (egfr >= 0 AND egfr <= 1000000)),
    tanggal_egfr date NULL,
    acr double precision NULL CHECK (acr IS NULL OR (acr >= 0 AND acr <= 1000000)),
    tanggal_acr date NULL,
    ada_riwayat_sebelumnya boolean NOT NULL DEFAULT false,
    created_at timestamp(0) without time zone NULL,
    updated_at timestamp(0) without time zone NULL
);
ALTER TABLE public.patients ENABLE ROW LEVEL SECURITY;
REVOKE ALL ON TABLE public.patients FROM PUBLIC, anon, authenticated;
REVOKE ALL ON SEQUENCE public.patients_id_seq FROM PUBLIC, anon, authenticated;

INSERT INTO public.patients (kode, usia, riwayat, egfr, tanggal_egfr, acr, tanggal_acr, ada_riwayat_sebelumnya, created_at, updated_at)
VALUES
    ('DEMO-001', 58, 'Diabetes melitus · Hipertensi', 52, '2026-11-10', 85, '2026-11-10', false, NOW(), NOW()),
    ('DEMO-002', 46, 'Diabetes melitus', 92, '2026-11-11', NULL, NULL, false, NOW(), NOW()),
    ('DEMO-003', 63, 'Hipertensi', 68, '2026-11-12', 18, '2026-11-12', false, NOW(), NOW())
ON CONFLICT (kode) DO NOTHING;
COMMIT;

SELECT c.relname, c.relrowsecurity,
       has_table_privilege('anon', 'public.patients', 'SELECT') AS anon_can_select,
       has_table_privilege('authenticated', 'public.patients', 'SELECT') AS authenticated_can_select
FROM pg_class c
JOIN pg_namespace n ON n.oid = c.relnamespace
WHERE n.nspname = 'public' AND c.relname = 'patients';
-- Alternative to the Laravel migrations, not an additional step.
-- If run manually, reconcile Laravel migration history before running migrations.
-- Only synthetic demo rows are seeded. No browser/API role is granted access.
