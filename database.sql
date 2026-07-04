-- ============================================================
-- EduMandala — Database Schema (English names, per SKPL)
-- Password hashed with bcrypt cost-12
-- ============================================================

CREATE DATABASE IF NOT EXISTS edumandala_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE edumandala_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS notifications, quiz_attempt_answers, quiz_attempts,
  quiz_questions, quizzes, forum_replies, forum_threads, submissions,
  assignments, materials, enrollments, courses, calendar_events,
  announcements, users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id          INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name        VARCHAR(120)  NOT NULL,
    email       VARCHAR(120)  UNIQUE NOT NULL,
    password    VARCHAR(255)  NOT NULL COMMENT 'bcrypt hash',
    role        ENUM('admin','dosen','mahasiswa') NOT NULL,
    avatar      VARCHAR(10)   NOT NULL DEFAULT '??',
    identifier  VARCHAR(30)   COMMENT 'NIP for lecturer, NIM for student',
    bio         TEXT,
    created_at  DATETIME      DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME      DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE courses (
    id          INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    code        VARCHAR(20)  UNIQUE NOT NULL,
    title       VARCHAR(150) NOT NULL,
    description TEXT,
    category    VARCHAR(80),
    credits     TINYINT      DEFAULT 3,
    semester    VARCHAR(50),
    dosen_id    INT UNSIGNED NOT NULL,
    created_at  DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (dosen_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE enrollments (
    id          INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    course_id   INT UNSIGNED NOT NULL,
    user_id     INT UNSIGNED NOT NULL,
    enrolled_at DATETIME     DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uk_enrollment (course_id, user_id),
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE CASCADE
);

CREATE TABLE materials (
    id          INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    course_id   INT UNSIGNED NOT NULL,
    title       VARCHAR(150) NOT NULL,
    description TEXT,
    type        ENUM('pdf','video','ppt','doc','zip','other') DEFAULT 'other',
    filename    VARCHAR(255) NOT NULL,
    file_size   VARCHAR(20),
    order_num   SMALLINT     DEFAULT 0,
    uploaded_by INT UNSIGNED NOT NULL,
    created_at  DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id)   REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(id)
);

CREATE TABLE assignments (
    id          INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    course_id   INT UNSIGNED NOT NULL,
    title       VARCHAR(150) NOT NULL,
    description TEXT,
    deadline    DATETIME     NOT NULL,
    max_score   SMALLINT     DEFAULT 100,
    created_by  INT UNSIGNED NOT NULL,
    created_at  DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id)  REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

CREATE TABLE submissions (
    id            INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    assignment_id INT UNSIGNED NOT NULL,
    user_id       INT UNSIGNED NOT NULL,
    filename      VARCHAR(255),
    notes         TEXT,
    score         SMALLINT,
    feedback      TEXT,
    submitted_at  DATETIME     DEFAULT CURRENT_TIMESTAMP,
    graded_at     DATETIME,
    UNIQUE KEY uk_submission (assignment_id, user_id),
    FOREIGN KEY (assignment_id) REFERENCES assignments(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)       REFERENCES users(id)       ON DELETE CASCADE
);

CREATE TABLE quizzes (
    id           INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    course_id    INT UNSIGNED NOT NULL,
    title        VARCHAR(150) NOT NULL,
    description  TEXT,
    duration     SMALLINT     DEFAULT 30 COMMENT 'minutes',
    deadline     DATETIME,
    max_attempts TINYINT      DEFAULT 1,
    pass_score   TINYINT      DEFAULT 60,
    created_by   INT UNSIGNED NOT NULL,
    created_at   DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id)  REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

CREATE TABLE quiz_questions (
    id          INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    quiz_id     INT UNSIGNED NOT NULL,
    question    TEXT         NOT NULL,
    opt_a       VARCHAR(500) NOT NULL,
    opt_b       VARCHAR(500) NOT NULL,
    opt_c       VARCHAR(500) NOT NULL,
    opt_d       VARCHAR(500) NOT NULL,
    correct_ans ENUM('a','b','c','d') NOT NULL,
    order_num   SMALLINT     DEFAULT 0,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
);

CREATE TABLE quiz_attempts (
    id              INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    quiz_id         INT UNSIGNED NOT NULL,
    user_id         INT UNSIGNED NOT NULL,
    score           DECIMAL(5,2),
    total_correct   TINYINT      DEFAULT 0,
    total_questions TINYINT      DEFAULT 0,
    time_taken      SMALLINT     COMMENT 'seconds',
    started_at      DATETIME     DEFAULT CURRENT_TIMESTAMP,
    finished_at     DATETIME,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id)   ON DELETE CASCADE
);

