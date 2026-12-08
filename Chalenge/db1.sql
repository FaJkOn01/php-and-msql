SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

SET NAMES utf8mb4;

--
-- Database: db1
--

CREATE TABLE `films` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `name` varchar(250) NOT NULL,
    `year` varchar(250) NOT NULL,
    `genre` varchar(250) NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Insert data
--

INSERT INTO `films`
('id', 'name', 'year', 'genre')
VALUES
(1, 'Batman', , 'batman', '2013', 'action'),



ALTER TABLE `films`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

COMMIT;