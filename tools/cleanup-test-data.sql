-- Removes records created by tools/api-test.py and clears rate limits
DELETE FROM bookings WHERE customer_name LIKE 'ZZ%' OR email IN ('zz@example.com','t@example.com');
DELETE FROM tours WHERE title LIKE 'ZZ%';
DELETE FROM destinations WHERE name LIKE 'ZZ%';
DELETE FROM enquiries WHERE name LIKE 'ZZ%' OR email='t@example.com';
DELETE FROM admins WHERE email LIKE 'zz-%';
DELETE FROM rate_limits;
