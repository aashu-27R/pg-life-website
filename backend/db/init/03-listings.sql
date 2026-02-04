CREATE SCHEMA IF NOT EXISTS listings;

CREATE TABLE IF NOT EXISTS listings.properties (
  id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
  name TEXT NOT NULL,
  address TEXT NOT NULL,
  city TEXT NOT NULL,
  rent INTEGER NOT NULL,
  gender TEXT NOT NULL CHECK (gender IN ('male', 'female', 'any')),
  description TEXT,
  search_vector tsvector GENERATED ALWAYS AS (
    to_tsvector('english', coalesce(name, '') || ' ' || coalesce(address, '') || ' ' || coalesce(description, ''))
  ) STORED,
  created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW(),
  updated_at TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_properties_city ON listings.properties (city);
CREATE INDEX IF NOT EXISTS idx_properties_rent ON listings.properties (rent);
CREATE INDEX IF NOT EXISTS idx_properties_gender ON listings.properties (gender);
CREATE INDEX IF NOT EXISTS idx_properties_search ON listings.properties USING GIN (search_vector);
