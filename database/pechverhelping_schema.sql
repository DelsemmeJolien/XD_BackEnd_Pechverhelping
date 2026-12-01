-- =====================================================================
-- Pechverhelping - databankschema (verbeterde versie)
-- Naamgeving: tabellen lowercase, snake_case, meervoud
--             kolommen lowercase, snake_case
--             foreign keys: fk_<tabel in enkelvoud>_id
--             tijdstippen: ..._at (DATETIME), datums: ..._date (DATE)
-- =====================================================================


-- =====================================================================
-- FLOW 1 - GEBRUIKERS & VOERTUIGEN
-- =====================================================================

CREATE TABLE IF NOT EXISTS `roles` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`name` VARCHAR(255) NOT NULL UNIQUE,
	PRIMARY KEY(`id`)
);

CREATE TABLE IF NOT EXISTS `users` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`fk_role_id` INT UNSIGNED NOT NULL,
	`first_name` VARCHAR(255) NOT NULL,
	`last_name` VARCHAR(255) NOT NULL,
	`email` VARCHAR(255) NOT NULL UNIQUE,
	`password_hash` VARCHAR(255) NOT NULL,
	`phone` VARCHAR(255) NOT NULL,
	`is_active` BOOLEAN NOT NULL DEFAULT TRUE,
	PRIMARY KEY(`id`)
);

CREATE TABLE IF NOT EXISTS `cities` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`name` VARCHAR(255) NOT NULL,
	`postal_code` VARCHAR(10) NOT NULL,
	PRIMARY KEY(`id`)
);

CREATE TABLE IF NOT EXISTS `addresses` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`fk_city_id` INT UNSIGNED NOT NULL,
	`street` VARCHAR(255) NOT NULL,
	`house_number` VARCHAR(10) NOT NULL,
	`bus_number` VARCHAR(10),
	PRIMARY KEY(`id`)
);

CREATE TABLE IF NOT EXISTS `customers` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`fk_user_id` INT UNSIGNED NOT NULL UNIQUE,
	`fk_address_id` INT UNSIGNED NOT NULL,
	PRIMARY KEY(`id`)
);

-- Pechverhelpers (zelfstandigen, toegevoegd door de admin)
CREATE TABLE IF NOT EXISTS `mechanics` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`fk_user_id` INT UNSIGNED NOT NULL UNIQUE,
	`fk_address_id` INT UNSIGNED NOT NULL,
	`enterprise_number` VARCHAR(20) NOT NULL UNIQUE,
	PRIMARY KEY(`id`)
);

-- Personenwagen, camper, ...
CREATE TABLE IF NOT EXISTS `vehicle_types` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`name` VARCHAR(255) NOT NULL UNIQUE,
	PRIMARY KEY(`id`)
);

CREATE TABLE IF NOT EXISTS `brands` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`name` VARCHAR(255) NOT NULL UNIQUE,
	PRIMARY KEY(`id`)
);

CREATE TABLE IF NOT EXISTS `models` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`fk_brand_id` INT UNSIGNED NOT NULL,
	`name` VARCHAR(255) NOT NULL,
	PRIMARY KEY(`id`)
);

CREATE TABLE IF NOT EXISTS `vehicles` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`fk_customer_id` INT UNSIGNED NOT NULL,
	`fk_vehicle_type_id` INT UNSIGNED NOT NULL,
	`fk_model_id` INT UNSIGNED NOT NULL,
	`plate_number` VARCHAR(20) NOT NULL UNIQUE,
	`registration_date` DATE,
	PRIMARY KEY(`id`)
);


-- =====================================================================
-- FLOW 2 - OPROEPEN
-- =====================================================================

-- Open, In behandeling, Ter plaatse, Afgesloten, Geannuleerd
CREATE TABLE IF NOT EXISTS `statuses` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`name` VARCHAR(255) NOT NULL UNIQUE,
	PRIMARY KEY(`id`)
);

-- Laag, Normaal, Hoog, Kritiek
CREATE TABLE IF NOT EXISTS `urgencies` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`name` VARCHAR(255) NOT NULL UNIQUE,
	PRIMARY KEY(`id`)
);

