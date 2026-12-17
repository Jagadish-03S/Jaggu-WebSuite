-- Jaggu WebSuite - Supabase PostgreSQL Schema
-- Execute this script in the Supabase SQL Editor.

CREATE EXTENSION IF NOT EXISTS "pgcrypto";

CREATE TABLE IF NOT EXISTS public.student_registrations (
    id UUID PRIMARY KEY DEFAULT gen_random_uuid(),
    registration_number TEXT NOT NULL UNIQUE,
    full_name TEXT NOT NULL,
    date_of_birth DATE NOT NULL,
    gender TEXT NOT NULL CHECK (gender IN ('Male', 'Female', 'Other')),
    email TEXT NOT NULL,
    mobile VARCHAR(15) NOT NULL,
    address TEXT NOT NULL,
    state TEXT NOT NULL,
    district TEXT NOT NULL,
    pin_code CHAR(6) NOT NULL,
    qualification TEXT NOT NULL,
    college_name TEXT NOT NULL,
    course TEXT NOT NULL,
    branch TEXT NOT NULL,
    semester TEXT NOT NULL,
    admission_year SMALLINT NOT NULL,
    registration_date DATE NOT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

-- Enable Row Level Security (RLS)
ALTER TABLE public.student_registrations ENABLE ROW LEVEL SECURITY;

-- Grant INSERT-only table privilege to anon, and SELECT to authenticated admin users
GRANT USAGE ON SCHEMA public TO anon, authenticated;
GRANT INSERT ON TABLE public.student_registrations TO anon, authenticated;
GRANT SELECT ON TABLE public.student_registrations TO authenticated;

DROP POLICY IF EXISTS "Allow public registration insert" ON public.student_registrations;
CREATE POLICY "Allow public registration insert"
ON public.student_registrations
FOR INSERT
TO anon, authenticated
WITH CHECK (true);

DROP POLICY IF EXISTS "Allow authenticated admin select" ON public.student_registrations;
CREATE POLICY "Allow authenticated admin select"
ON public.student_registrations
FOR SELECT
TO authenticated
USING (true);
