
-- LOCATIONS
CREATE TABLE locations (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    address VARCHAR(300) NOT NULL,
    description TEXT
);

-- DEVICES
CREATE TABLE devices (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    serial_number VARCHAR(50) UNIQUE NOT NULL,
    status VARCHAR(20) NOT NULL
        CHECK (status IN ('online', 'offline', 'maintenance')),
    location_id INTEGER NOT NULL,

    FOREIGN KEY (location_id)
        REFERENCES locations(id)
        ON DELETE RESTRICT
);

-- GROUPS
CREATE TABLE device_groups (
    id SERIAL PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    description TEXT
);

-- GROUP MEMBERSHIPS
CREATE TABLE device_group_members (
    device_id INTEGER NOT NULL,
    group_id INTEGER NOT NULL,

    PRIMARY KEY (device_id, group_id),

    FOREIGN KEY (device_id)
        REFERENCES devices(id)
        ON DELETE CASCADE,

    FOREIGN KEY (group_id)
        REFERENCES device_groups(id)
        ON DELETE CASCADE
);

-- USERS / ADMINISTRATORS
CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- SAMPLE LOCATIONS
INSERT INTO locations (name, address, description) VALUES
('Main Lab', '12 rue Victor Hugo, Paris', 'R&D'),
('North Warehouse', '45 avenue de la gare, Lyon', 'Storage building'),
('Server Room', '8 boulevard Pasteur, Marseille', 'Climate controlled room');


-- SAMPLE DEVICES
INSERT INTO devices (name, serial_number, status, location_id) VALUES
('Box A', 'SN001', 'online', 1),
('Box B', 'SN002', 'offline', 1),
('Box C', 'SN003', 'online', 3),
('Box D', 'SN004', 'maintenance', 2);


-- SAMPLE GROUPS
INSERT INTO device_groups (name, description) VALUES
('Temperature monitoring', 'Devices that measure temperature'),
('Security monitoring', 'Motion and access devices'),
('Laboratory equipment', 'Devices used in laboratories');


-- SAMPLE GROUP MEMBERSHIPS
INSERT INTO device_group_members (device_id, group_id) VALUES
(1, 1),
(1, 3),
(3, 1),
(2, 2);


-- TEST ADMINISTRATOR
INSERT INTO users (name, email, password_hash) VALUES
(
    'Administrator',
    'admin@example.com',
    '$2y$12$umagBTZ7dGduAAebCR05DeFohCbtepV.C3AuR0yuU64kWrs9Eh.DW'
);
