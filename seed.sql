USE online_wedding;

INSERT INTO users (username, email, password_hash, role) VALUES
('admin', 'admin@everplan.test', '$2y$10$Qu98zI3mfWc/e.hBjQ/K.Ou09oAPtCw9TRU6k9.kBfyWOwyXbcaCi', 'admin'),
('slyvie', 'slyvie@everplan.test', '$2y$10$Qu98zI3mfWc/e.hBjQ/K.Ou09oAPtCw9TRU6k9.kBfyWOwyXbcaCi', 'couple');

INSERT INTO couples (groom_name, bride_name, wedding_date, budget, user_id)
VALUES ('Jean Bosco', 'BANKUNDIYE Slyvie', '2027-06-12', 15000000.00,
        (SELECT user_id FROM users WHERE username='slyvie'));

INSERT INTO vendors (name, service_type, price, contact_email) VALUES
('Kigali Bloom Studio', 'Florist', 350000.00, 'hello@kigalibloom.test'),
('Lens & Light', 'Photography', 900000.00, 'bookings@lenslight.test'),
('Golden Fork Catering', 'Catering', 2500000.00, 'events@goldenfork.test'),
('Classic Strings', 'Music', 600000.00, 'music@classicstrings.test');

INSERT INTO bookings (couple_id, vendor_id, booking_date, amount, status)
VALUES (
    (SELECT couple_id FROM couples WHERE groom_name='Jean Bosco'),
    (SELECT vendor_id FROM vendors WHERE name='Kigali Bloom Studio'),
    '2027-06-12', 350000.00, 'confirmed'
);
