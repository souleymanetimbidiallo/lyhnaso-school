-- Dump SQL propre - Base school

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `school`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `school`;

DROP TABLE IF EXISTS `messages_contact`;
DROP TABLE IF EXISTS `administration_ecole`;
DROP TABLE IF EXISTS `membres`;

CREATE TABLE `messages_contact` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nom` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `sujet` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),
  KEY `idx_messages_contact_created_at` (`created_at`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `administration_ecole` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `prenom` VARCHAR(255) NOT NULL,
  `nom` VARCHAR(255) NOT NULL,
  `role` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

INSERT INTO `administration_ecole` (`prenom`, `nom`, `role`)
VALUES ('Jean', 'Dupont', 'Directeur');

CREATE TABLE `membres` (
  `id_membre` INT NOT NULL AUTO_INCREMENT,
  `nom_membre` VARCHAR(255) NOT NULL,
  `prenom_membre` VARCHAR(255) NOT NULL,
  `date_naissance` DATE NOT NULL,
  `pays` VARCHAR(255) NOT NULL,
  `sexe` VARCHAR(30) NOT NULL,
  `profession` VARCHAR(255) NOT NULL,
  `telephone` VARCHAR(30) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `mot_passe` VARCHAR(255) NOT NULL,
  `avatar` VARCHAR(255) DEFAULT NULL,
  `description` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (`id_membre`),
  UNIQUE KEY `uk_membres_email` (`email`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

INSERT INTO `membres`
(`nom_membre`, `prenom_membre`, `date_naissance`, `pays`, `sexe`, `profession`, `telephone`, `email`, `mot_passe`, `avatar`, `description`)
VALUES
(
  'Dupont',
  'Jean',
  '2000-01-01',
  'France',
  'homme',
  'Étudiant',
  '+33 6 00 00 00 00',
  'jean.dupont@example.com',
  '$2y$10$wH0QwJzYku5Bt/AM7S3S.ePPQf5FvFjV6BB4oT.PX9OVFRQxvTnC2',
  NULL,
  NULL
);

COMMIT;