-- Benzine op, platte band, motorpech, ongeval, iets anders, ...
CREATE TABLE IF NOT EXISTS `categories` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`name` VARCHAR(255) NOT NULL UNIQUE,
	`description_required` BOOLEAN NOT NULL DEFAULT FALSE,
	PRIMARY KEY(`id`)
);

CREATE TABLE IF NOT EXISTS `calls` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`fk_membership_id` INT UNSIGNED NOT NULL,
	`fk_category_id` INT UNSIGNED NOT NULL,
	`fk_urgency_id` INT UNSIGNED NOT NULL,
	`fk_status_id` INT UNSIGNED NOT NULL,
	`latitude` DECIMAL(10,7),
	`longitude` DECIMAL(10,7),
	`address` VARCHAR(255),
	`description` VARCHAR(500),
	`closing_note` VARCHAR(1000),
	`created_at` DATETIME NOT NULL,
	PRIMARY KEY(`id`)
);

-- Welke pechverhelper heeft de oproep aangenomen (meerdere rijen mogelijk na een no-show)
CREATE TABLE IF NOT EXISTS `call_assignments` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`fk_call_id` INT UNSIGNED NOT NULL,
	`fk_mechanic_id` INT UNSIGNED NOT NULL,
	`assigned_at` DATETIME NOT NULL,
	`estimated_arrival_minutes` INT UNSIGNED,
	`completed_at` DATETIME,
	`is_no_show` BOOLEAN NOT NULL DEFAULT FALSE,
	PRIMARY KEY(`id`)
);

CREATE TABLE IF NOT EXISTS `call_status_logs` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`fk_call_id` INT UNSIGNED NOT NULL,
	`fk_status_id` INT UNSIGNED NOT NULL,
	`changed_at` DATETIME NOT NULL,
	PRIMARY KEY(`id`)
);

CREATE TABLE IF NOT EXISTS `reviews` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`fk_call_id` INT UNSIGNED NOT NULL UNIQUE,
	`score` TINYINT UNSIGNED NOT NULL,
	`comment` VARCHAR(500),
	`created_at` DATETIME NOT NULL,
	PRIMARY KEY(`id`)
);


-- Foto's bij een oproep (door klant of pechverhelper opgeladen)
-- In de databank komt enkel het pad, het bestand zelf staat op de server
CREATE TABLE IF NOT EXISTS `call_photos` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`fk_call_id` INT UNSIGNED NOT NULL,
	`fk_user_id` INT UNSIGNED NOT NULL,
	`file_path` VARCHAR(255) NOT NULL,
	`uploaded_at` DATETIME NOT NULL,
	PRIMARY KEY(`id`)
);


-- =====================================================================
-- FLOW 3 - LIDMAATSCHAP & FACTURATIE
-- Alle bedragen excl. btw
-- =====================================================================

CREATE TABLE IF NOT EXISTS `prices` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`membership_price` DECIMAL(10,2) NOT NULL,
	`multi_vehicle_discount_pct` DECIMAL(5,2) NOT NULL DEFAULT 0,
	`included_calls` INT UNSIGNED NOT NULL,
	`extra_call_price` DECIMAL(10,2) NOT NULL,
	`company_cost_per_call` DECIMAL(10,2) NOT NULL,
	`valid_from` DATE NOT NULL,
	PRIMARY KEY(`id`)
);

CREATE TABLE IF NOT EXISTS `memberships` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`fk_vehicle_id` INT UNSIGNED NOT NULL,
	`fk_price_id` INT UNSIGNED NOT NULL,
	`start_date` DATE NOT NULL,
	`end_date` DATE NOT NULL,
	`cancellation_date` DATE,
	PRIMARY KEY(`id`)
);

CREATE TABLE IF NOT EXISTS `invoices` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`fk_customer_id` INT UNSIGNED NOT NULL,
	`invoice_number` VARCHAR(255) NOT NULL UNIQUE,
	`invoice_date` DATE NOT NULL,
	`due_date` DATE NOT NULL,
	PRIMARY KEY(`id`)
);

