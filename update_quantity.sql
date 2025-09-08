-- Update cars table to ensure all cars have a quantity value
UPDATE cars SET quantity = 1 WHERE quantity IS NULL OR quantity = 0;

-- Verify the update
SELECT car_id, make, model, quantity FROM cars; 