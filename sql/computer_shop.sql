-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Фев 27 2026 г., 11:02
-- Версия сервера: 8.0.30
-- Версия PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `computer_shop`
--

-- --------------------------------------------------------

--
-- Структура таблицы `contacts`
--

CREATE TABLE `contacts` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('new','read','replied') DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `phone`, `message`, `status`, `created_at`) VALUES
(1, 'test', 'test@mail.ru', '+79999999999', 'fdhgfsdbd', 'new', '2026-02-27 08:02:07');

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text,
  `image` varchar(255) DEFAULT 'default.jpg',
  `specs` text,
  `stock` int DEFAULT '10',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price`, `description`, `image`, `specs`, `stock`, `created_at`) VALUES
(1, 'Игровой компьютер \"Ultra\"', 'Игровые', '89990.00', 'Мощный игровой ПК для современных игр', '69a14dc022424_1.jpg', 'Intel Core i7, 16GB RAM, RTX 3060, 512GB SSD', 10, '2026-02-27 07:54:36'),
(2, 'Офисный компьютер \"Standard\"', 'Офисные', '34990.00', 'Надежный компьютер для работы', '69a14df272fab_2.webp', 'Intel Core i5, 8GB RAM, 256GB SSD', 10, '2026-02-27 07:54:36'),
(3, 'Ноутбук \"Travel\"', 'Ноутбуки', '45990.00', 'Легкий и производительный ноутбук', '69a14e1a769aa_3.webp', 'Intel Core i5, 8GB RAM, 512GB SSD, 15.6\"', 10, '2026-02-27 07:54:36'),
(4, 'Моноблок \"All-in-One\"', 'Моноблоки', '52990.00', 'Стильный моноблок для дома', '69a14e381db1a_4.webp', 'Intel Core i5, 16GB RAM, 1TB HDD, 23.8\"', 10, '2026-02-27 07:54:36'),
(5, 'Рабочая станция \"Pro\"', 'Профессиональные', '129990.00', 'Для профессиональных задач', '69a14e827759d_5.webp', 'AMD Ryzen 9, 32GB RAM, RTX 4070, 1TB SSD', 10, '2026-02-27 07:54:36'),
(6, 'Игровой ноутбук \"Gamer\"', 'Ноутбуки', '69990.00', 'Для настоящих геймеров', '69a14ea117b12_6.webp', 'Intel Core i7, 16GB RAM, RTX 3060, 17.3\"', 10, '2026-02-27 07:54:36');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
