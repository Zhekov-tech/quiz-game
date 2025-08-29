CREATE DATABASE `quiz_game`;
USE `quiz_game`;
-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: localhost
-- Време на генериране: 31 март 2025 в 17:07
-- Версия на сървъра: 10.4.32-MariaDB
-- Версия на PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данни: `quiz_game`
--

-- --------------------------------------------------------

--
-- Структура на таблица `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Схема на данните от таблица `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `title`, `content`, `created_at`) VALUES
(1, 'Welkom bij onze blog!', 'Dit is de eerste blogpost.', '2025-03-30 06:33:35');

-- --------------------------------------------------------

--
-- Структура на таблица `questions`
--

CREATE TABLE `questions` (
  `id` int(11) NOT NULL,
  `question_text` text NOT NULL,
  `option_1` varchar(255) NOT NULL,
  `option_2` varchar(255) NOT NULL,
  `option_3` varchar(255) NOT NULL,
  `option_4` varchar(255) NOT NULL,
  `correct_option` tinyint(4) NOT NULL CHECK (`correct_option` between 1 and 4),
  `background` varchar(255) NOT NULL DEFAULT 'default_bg.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Схема на данните от таблица `questions`
--

INSERT INTO `questions` (`id`, `question_text`, `option_1`, `option_2`, `option_3`, `option_4`, `correct_option`, `background`) VALUES
(1, 'A new challenge arises. Choose wisely...', 'Path of Alcek', 'Path of Asparukh', 'Path of Bojan', 'Path of Kotrag', 2, 'background1.jpg'),
(2, 'The path is uncertain, but the brave will prevail.', 'Stay', 'Turn back', 'Move forward', 'Wait', 3, 'background2.jpg'),
(3, 'Shadows whisper secrets to those who listen...', 'Ignore', 'Listen', 'Run', 'Speak', 2, 'background3.jpg'),
(4, 'The stars guide those who dare to dream.', 'Follow them', 'Ignore them', 'Ask them', 'Sleep', 1, 'background4.jpg'),
(5, 'A door appears before you. What do you do?', 'Open it', 'Knock', 'Turn away', 'Wait', 2, 'background5.jpg'),
(6, 'A voice echoes in the distance...', 'Call back', 'Stay silent', 'Run', 'Hide', 3, 'background6.jpg'),
(7, 'The ground trembles beneath your feet.', 'Jump', 'Stand firm', 'Run', 'Crouch', 4, 'background7.jpg'),
(8, 'A mysterious figure offers you a choice...', 'Accept', 'Decline', 'Ask why', 'Walk away', 1, 'background8.jpg'),
(9, 'The wind carries an unknown message.', 'Listen closely', 'Ignore it', 'Follow the wind', 'Stay still', 2, 'background9.jpg'),
(10, 'You reach the final trial. What do you choose?', 'Courage', 'Wisdom', 'Strength', 'Compassion', 3, 'background10.jpg');

-- --------------------------------------------------------

--
-- Структура на таблица `scores`
--

CREATE TABLE `scores` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `score` int(11) NOT NULL DEFAULT 0,
  `quiz_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Структура на таблица `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_admin` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Схема на данните от таблица `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `created_at`, `is_admin`) VALUES
(2, 'admin', 'admin@example.com', '$2y$10$ErsP4mE8AHjZh2Zx6zeXCuWSCm4Hz0J6tUaLMotDfeWYbDWtx2N.S', '2025-03-16 10:17:24', 1);

--
-- Indexes for dumped tables
--

--
-- Индекси за таблица `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`);

--
-- Индекси за таблица `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`);

--
-- Индекси за таблица `scores`
--
ALTER TABLE `scores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индекси за таблица `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `scores`
--
ALTER TABLE `scores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Ограничения за дъмпнати таблици
--

--
-- Ограничения за таблица `scores`
--
ALTER TABLE `scores`
  ADD CONSTRAINT `scores_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