CREATE TABLE quiz_attempt_answers (
    id          INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    attempt_id  INT UNSIGNED NOT NULL,
    question_id INT UNSIGNED NOT NULL,
    given_ans   ENUM('a','b','c','d'),
    is_correct  TINYINT(1)   DEFAULT 0,
    FOREIGN KEY (attempt_id)  REFERENCES quiz_attempts(id)  ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES quiz_questions(id) ON DELETE CASCADE
);

CREATE TABLE forum_threads (
    id         INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    course_id  INT UNSIGNED NOT NULL,
    user_id    INT UNSIGNED NOT NULL,
    title      VARCHAR(200) NOT NULL,
    content    TEXT         NOT NULL,
    is_pinned  TINYINT(1)   DEFAULT 0,
    views      INT          DEFAULT 0,
    created_at DATETIME     DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE CASCADE
);

CREATE TABLE forum_replies (
    id             INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    thread_id      INT UNSIGNED NOT NULL,
    user_id        INT UNSIGNED NOT NULL,
    content        TEXT         NOT NULL,
    is_best_answer TINYINT(1)   DEFAULT 0,
    created_at     DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (thread_id) REFERENCES forum_threads(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id)   REFERENCES users(id)         ON DELETE CASCADE
);

CREATE TABLE announcements (
    id         INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    title      VARCHAR(200) NOT NULL,
    content    TEXT         NOT NULL,
    course_id  INT UNSIGNED,
    created_by INT UNSIGNED NOT NULL,
    is_global  TINYINT(1)   DEFAULT 0,
    created_at DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id)  REFERENCES courses(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

CREATE TABLE calendar_events (
    id          INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    title       VARCHAR(200) NOT NULL,
    description TEXT,
    event_type  ENUM('exam','holiday','event','other') DEFAULT 'event',
    start_date  DATE         NOT NULL,
    end_date    DATE,
    color       VARCHAR(20)  DEFAULT '#4f8ef0',
    created_by  INT UNSIGNED NOT NULL,
    created_at  DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

CREATE TABLE notifications (
    id         INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id    INT UNSIGNED NOT NULL,
    title      VARCHAR(200) NOT NULL,
    message    TEXT         NOT NULL,
    type       ENUM('info','success','warning','danger') DEFAULT 'info',
    link       VARCHAR(500),
    is_read    TINYINT(1)   DEFAULT 0,
    created_at DATETIME     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================================
-- SEED DATA
-- Passwords already bcrypt-hashed — login works without setup.php
-- admin123 | dosen123 | mhs123
-- ============================================================

INSERT INTO users (name, email, password, role, avatar, identifier, bio) VALUES
('Admin EduMandala', 'admin@edumandala.id', '$2y$12$cinY3aQ9rvCHJRIRde9gzuqbKECvWqLyKssTWGFBmH3DHX0/FU/om', 'admin', 'AE', 'ADM001', 'Administrator sistem EduMandala.'),
('Dr. Budi Santoso', 'budi@edumandala.id', '$2y$12$auFeoguf6U4NleAD6rM8bO2i6agTMMGY6ZdnsG8Zq71ix3C.IsWEi', 'dosen', 'BS', 'NIP001', 'Dosen Teknik Informatika.'),
('Dr. Siti Rahayu', 'siti@edumandala.id', '$2y$12$Hg9n3bxOuL6Qwilqq.C1P.kQxMgWqEa8gDtXCx1J3vLtm.vwbLQy2', 'dosen', 'SR', 'NIP002', 'Dosen Matematika.'),
('Andi Pratama', 'andi@edumandala.id', '$2y$12$sijYPL0PkmvQGmYWx8vLFeKNRqVudVnRnPEluQQtg0TrEEHoalDIW', 'mahasiswa', 'AP', '2021001', NULL),
('Dewi Lestari', 'dewi@edumandala.id', '$2y$12$BJIszsiFyAZ33igpeJ9ijOI.uUDxsmGEai6rI4crcHR1vmBUVKXtm', 'mahasiswa', 'DL', '2021002', NULL),
('Rizky Fadilah', 'rizky@edumandala.id', '$2y$12$2HrcspNaWMuK0s9GHs3Un.6K7hO7KjNXnx6yE.ZORrvrZZliMddC6', 'mahasiswa', 'RF', '2021003', NULL);
