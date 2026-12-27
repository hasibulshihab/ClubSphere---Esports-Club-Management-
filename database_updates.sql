USE clubsphere_db;
-- Run once on an existing ClubSphere installation (do not run if columns already exist).
ALTER TABLE users ADD COLUMN profile_image VARCHAR(255) DEFAULT NULL;
ALTER TABLE fund_transactions ADD COLUMN product_name VARCHAR(120) DEFAULT NULL;
ALTER TABLE fund_transactions ADD COLUMN quantity DECIMAL(12,2) NOT NULL DEFAULT 1;
ALTER TABLE fund_transactions ADD COLUMN unit_price DECIMAL(12,2) NOT NULL DEFAULT 0;
UPDATE fund_transactions SET unit_price = amount WHERE unit_price = 0;
