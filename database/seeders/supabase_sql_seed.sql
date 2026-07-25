-- ============================================================
-- SEED DATA: sensor_temperature (55 Rows - Testing IoT Jamur)
-- Jalankan di Supabase Dashboard > SQL Editor
-- ============================================================

INSERT INTO sensor_temperature (device_id, temperature, humidity, status, created_at) VALUES
('ESP32-JAMUR-01', 25.0, 86.1, 'Ideal',      NOW() - INTERVAL '0 minutes'),
('ESP32-JAMUR-01', 27.5, 81.3, 'Ideal',      NOW() - INTERVAL '5 minutes'),
('ESP32-JAMUR-01', 25.5, 73.1, 'Ideal',      NOW() - INTERVAL '10 minutes'),
('ESP32-JAMUR-01', 22.8, 78.6, 'Ideal',      NOW() - INTERVAL '15 minutes'),
('ESP32-JAMUR-01', 24.1, 85.2, 'Ideal',      NOW() - INTERVAL '20 minutes'),
('ESP32-JAMUR-01', 29.2, 83.1, 'Menyiram',   NOW() - INTERVAL '25 minutes'),
('ESP32-JAMUR-01', 26.3, 74.1, 'Ideal',      NOW() - INTERVAL '30 minutes'),
('ESP32-JAMUR-01', 22.4, 77.6, 'Ideal',      NOW() - INTERVAL '35 minutes'),
('ESP32-JAMUR-01', 24.2, 85.8, 'Ideal',      NOW() - INTERVAL '40 minutes'),
('ESP32-JAMUR-01', 26.7, 83.7, 'Ideal',      NOW() - INTERVAL '45 minutes'),
('ESP32-JAMUR-01', 21.8, 80.2, 'Suhu Dingin',NOW() - INTERVAL '50 minutes'),
('ESP32-JAMUR-01', 25.9, 78.9, 'Ideal',      NOW() - INTERVAL '55 minutes'),
('ESP32-JAMUR-01', 28.8, 72.4, 'Menyiram',   NOW() - INTERVAL '60 minutes'),
('ESP32-JAMUR-01', 23.6, 84.0, 'Ideal',      NOW() - INTERVAL '65 minutes'),
('ESP32-JAMUR-01', 26.1, 79.5, 'Ideal',      NOW() - INTERVAL '70 minutes'),
('ESP32-JAMUR-01', 25.3, 88.1, 'Ideal',      NOW() - INTERVAL '75 minutes'),
('ESP32-JAMUR-01', 27.9, 82.6, 'Ideal',      NOW() - INTERVAL '80 minutes'),
('ESP32-JAMUR-01', 24.7, 76.3, 'Ideal',      NOW() - INTERVAL '85 minutes'),
('ESP32-JAMUR-01', 29.5, 68.8, 'Menyiram',   NOW() - INTERVAL '90 minutes'),
('ESP32-JAMUR-01', 23.2, 83.5, 'Ideal',      NOW() - INTERVAL '95 minutes'),
('ESP32-JAMUR-01', 26.4, 80.7, 'Ideal',      NOW() - INTERVAL '100 minutes'),
('ESP32-JAMUR-01', 25.1, 85.4, 'Ideal',      NOW() - INTERVAL '105 minutes'),
('ESP32-JAMUR-01', 27.3, 77.2, 'Ideal',      NOW() - INTERVAL '110 minutes'),
('ESP32-JAMUR-01', 21.5, 81.9, 'Suhu Dingin',NOW() - INTERVAL '115 minutes'),
('ESP32-JAMUR-01', 24.8, 84.6, 'Ideal',      NOW() - INTERVAL '120 minutes'),
('ESP32-JAMUR-01', 28.6, 71.3, 'Menyiram',   NOW() - INTERVAL '125 minutes'),
('ESP32-JAMUR-01', 26.0, 78.8, 'Ideal',      NOW() - INTERVAL '130 minutes'),
('ESP32-JAMUR-01', 23.9, 86.2, 'Ideal',      NOW() - INTERVAL '135 minutes'),
('ESP32-JAMUR-01', 25.7, 82.4, 'Ideal',      NOW() - INTERVAL '140 minutes'),
('ESP32-JAMUR-01', 27.1, 75.7, 'Ideal',      NOW() - INTERVAL '145 minutes'),
('ESP32-JAMUR-01', 24.3, 87.3, 'Ideal',      NOW() - INTERVAL '150 minutes'),
('ESP32-JAMUR-01', 29.8, 69.5, 'Menyiram',   NOW() - INTERVAL '155 minutes'),
('ESP32-JAMUR-01', 22.6, 80.1, 'Ideal',      NOW() - INTERVAL '160 minutes'),
('ESP32-JAMUR-01', 25.4, 83.8, 'Ideal',      NOW() - INTERVAL '165 minutes'),
('ESP32-JAMUR-01', 26.8, 77.9, 'Ideal',      NOW() - INTERVAL '170 minutes'),
('ESP32-JAMUR-01', 24.5, 85.0, 'Ideal',      NOW() - INTERVAL '175 minutes'),
('ESP32-JAMUR-01', 21.2, 79.4, 'Suhu Dingin',NOW() - INTERVAL '180 minutes'),
('ESP32-JAMUR-01', 27.6, 82.1, 'Ideal',      NOW() - INTERVAL '185 minutes'),
('ESP32-JAMUR-01', 25.2, 74.6, 'Ideal',      NOW() - INTERVAL '190 minutes'),
('ESP32-JAMUR-01', 28.3, 70.8, 'Menyiram',   NOW() - INTERVAL '195 minutes'),
('ESP32-JAMUR-01', 23.4, 84.3, 'Ideal',      NOW() - INTERVAL '200 minutes'),
('ESP32-JAMUR-01', 26.6, 81.6, 'Ideal',      NOW() - INTERVAL '205 minutes'),
('ESP32-JAMUR-01', 25.8, 78.2, 'Ideal',      NOW() - INTERVAL '210 minutes'),
('ESP32-JAMUR-01', 27.4, 86.7, 'Ideal',      NOW() - INTERVAL '215 minutes'),
('ESP32-JAMUR-01', 22.1, 80.9, 'Ideal',      NOW() - INTERVAL '220 minutes'),
('ESP32-JAMUR-01', 24.6, 83.2, 'Ideal',      NOW() - INTERVAL '225 minutes'),
('ESP32-JAMUR-01', 29.1, 67.4, 'Menyiram',   NOW() - INTERVAL '230 minutes'),
('ESP32-JAMUR-01', 26.2, 76.5, 'Ideal',      NOW() - INTERVAL '235 minutes'),
('ESP32-JAMUR-01', 23.7, 85.9, 'Ideal',      NOW() - INTERVAL '240 minutes'),
('ESP32-JAMUR-01', 25.6, 81.0, 'Ideal',      NOW() - INTERVAL '245 minutes'),
('ESP32-JAMUR-01', 27.8, 73.8, 'Ideal',      NOW() - INTERVAL '250 minutes'),
('ESP32-JAMUR-01', 24.0, 88.4, 'Ideal',      NOW() - INTERVAL '255 minutes'),
('ESP32-JAMUR-01', 21.9, 79.7, 'Suhu Dingin',NOW() - INTERVAL '260 minutes'),
('ESP32-JAMUR-01', 26.5, 82.8, 'Ideal',      NOW() - INTERVAL '265 minutes'),
('ESP32-JAMUR-01', 28.9, 70.2, 'Menyiram',   NOW() - INTERVAL '270 minutes');

-- Verifikasi jumlah data yang berhasil dimasukkan
SELECT COUNT(*) AS total_rows FROM sensor_temperature;

-- Preview 5 data terbaru
SELECT id, device_id, temperature, humidity, status, created_at
FROM sensor_temperature
ORDER BY created_at DESC
LIMIT 5;
