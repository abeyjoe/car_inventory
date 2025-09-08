-- Add quantity column to cars table if it doesn't exist
ALTER TABLE cars ADD COLUMN IF NOT EXISTS quantity INT NOT NULL DEFAULT 1;

-- Verify the column was added
DESCRIBE cars; 