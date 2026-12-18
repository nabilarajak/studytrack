SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(20) NOT NULL,
  name VARCHAR(120) NOT NULL,
  lecturer VARCHAR(120) DEFAULT NULL,
  color VARCHAR(7) NOT NULL DEFAULT '#4f46e5',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT DEFAULT NULL,
  title VARCHAR(160) NOT NULL,
  description TEXT,
  deadline DATETIME NOT NULL,
  priority ENUM('rendah','sedang','tinggi') NOT NULL DEFAULT 'sedang',
  status ENUM('belum','dikerjakan','selesai') NOT NULL DEFAULT 'belum',
  completed_at DATETIME DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_task_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS schedules (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT NOT NULL,
  day TINYINT NOT NULL COMMENT '1=Senin ... 7=Minggu',
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  room VARCHAR(60) DEFAULT NULL,
  CONSTRAINT fk_sched_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO courses (code, name, lecturer, color) VALUES
('IF101', 'Pemrograman Web', 'Dr. Andi Pratama', '#4f46e5'),
('IF102', 'Basis Data', 'Ir. Siti Rahma, M.Kom', '#059669'),
('IF103', 'Jaringan Komputer', 'Budi Santoso, M.T', '#d97706'),
('IF104', 'Rekayasa Perangkat Lunak', 'Dewi Lestari, M.Cs', '#db2777');

INSERT INTO tasks (course_id, title, description, deadline, priority, status, completed_at) VALUES
(1, 'Proyek UAS StudyTrack', 'Aplikasi web Docker + video presentasi YouTube.', DATE_ADD(NOW(), INTERVAL 2 DAY), 'tinggi', 'dikerjakan', NULL),
(2, 'Rancang ERD Perpustakaan', 'Buat ERD dan normalisasi sampai 3NF.', DATE_ADD(NOW(), INTERVAL 5 DAY), 'sedang', 'belum', NULL),
(3, 'Laporan Praktikum Subnetting', 'Kumpulkan dalam format PDF.', DATE_SUB(NOW(), INTERVAL 1 DAY), 'tinggi', 'belum', NULL),
(4, 'Diagram UML Sistem Kasir', 'Use case dan class diagram.', DATE_SUB(NOW(), INTERVAL 3 DAY), 'rendah', 'selesai', DATE_SUB(NOW(), INTERVAL 4 DAY)),
(1, 'Latihan CRUD PHP', 'Selesaikan modul 5.', DATE_SUB(NOW(), INTERVAL 6 DAY), 'sedang', 'selesai', DATE_SUB(NOW(), INTERVAL 7 DAY));

INSERT INTO schedules (course_id, day, start_time, end_time, room) VALUES
(1, 1, '08:00:00', '10:30:00', 'Lab Komputer 2'),
(2, 2, '10:00:00', '12:30:00', 'R. 301'),
(3, 3, '13:00:00', '15:30:00', 'Lab Jaringan'),
(4, 4, '08:00:00', '10:00:00', 'R. 204'),
(1, 5, '13:00:00', '15:00:00', 'Lab Komputer 2');
