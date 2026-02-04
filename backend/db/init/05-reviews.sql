CREATE SCHEMA IF NOT EXISTS reviews;

CREATE TABLE IF NOT EXISTS reviews.reviews (
  id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
  auth_user_id UUID NOT NULL,
  property_id UUID NOT NULL,
  rating INTEGER NOT NULL CHECK (rating BETWEEN 1 AND 5),
  comment TEXT,
  created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW(),
  UNIQUE (auth_user_id, property_id)
);

CREATE INDEX IF NOT EXISTS idx_reviews_property_id ON reviews.reviews (property_id);
CREATE INDEX IF NOT EXISTS idx_reviews_rating ON reviews.reviews (rating);
