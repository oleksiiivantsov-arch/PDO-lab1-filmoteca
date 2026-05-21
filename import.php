<?php
// 1. Підключаємося до сервера MySQL (без вибору бази даних)
$dsn = "mysql:host=localhost;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, 'root', '', $options);
    
    // 2. Створюємо базу даних filmo_db
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `filmo_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
    $pdo->exec("USE `filmo_db`;");
    echo "✔ Базу даних успішно створено!<br>";

    // 3. Великий SQL-запит для створення всіх таблиць та додавання фільмів
    $sql = "
    CREATE TABLE IF NOT EXISTS `FILM` (
      `ID_FILM` INT AUTO_INCREMENT PRIMARY KEY,
      `name` VARCHAR(255) NOT NULL,
      `date` DATE NOT NULL,
      `country` VARCHAR(100),
      `quality` VARCHAR(50),
      `resolution` VARCHAR(50),
      `codec` VARCHAR(50),
      `producer` VARCHAR(255),
      `director` VARCHAR(255),
      `carrier` ENUM('video', 'CD', 'DVD', 'BR') NOT NULL
    ) ENGINE=InnoDB;

    CREATE TABLE IF NOT EXISTS `GENRE` (
      `ID_Genre` INT AUTO_INCREMENT PRIMARY KEY,
      `title` VARCHAR(100) NOT NULL
    ) ENGINE=InnoDB;

    CREATE TABLE IF NOT EXISTS `ACTOR` (
      `ID_Actor` INT AUTO_INCREMENT PRIMARY KEY,
      `name` VARCHAR(255) NOT NULL
    ) ENGINE=InnoDB;

    CREATE TABLE IF NOT EXISTS `FILM_GENRE` (
      `FID_Film` INT,
      `FID_Genre` INT,
      PRIMARY KEY (`FID_Film`, `FID_Genre`),
      FOREIGN KEY (`FID_Film`) REFERENCES `FILM`(`ID_FILM`) ON DELETE CASCADE,
      FOREIGN KEY (`FID_Genre`) REFERENCES `GENRE`(`ID_Genre`) ON DELETE CASCADE
    ) ENGINE=InnoDB;

    CREATE TABLE IF NOT EXISTS `FILM_ACTOR` (
      `FID_Film` INT,
      `FID_Actor` INT,
      PRIMARY KEY (`FID_Film`, `FID_Actor`),
      FOREIGN KEY (`FID_Film`) REFERENCES `FILM`(`ID_FILM`) ON DELETE CASCADE,
      FOREIGN KEY (`FID_Actor`) REFERENCES `ACTOR`(`ID_Actor`) ON DELETE CASCADE
    ) ENGINE=InnoDB;

    INSERT INTO `GENRE` (`ID_Genre`, `title`) VALUES (1, 'Фантастика'), (2, 'Бойовик'), (3, 'Драма'), (4, 'Комедія') ON DUPLICATE KEY UPDATE `title`=`title`;
    INSERT INTO `ACTOR` (`ID_Actor`, `name`) VALUES (1, 'Кіану Рівз'), (2, 'Леонардо Ді Капріо'), (3, 'Бред Пітт'), (4, 'Меттью Макконахі') ON DUPLICATE KEY UPDATE `name`=`name`;
    
    INSERT INTO `FILM` (`ID_FILM`, `name`, `date`, `country`, `quality`, `resolution`, `codec`, `producer`, `director`, `carrier`) VALUES
    (1, 'Матриця', '1999-03-31', 'США', '1080p', '1920x1080', 'H.264', 'Джоел Сільвер', 'Лана Вачовскі', 'DVD'),
    (2, 'Початок', '2010-07-16', 'США, Великобританія', '2160p', '3840x2160', 'HEVC', 'Емма Томас', 'Крістофер Нолан', 'BR'),
    (3, 'Інтерстеллар', '2014-11-07', 'США, Великобританія', '1080p', '1920x1080', 'H.264', 'Емма Томас', 'Крістофер Нолан', 'BR'),
    (4, 'Бійцівський клуб', '1999-10-15', 'США, Німеччина', '720p', '1280x720', 'Xvid', 'Арт Лінсон', 'Девід Фінчер', 'CD')
    ON DUPLICATE KEY UPDATE `name`=`name`;

    INSERT INTO `FILM_GENRE` (`FID_Film`, `FID_Genre`) VALUES (1, 1), (1, 2), (2, 1), (2, 2), (3, 1), (3, 3), (4, 3) ON DUPLICATE KEY UPDATE `FID_Film`=`FID_Film`;
    INSERT INTO `FILM_ACTOR` (`FID_Film`, `FID_Actor`) VALUES (1, 1), (2, 2), (3, 4), (4, 3) ON DUPLICATE KEY UPDATE `FID_Film`=`FID_Film`;
    ";

    $pdo->exec($sql);
    echo "✔ Усі таблиці створено, дані успішно завантажено!";

} catch (PDOException $e) {
    echo "❌ Помилка: " . $e->getMessage();
}
?>