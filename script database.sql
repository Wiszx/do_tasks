CREATE DATABASE IF NOT EXISTS `db_dotasks` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db_dotasks`;

-- 1. Tabel Users
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` INT(11) NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `is_login` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `uk_email` (`email`)
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4;

-- 2. Tabel Tasks
CREATE TABLE IF NOT EXISTS `tasks` (
  `id_task` INT(11) NOT NULL AUTO_INCREMENT,
  `id_user` INT(11) NOT NULL,
  `task` VARCHAR(255) NOT NULL,
  `waktu` TIME NULL DEFAULT NULL,
  `tanggal` DATE NULL DEFAULT NULL,
  `keterangan` TEXT NULL DEFAULT NULL,
  `status` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '0: Pending, 1: In Progress, 2: Done',
  `prioritas` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '0: Normal, 1: Penting',
  `created_at` DATETIME NULL DEFAULT NULL,
  `updated_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`id_task`),
  KEY `fk_tasks_users` (`id_user`),
  CONSTRAINT `fk_tasks_users` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4;

-- 3. Tabel Blacklist Tokens
CREATE TABLE IF NOT EXISTS `blacklist_tokens` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `token` TEXT NOT NULL,
  `expired_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=INNODB DEFAULT CHARSET=utf8mb4;