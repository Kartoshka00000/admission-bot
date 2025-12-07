-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Дек 03 2025 г., 17:59
-- Версия сервера: 8.0.30
-- Версия PHP: 8.1.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `admission`
--

-- --------------------------------------------------------

--
-- Структура таблицы `admins`
--

CREATE TABLE `admins` (
  `id` int NOT NULL,
  `username` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('superadmin','editor') DEFAULT 'editor',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `admins`
--

INSERT INTO `admins` (`id`, `username`, `password_hash`, `role`, `created_at`) VALUES
(3, 'admin', 'e10adc3949ba59abbe56e057f20f883e', 'superadmin', '2025-12-03 12:43:08'),
(4, 'editor1', 'ccefcf04c4a06c54b80c57a2f20d59f9', 'editor', '2025-12-03 12:43:08');

-- --------------------------------------------------------

--
-- Структура таблицы `applicants`
--

CREATE TABLE `applicants` (
  `id` int NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `exam_score` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `applicants`
--

INSERT INTO `applicants` (`id`, `full_name`, `email`, `password_hash`, `phone`, `birth_date`, `exam_score`, `created_at`) VALUES
(1, 'Иван Иванов', 'ivanov@example.com', '07480fb9e85b9396af06f006cf1c95024af2531c65fb505cfbd0add1e2f31573', '+77001234567', '2004-05-12', 120, '2025-12-03 13:18:51'),
(2, 'Мария Петрова', 'petrova@example.com', '07480fb9e85b9396af06f006cf1c95024af2531c65fb505cfbd0add1e2f31573', '+77007654321', '2003-11-02', 110, '2025-12-03 13:18:51'),
(3, 'Алексей Смирнов', 'smirnov@example.com', '07480fb9e85b9396af06f006cf1c95024af2531c65fb505cfbd0add1e2f31573', '+77009876543', '2004-02-20', 130, '2025-12-03 13:18:51'),
(4, 'Елена Кузнецова', 'kuznetsova@example.com', '07480fb9e85b9396af06f006cf1c95024af2531c65fb505cfbd0add1e2f31573', '+77005432109', '2003-08-15', 115, '2025-12-03 13:18:51'),
(5, 'Дмитрий Соколов', 'sokolov@example.com', '07480fb9e85b9396af06f006cf1c95024af2531c65fb505cfbd0add1e2f31573', '+77006789012', '2004-01-10', 125, '2025-12-03 13:18:51'),
(6, 'www', 'www@mail.ru', '$2y$10$LwJnJH5YiquY6Fj4RC1Tt.AYgD.lNVRm184QZUUfnE8SEd85r8.L.', '87775773256', '2025-12-18', 70, '2025-12-03 13:21:22');

-- --------------------------------------------------------

--
-- Структура таблицы `applications`
--

CREATE TABLE `applications` (
  `id` int NOT NULL,
  `applicant_id` int NOT NULL,
  `specialty_id` int NOT NULL,
  `status` enum('new','under_review','accepted','rejected') DEFAULT 'new',
  `comment` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `chat_history`
--

CREATE TABLE `chat_history` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `role` enum('user','bot') NOT NULL,
  `message` text NOT NULL,
  `model` varchar(50) DEFAULT NULL,
  `tokens_used` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `chat_history`
--

INSERT INTO `chat_history` (`id`, `user_id`, `role`, `message`, `model`, `tokens_used`, `created_at`) VALUES
(1, 6, 'user', 'ее', 'gpt-4o-mini', 0, '2025-12-03 16:54:03'),
(2, 6, 'bot', 'Ошибка AI', 'gpt-4o-mini', 0, '2025-12-03 16:54:03'),
(3, 6, 'user', 'какие есть специальности', 'gpt-4o-mini', 0, '2025-12-03 16:54:33'),
(4, 6, 'bot', 'Ошибка AI', 'gpt-4o-mini', 0, '2025-12-03 16:54:33'),
(5, 6, 'user', 'ппп', 'gpt-4o-mini', 0, '2025-12-03 17:04:45'),
(6, 6, 'bot', 'Ошибка AI', 'gpt-4o-mini', 0, '2025-12-03 17:04:45'),
(7, 6, 'user', 'лл', 'gpt-4o-mini', 0, '2025-12-03 17:05:22'),
(8, 6, 'bot', 'Ошибка AI', 'gpt-4o-mini', 0, '2025-12-03 17:05:22'),
(9, 6, 'user', 'в', 'gpt-4o-mini', 0, '2025-12-03 17:05:28'),
(10, 6, 'bot', 'Ошибка AI', 'gpt-4o-mini', 0, '2025-12-03 17:05:28'),
(11, 6, 'user', 'кикие есть специальности', 'deepseek-chat', 0, '2025-12-03 17:33:20'),
(12, 6, 'bot', 'Ошибка AI', 'deepseek-chat', 0, '2025-12-03 17:33:20'),
(13, 6, 'user', 'какие есть спецальности', 'deepseek-chat', 0, '2025-12-03 17:33:52'),
(14, 6, 'bot', 'Ошибка AI', 'deepseek-chat', 0, '2025-12-03 17:33:52'),
(15, 6, 'user', 'ты работаешь', 'deepseek-chat', 0, '2025-12-03 17:36:47'),
(16, 6, 'bot', 'Ошибка AI или ключ недействителен', 'deepseek-chat', 0, '2025-12-03 17:36:47'),
(17, 6, 'user', 'ты работаешь', 'deepseek-chat', 0, '2025-12-03 17:48:08'),
(18, 6, 'bot', 'Ошибка AI или ключ недействителен', 'deepseek-chat', 0, '2025-12-03 17:48:08'),
(19, 6, 'user', 'ты работаешь', 'deepseek-chat', 0, '2025-12-03 17:51:50'),
(20, 6, 'bot', 'Ошибка AI или ключ недействителен', 'deepseek-chat', 0, '2025-12-03 17:51:50'),
(21, 6, 'user', 'ты работаешь', 'deepseek-chat', 0, '2025-12-03 17:53:27'),
(22, 6, 'bot', 'Ошибка AI или ключ недействителен', 'deepseek-chat', 0, '2025-12-03 17:53:27'),
(23, 6, 'user', 'ты работашь', 'deepseek-chat', 0, '2025-12-03 17:55:20'),
(24, 6, 'bot', 'Ошибка AI или ключ недействителен', 'deepseek-chat', 0, '2025-12-03 17:55:20');

-- --------------------------------------------------------

--
-- Структура таблицы `faq`
--

CREATE TABLE `faq` (
  `id` int NOT NULL,
  `question` text NOT NULL,
  `answer` text NOT NULL,
  `category` varchar(100) DEFAULT 'Поступление'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `faq`
--

INSERT INTO `faq` (`id`, `question`, `answer`, `category`) VALUES
(1, 'Как подать документы на поступление в вуз?', 'Подать документы можно через приёмную комиссию в университете или онлайн через официальный портал.', 'Поступление'),
(2, 'Какие сроки приёма документов?', 'Приём документов обычно проходит с 20 июня по 25 августа. Точные даты уточняйте на сайте вуза.', 'Поступление'),
(3, 'Можно ли подать заявку на поступление онлайн?', 'Да, подача онлайн доступна через личный кабинет абитуриента.', 'Поступление'),
(4, 'Как узнать своё место в списке поступающих?', 'После подачи документов вы сможете отслеживать статус заявки в личном кабинете.', 'Поступление'),
(5, 'Какие документы нужны для подачи заявления?', 'Необходимы: удостоверение личности, аттестат, 3 фото 3x4, результаты ЕНТ, медицинская форма 075.', 'Документы'),
(6, 'Нужно ли приносить оригинал аттестата?', 'Оригинал требуется только после зачисления. На этапе подачи достаточно копии.', 'Документы'),
(7, 'Можно ли подать документы через доверенное лицо?', 'Да, это возможно при наличии нотариально заверенной доверенности.', 'Документы'),
(8, 'Какие экзамены необходимы для поступления?', 'Основным экзаменом является ЕНТ. На некоторые специальности требуются дополнительные внутренние экзамены.', 'Экзамены'),
(9, 'Нужен ли творческий экзамен?', 'Творческий экзамен необходим для специальностей: дизайн, журналистика, актёрское мастерство и другие.', 'Экзамены'),
(10, 'Сколько стоит обучение и какие есть способы оплаты?', 'Стоимость зависит от специальности. Оплатить можно по семестрам или в рассрочку.', 'Оплата');

-- --------------------------------------------------------

--
-- Структура таблицы `specialties`
--

CREATE TABLE `specialties` (
  `id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text,
  `min_score` int DEFAULT '0',
  `duration_years` int DEFAULT '4',
  `subjects` varchar(255) DEFAULT NULL,
  `demand` int DEFAULT '3'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `specialties`
--

INSERT INTO `specialties` (`id`, `name`, `description`, `min_score`, `duration_years`, `subjects`, `demand`) VALUES
(1, 'Программная инженерия', 'Подготовка специалистов для разработки программного обеспечения, мобильных приложений, систем автоматизации и высоконагруженных сервисов.', 95, 4, 'Математика, Информатика', 5),
(2, 'Информационные системы', 'Изучение проектирования, разработки и сопровождения корпоративных информационных систем, баз данных и аналитических платформ.', 90, 4, 'Математика, Информатика', 4),
(3, 'Кибербезопасность', 'Защита информационных систем от кибератак, анализ уязвимостей, разработка систем безопасности и криптографических решений.', 100, 4, 'Математика, Физика', 5),
(4, 'Экономика', 'Подготовка специалистов в области анализа рынков, финансов, управления и экономического прогнозирования.', 85, 4, 'Математика, География', 3),
(5, 'Бухгалтерский учет и аудит', 'Обучение финансовому учёту, аудиту, анализу данных и управлению бухгалтерскими процессами.', 75, 4, 'Математика, Обществознание', 4),
(6, 'Менеджмент', 'Подготовка руководителей и специалистов по управлению предприятиями, бизнес-процессами и персоналом.', 80, 4, 'Математика, Обществознание', 3),
(7, 'Маркетинг', 'Обучение методам продвижения продуктов, изучению потребителей, digital-маркетингу и разработке рекламных стратегий.', 78, 4, 'Математика, Обществознание', 4),
(8, 'Юриспруденция', 'Изучение правовой системы, законодательства, судебной практики и навыков юридического консультирования.', 88, 4, 'История, Обществознание', 4),
(9, 'Архитектура', 'Проектирование зданий, работа с архитектурными системами, 3D-моделирование и дизайн городской среды.', 82, 5, 'Черчение, История искусства', 3),
(10, 'Педагогика (Информатика)', 'Подготовка преподавателей по информатике, включающая работу с ИТ-инструментами, методиками преподавания и цифровыми технологиями обучения.', 70, 4, 'Информатика, Математика', 4);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Индексы таблицы `applicants`
--
ALTER TABLE `applicants`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `applicant_id` (`applicant_id`),
  ADD KEY `specialty_id` (`specialty_id`);

--
-- Индексы таблицы `chat_history`
--
ALTER TABLE `chat_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `faq`
--
ALTER TABLE `faq`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `specialties`
--
ALTER TABLE `specialties`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `applicants`
--
ALTER TABLE `applicants`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `chat_history`
--
ALTER TABLE `chat_history`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT для таблицы `faq`
--
ALTER TABLE `faq`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT для таблицы `specialties`
--
ALTER TABLE `specialties`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`applicant_id`) REFERENCES `applicants` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `applications_ibfk_2` FOREIGN KEY (`specialty_id`) REFERENCES `specialties` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `chat_history`
--
ALTER TABLE `chat_history`
  ADD CONSTRAINT `chat_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `applicants` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