-- Een lijn hoort bij een lidmaatschap OF bij een extra oproep
CREATE TABLE IF NOT EXISTS `invoice_lines` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`fk_invoice_id` INT UNSIGNED NOT NULL,
	`fk_membership_id` INT UNSIGNED,
	`fk_call_id` INT UNSIGNED,
	`description` VARCHAR(500) NOT NULL,
	`amount_excl_vat` DECIMAL(10,2) NOT NULL,
	`vat_pct` DECIMAL(5,2) NOT NULL,
	PRIMARY KEY(`id`)
);

-- Cash, kaart, ...
CREATE TABLE IF NOT EXISTS `payment_methods` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`name` VARCHAR(255) NOT NULL UNIQUE,
	PRIMARY KEY(`id`)
);

CREATE TABLE IF NOT EXISTS `payments` (
	`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
	`fk_invoice_id` INT UNSIGNED NOT NULL,
	`fk_payment_method_id` INT UNSIGNED NOT NULL,
	`paid_at` DATETIME NOT NULL,
	PRIMARY KEY(`id`)
);


-- =====================================================================
-- FOREIGN KEYS
-- =====================================================================

-- Flow 1
ALTER TABLE `users`
ADD FOREIGN KEY(`fk_role_id`) REFERENCES `roles`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `addresses`
ADD FOREIGN KEY(`fk_city_id`) REFERENCES `cities`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `customers`
ADD FOREIGN KEY(`fk_user_id`) REFERENCES `users`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `customers`
ADD FOREIGN KEY(`fk_address_id`) REFERENCES `addresses`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `mechanics`
ADD FOREIGN KEY(`fk_user_id`) REFERENCES `users`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `mechanics`
ADD FOREIGN KEY(`fk_address_id`) REFERENCES `addresses`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `models`
ADD FOREIGN KEY(`fk_brand_id`) REFERENCES `brands`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `vehicles`
ADD FOREIGN KEY(`fk_customer_id`) REFERENCES `customers`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `vehicles`
ADD FOREIGN KEY(`fk_vehicle_type_id`) REFERENCES `vehicle_types`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `vehicles`
ADD FOREIGN KEY(`fk_model_id`) REFERENCES `models`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;

-- Flow 2
ALTER TABLE `calls`
ADD FOREIGN KEY(`fk_membership_id`) REFERENCES `memberships`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `calls`
ADD FOREIGN KEY(`fk_category_id`) REFERENCES `categories`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `calls`
ADD FOREIGN KEY(`fk_urgency_id`) REFERENCES `urgencies`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `calls`
ADD FOREIGN KEY(`fk_status_id`) REFERENCES `statuses`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `call_assignments`
ADD FOREIGN KEY(`fk_call_id`) REFERENCES `calls`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `call_assignments`
ADD FOREIGN KEY(`fk_mechanic_id`) REFERENCES `mechanics`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `call_status_logs`
ADD FOREIGN KEY(`fk_call_id`) REFERENCES `calls`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `call_status_logs`
ADD FOREIGN KEY(`fk_status_id`) REFERENCES `statuses`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `reviews`
ADD FOREIGN KEY(`fk_call_id`) REFERENCES `calls`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `call_photos`
ADD FOREIGN KEY(`fk_call_id`) REFERENCES `calls`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `call_photos`
ADD FOREIGN KEY(`fk_user_id`) REFERENCES `users`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;

-- Flow 3
ALTER TABLE `memberships`
ADD FOREIGN KEY(`fk_vehicle_id`) REFERENCES `vehicles`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `memberships`
ADD FOREIGN KEY(`fk_price_id`) REFERENCES `prices`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `invoices`
ADD FOREIGN KEY(`fk_customer_id`) REFERENCES `customers`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `invoice_lines`
ADD FOREIGN KEY(`fk_invoice_id`) REFERENCES `invoices`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `invoice_lines`
ADD FOREIGN KEY(`fk_membership_id`) REFERENCES `memberships`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `invoice_lines`
ADD FOREIGN KEY(`fk_call_id`) REFERENCES `calls`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `payments`
ADD FOREIGN KEY(`fk_invoice_id`) REFERENCES `invoices`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
ALTER TABLE `payments`
ADD FOREIGN KEY(`fk_payment_method_id`) REFERENCES `payment_methods`(`id`)
ON UPDATE NO ACTION ON DELETE NO ACTION;
