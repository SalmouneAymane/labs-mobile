-- MySQL schema for the genres-only Laravel application.

CREATE DATABASE IF NOT EXISTS music_management_laravel
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE music_management_laravel;

CREATE TABLE IF NOT EXISTS genres (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY genres_name_unique (name)
) ENGINE=InnoDB;
