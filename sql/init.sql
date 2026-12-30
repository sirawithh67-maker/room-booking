CREATE TABLE rooms (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    location VARCHAR(150) NOT NULL,
    capacity INT UNSIGNED NOT NULL,
    CONSTRAINT rooms_name_unique UNIQUE (name),
    CONSTRAINT rooms_capacity_positive CHECK (capacity > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE bookings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    room_id INT UNSIGNED NOT NULL,
    booked_by VARCHAR(100) NOT NULL,
    purpose VARCHAR(200) NOT NULL,
    starts_at DATETIME NOT NULL,
    ends_at DATETIME NOT NULL,
    CONSTRAINT bookings_room_fk FOREIGN KEY (room_id) REFERENCES rooms (id)
        ON DELETE RESTRICT ON UPDATE RESTRICT,
    CONSTRAINT bookings_chronological CHECK (ends_at > starts_at),
    INDEX bookings_start_idx (starts_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO rooms (id, name, location, capacity) VALUES
    (1, 'ห้องประชุม A', 'อาคารเรียน ชั้น 2', 20),
    (2, 'ห้องปฏิบัติการ B', 'อาคารเทคโนโลยี ชั้น 3', 35),
    (3, 'ห้องอ่านหนังสือ C', 'อาคารหอสมุด ชั้น 1', 8);

INSERT INTO bookings (room_id, booked_by, purpose, starts_at, ends_at) VALUES
    (1, 'กานต์ ศรีสุข', 'ประชุมกลุ่มโครงงาน', '2027-01-12 09:00:00', '2027-01-12 10:30:00'),
    (2, 'มินตรา ใจดี', 'ฝึกปฏิบัติวิชา DIT312', '2027-01-13 13:00:00', '2027-01-13 15:00:00');
