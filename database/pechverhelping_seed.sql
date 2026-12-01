-- =====================================================================
-- Pechverhelping - startgegevens voor de opzoektabellen
-- Uitvoeren NA pechverhelping_schema.sql
-- =====================================================================

INSERT INTO `roles` (`name`) VALUES
('admin'), ('customer'), ('mechanic');

INSERT INTO `statuses` (`name`) VALUES
('Open'), ('In behandeling'), ('Ter plaatse'), ('Afgesloten'), ('Geannuleerd');

INSERT INTO `urgencies` (`name`) VALUES
('Laag'), ('Normaal'), ('Hoog'), ('Kritiek');

INSERT INTO `categories` (`name`, `description_required`) VALUES
('Brandstof op', FALSE),
('Platte band', FALSE),
('Lege batterij', FALSE),
('Motorpech', FALSE),
('Ongeval', TRUE),
('Iets anders', TRUE);

INSERT INTO `vehicle_types` (`name`) VALUES
('Personenwagen'), ('Camper'), ('Bestelwagen'), ('Motorfiets');

INSERT INTO `payment_methods` (`name`) VALUES
('Cash'), ('Kaart');

-- Tarieven uit de briefing (excl. btw)
INSERT INTO `prices`
(`membership_price`, `multi_vehicle_discount_pct`, `included_calls`, `extra_call_price`, `company_cost_per_call`, `valid_from`)
VALUES (200.00, 15.00, 3, 80.00, 100.00, '2026-01-01');
