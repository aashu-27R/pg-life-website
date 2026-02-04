CREATE SCHEMA IF NOT EXISTS bookings;

CREATE TABLE IF NOT EXISTS bookings.bookings (
  id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
  auth_user_id UUID NOT NULL,
  property_id UUID NOT NULL,
  status TEXT NOT NULL CHECK (status IN ('pending', 'confirmed', 'cancelled')),
  move_in_date DATE NOT NULL,
  created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW(),
  updated_at TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_bookings_auth_user_id ON bookings.bookings (auth_user_id);
CREATE INDEX IF NOT EXISTS idx_bookings_property_id ON bookings.bookings (property_id);
CREATE INDEX IF NOT EXISTS idx_bookings_status ON bookings.bookings (status);
