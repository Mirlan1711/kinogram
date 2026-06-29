-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Июн 29 2026 г., 14:51
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `kinogram`
--

-- --------------------------------------------------------

--
-- Структура таблицы `actors`
--

CREATE TABLE `actors` (
  `actor_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `actors`
--

INSERT INTO `actors` (`actor_id`, `first_name`, `last_name`) VALUES
(1, 'Меган', 'Фокс'),
(2, 'Джон', 'Траволта'),
(3, 'Леонардо', 'ДиКаприо'),
(4, 'Джейсон', 'Стэйтем'),
(5, 'Брэд', 'Питт'),
(6, 'Tim', 'Robbins'),
(7, 'Morgan', 'Freeman'),
(8, 'Bob', 'Gunton'),
(9, 'Marlon', 'Brando'),
(10, 'Al', 'Pacino'),
(11, 'James', 'Caan'),
(12, 'Christian', 'Bale'),
(13, 'Heath', 'Ledger'),
(14, 'Aaron', 'Eckhart'),
(15, 'Robert', 'De Niro'),
(16, 'Robert', 'Duvall'),
(17, 'Henry', 'Fonda'),
(18, 'Lee', 'J. Cobb'),
(19, 'Martin', 'Balsam'),
(20, 'Liam', 'Neeson'),
(21, 'Ralph', 'Fiennes'),
(22, 'Ben', 'Kingsley'),
(23, 'Elijah', 'Wood'),
(24, 'Viggo', 'Mortensen'),
(25, 'Ian', 'McKellen'),
(26, 'John', 'Travolta'),
(27, 'Uma', 'Thurman'),
(28, 'Samuel', 'L. Jackson'),
(29, 'Orlando', 'Bloom'),
(30, 'Clint', 'Eastwood'),
(31, 'Eli', 'Wallach'),
(32, 'Lee', 'Van Cleef'),
(33, 'Tom', 'Hanks'),
(34, 'Robin', 'Wright'),
(35, 'Gary', 'Sinise'),
(36, 'Brad', 'Pitt'),
(37, 'Edward', 'Norton'),
(38, 'Meat', 'Loaf'),
(39, 'Leonardo', 'DiCaprio'),
(40, 'Joseph', 'Gordon-Levitt'),
(41, 'Elliot', 'Page'),
(42, 'Mark', 'Hamill'),
(43, 'Harrison', 'Ford'),
(44, 'Carrie', 'Fisher'),
(45, 'Keanu', 'Reeves'),
(46, 'Laurence', 'Fishburne'),
(47, 'Carrie-Anne', 'Moss'),
(48, 'Ray', 'Liotta'),
(49, 'Joe', 'Pesci'),
(50, 'Jack', 'Nicholson'),
(51, 'Louise', 'Fletcher'),
(52, 'Michael', 'Berryman'),
(53, 'Toshirô', 'Mifune'),
(54, 'Takashi', 'Shimura'),
(55, 'Keiko', 'Tsushima'),
(56, 'Kevin', 'Spacey'),
(57, 'Jodie', 'Foster'),
(58, 'Anthony', 'Hopkins'),
(59, 'Scott', 'Glenn'),
(60, 'Alexandre', 'Rodrigues'),
(61, 'Leandro', 'Firmino'),
(62, 'Matheus', 'Nachtergaele'),
(63, 'Roberto', 'Benigni'),
(64, 'Nicoletta', 'Braschi'),
(65, 'Giorgio', 'Cantarini'),
(66, 'Matt', 'Damon'),
(67, 'Tom', 'Sizemore'),
(68, 'Jean', 'Reno'),
(69, 'Gary', 'Oldman'),
(70, 'Natalie', 'Portman'),
(71, 'Miyu', 'Irino'),
(72, 'Rumi', 'Hiiragi'),
(73, 'Mari', 'Natsuki'),
(74, 'Matthew', 'McConaughey'),
(75, 'Anne', 'Hathaway'),
(76, 'Jessica', 'Chastain'),
(77, 'Michael', 'Clarke Duncan'),
(78, 'David', 'Morse'),
(79, 'Song', 'Kang-ho'),
(80, 'Lee', 'Sun-kyun'),
(81, 'Cho', 'Yeo-jeong'),
(82, 'Russell', 'Crowe'),
(83, 'Joaquin', 'Phoenix'),
(84, 'Connie', 'Nielsen'),
(85, 'Hugh', 'Jackman'),
(86, 'Scarlett', 'Johansson'),
(87, 'Michael', 'J. Fox'),
(88, 'Christopher', 'Lloyd'),
(89, 'Lea', 'Thompson'),
(90, 'Jamie', 'Foxx'),
(91, 'Christoph', 'Waltz'),
(92, 'Jonah', 'Hill'),
(93, 'Margot', 'Robbie'),
(94, 'Miles', 'Teller'),
(95, 'J.K.', 'Simmons'),
(96, 'Melissa', 'Benoist'),
(97, 'Zazie', 'Beetz'),
(98, 'Robert', 'Downey Jr.'),
(99, 'Chris', 'Evans'),
(100, 'Mark', 'Ruffalo'),
(101, 'Chris', 'Hemsworth'),
(102, 'Shameik', 'Moore'),
(103, 'Jake', 'Johnson'),
(104, 'Hailee', 'Steinfeld'),
(105, 'Anthony', 'Gonzalez'),
(106, 'Gael', 'García Bernal'),
(107, 'Benjamin', 'Bratt'),
(108, 'Ben', 'Burtt'),
(109, 'Elissa', 'Knight'),
(110, 'Jeff', 'Garlin'),
(111, 'Ryûnosuke', 'Kamiki'),
(112, 'Mone', 'Kamishiraishi'),
(113, 'Ryo', 'Narita'),
(114, 'Brie', 'Larson'),
(115, 'Ben', 'Mendelsohn'),
(116, 'Diane', 'Kruger'),
(117, 'Eli', 'Roth'),
(118, 'Matthew', 'Broderick'),
(119, 'Jeremy', 'Irons'),
(120, 'James', 'Earl Jones'),
(121, 'Tim', 'Allen'),
(122, 'Joan', 'Cusack'),
(123, 'David', 'Carradine'),
(124, 'Daryl', 'Hannah'),
(125, 'Sigourney', 'Weaver'),
(126, 'Michael', 'Biehn'),
(127, 'Carrie', 'Henn'),
(128, 'Al', 'Pachino'),
(129, 'Бейби', 'Джексон');

-- --------------------------------------------------------

--
-- Структура таблицы `collections`
--

CREATE TABLE `collections` (
  `collection_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `collections`
--

INSERT INTO `collections` (`collection_id`, `title`, `description`, `user_id`, `created_at`) VALUES
(1, 'Лучшие фильмы Тарантино', 'Подборка лучших фильмов великого режиссёра Квентина Тарантино.', 2, '2026-06-04 15:56:21'),
(2, 'Топ комедий 2010-х', 'Смешные фильмы для хорошего настроения.', 2, '2026-06-04 15:56:21'),
(3, 'Фильмы для сильных', 'качки', 4, '2026-06-22 17:04:00'),
(4, 'Фильмы для сильных', 'качки', 4, '2026-06-22 17:04:26'),
(5, 'ФЫВ', 'ВФЫВ', 4, '2026-06-22 17:10:40'),
(6, 'ЫВ', 'ВВЫ', 4, '2026-06-22 17:29:08'),
(7, 'Kill bill', 'все фильмы убить билла', 4, '2026-06-27 11:01:59');

-- --------------------------------------------------------

--
-- Структура таблицы `collection_film`
--

CREATE TABLE `collection_film` (
  `collection_id` int(11) NOT NULL,
  `film_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `collection_film`
--

INSERT INTO `collection_film` (`collection_id`, `film_id`) VALUES
(1, 1),
(1, 6),
(2, 4),
(4, 10),
(6, 46),
(7, 58);

-- --------------------------------------------------------

--
-- Структура таблицы `directors`
--

CREATE TABLE `directors` (
  `director_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `directors`
--

INSERT INTO `directors` (`director_id`, `first_name`, `last_name`) VALUES
(1, 'Квентин', 'Тарантино'),
(2, 'Кристофер', 'Нолан'),
(3, 'Гай', 'Ричи'),
(4, 'Дэвид', 'Финчер'),
(6, 'Lana', 'Wachowski'),
(7, 'Frank', 'Darabont'),
(8, 'Francis', 'Ford Coppola'),
(9, 'Christopher', 'Nolan'),
(10, 'Sidney', 'Lumet'),
(11, 'Steven', 'Spielberg'),
(12, 'Peter', 'Jackson'),
(13, 'Quentin', 'Tarantino'),
(14, 'Sergio', 'Leone'),
(15, 'Robert', 'Zemeckis'),
(16, 'David', 'Fincher'),
(17, 'Irvin', 'Kershner'),
(18, 'Martin', 'Scorsese'),
(19, 'Miloš', 'Forman'),
(20, 'Akira', 'Kurosawa'),
(21, 'Jonathan', 'Demme'),
(22, 'Kátia', 'Lund'),
(23, 'Roberto', 'Benigni'),
(24, 'Luc', 'Besson'),
(25, 'Hayao', 'Miyazaki'),
(26, 'Bong', 'Joon Ho'),
(27, 'Ridley', 'Scott'),
(28, 'Damien', 'Chazelle'),
(29, 'Todd', 'Phillips'),
(30, 'Anthony', 'Russo'),
(31, 'Bob', 'Persichetti'),
(32, 'Adrian', 'Molina'),
(33, 'Andrew', 'Stanton'),
(34, 'Makoto', 'Shinkai'),
(35, 'Anna', 'Boden'),
(36, 'Joss', 'Whedon'),
(37, 'Roger', 'Allers'),
(38, 'Lee', 'Unkrich'),
(39, 'James', 'Cameron'),
(40, 'Chris', 'Columbus');

-- --------------------------------------------------------

--
-- Структура таблицы `films`
--

CREATE TABLE `films` (
  `film_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `release_year` int(4) NOT NULL,
  `description` text DEFAULT NULL,
  `poster_url` varchar(255) DEFAULT NULL,
  `genre_id` int(11) NOT NULL,
  `director_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `films`
--

INSERT INTO `films` (`film_id`, `title`, `release_year`, `description`, `poster_url`, `genre_id`, `director_id`, `created_at`) VALUES
(1, 'Криминальное чтиво', 1994, 'История двух бандитов, связанных с криминальным миром.', 'pulp_fiction.jpg', 2, 1, '2026-06-04 15:53:44'),
(2, 'Начало', 2010, 'Вор, который крадёт идеи из снов.', 'inception.jpg', 5, 2, '2026-05-30 15:53:44'),
(3, 'Трансформеры: Месть падших', 2009, 'Битва автоботов и десептиконов.', 'transformers.jpg', 3, 3, '2026-05-25 15:53:44'),
(4, 'Джентльмены', 2019, 'Американский эмигрант в Лондоне.', 'gentlemen.jpg', 1, 3, '2026-06-02 15:53:44'),
(5, 'Бойцовский клуб', 1999, 'Сотрудник офиса встречает таинственного Тайлера.', 'fightclub.jpg', 2, 4, '2026-05-20 15:53:44'),
(6, 'Омерзительная восьмерка', 2015, 'Охотники за головами в снегах Вайоминга.', 'hateful_eight.jpg', 2, 1, '2026-06-01 15:53:44'),
(7, 'Интерстеллар', 2014, 'Группа исследователей отправляется через червоточину в космическое путешествие, чтобы найти новое пригодное для жизни место для человечества.', 'interstellar.jpg', 5, 2, '2026-06-04 16:25:08'),
(8, 'V значит Вендетта', 2005, 'В тоталитарном будущем Британии таинственный мститель в маске Гая Фокса ведёт революционную борьбу против правительства.', 'vendetta.jpg', 2, 4, '2026-06-04 16:43:43'),
(10, 'The Matrix', 1999, 'Thomas A. Anderson is a man living two lives. By day he is an average computer programmer and by night a hacker known as Neo. Neo has always questioned his reality, but the truth is far beyond his imagination. Neo finds himself targeted by the police when he is contacted by Morpheus, a legendary computer hacker branded a terrorist by the government. As a rebel against the machines, Neo must confront the agents: super-powerful computer programs devoted to stopping Neo and the entire human rebellion.', 'https://m.media-amazon.com/images/M/MV5BN2NmN2VhMTQtMDNiOS00NDlhLTliMjgtODE2ZTY0ODQyNDRhXkEyXkFqcGc@._V1_QL75_UX380_CR0,4,380,562_.jpg', 7, 6, '2026-06-22 17:04:44'),
(11, 'The Shawshank Redemption', 1994, 'Chronicles the experiences of a formerly successful banker as a prisoner in the gloomy jailhouse of Shawshank after being found guilty of a crime he did not commit. The film portrays the man\'s unique way of dealing with his new, torturous life; along the way he befriends a number of fellow prisoners, most notably a wise long-term inmate named Red.', 'https://m.media-amazon.com/images/M/MV5BMDAyY2FhYjctNDc5OS00MDNlLThiMGUtY2UxYWVkNGY2ZjljXkEyXkFqcGc@._V1_QL75_UX380_CR0,4,380,562_.jpg', 8, 7, '2026-06-26 13:25:56'),
(12, 'The Godfather', 1972, 'The Godfather \"Don\" Vito Corleone is the head of the Corleone mafia family in New York. He is at the event of his daughter\'s wedding. Michael, Vito\'s youngest son and a decorated WWII Marine is also present at the wedding. Michael seems to be uninterested in being a part of the family business. Vito is a powerful man, and is kind to all those who give him respect but is ruthless against those who do not. But when a powerful and treacherous rival wants to sell drugs and needs the Don\'s influence for the same, Vito refuses to do it. What follows is a clash between Vito\'s fading old values and the new ways which may cause Michael to do the thing he was most reluctant in doing and wage a mob war against all the other mafia families which could tear the Corleone family apart.', 'https://m.media-amazon.com/images/M/MV5BNGEwYjgwOGQtYjg5ZS00Njc1LTk2ZGEtM2QwZWQ2NjdhZTE5XkEyXkFqcGc@._V1_QL75_UY562_CR8,0,380,562_.jpg', 9, 8, '2026-06-26 13:25:56'),
(13, 'The Dark Knight', 2008, 'Set within a year after the events of Batman Begins (2005), Batman, Lieutenant James Gordon, and new District Attorney Harvey Dent successfully begin to round up the criminals that plague Gotham City, until a mysterious and sadistic criminal mastermind known only as \"The Joker\" appears in Gotham, creating a new wave of chaos. Batman\'s struggle against The Joker becomes deeply personal, forcing him to \"confront everything he believes\" and improve his technology to stop him. A love triangle develops between Bruce Wayne, Dent, and Rachel Dawes.', 'https://m.media-amazon.com/images/M/MV5BMTMxNTMwODM0NF5BMl5BanBnXkFtZTcwODAyMTk2Mw@@._V1_QL75_UX380_CR0,0,380,562_.jpg', 7, 9, '2026-06-26 13:25:57'),
(14, 'The Godfather Part II', 1974, 'The continuing saga of the Corleone crime family tells the story of a young Vito Corleone growing up in Sicily and in 1910s New York; and follows Michael Corleone in the 1950s as he attempts to expand the family business into Las Vegas, Hollywood and Cuba.', 'https://m.media-amazon.com/images/M/MV5BMDIxMzBlZDktZjMxNy00ZGI4LTgxNDEtYWRlNzRjMjJmOGQ1XkEyXkFqcGc@._V1_QL75_UX380_CR0,4,380,562_.jpg', 9, 8, '2026-06-26 13:25:57'),
(15, '12 Angry Men', 1957, 'The defense and the prosecution have rested, and the jury is filing into the jury room to decide if a young man is guilty or innocent of murdering his father. What begins as an open-and-shut case of murder soon becomes a detective story that presents a succession of clues creating doubt, and a mini-drama of each of the jurors\' prejudices and preconceptions about the trial, the accused, AND each other. Based on the play, all of the action takes place on the stage of the jury room.', 'https://m.media-amazon.com/images/M/MV5BYjE4NzdmOTYtYjc5Yi00YzBiLWEzNDEtNTgxZGQ2MWVkN2NiXkEyXkFqcGc@._V1_QL75_UX380_CR0,11,380,562_.jpg', 9, 10, '2026-06-26 13:25:57'),
(16, 'Schindler\'s List', 1994, 'Oskar Schindler is a vain and greedy German businessman who becomes an unlikely humanitarian amid the barbaric German Nazi reign when he feels compelled to turn his factory into a refuge for Jews. Based on the true story of Oskar Schindler who managed to save about 1100 Jews from being gassed at the Auschwitz concentration camp, it is a testament to the good in all of us.', 'https://m.media-amazon.com/images/M/MV5BNjM1ZDQxYWUtMzQyZS00MTE1LWJmZGYtNGUyNTdlYjM3ZmVmXkEyXkFqcGc@._V1_QL75_UX380_CR0,4,380,562_.jpg', 10, 11, '2026-06-26 13:25:58'),
(17, 'The Lord of the Rings: The Return of the King', 2003, 'The final confrontation between the forces of good and evil fighting for control of the future of Middle-earth. Frodo and Sam reach Mordor in their quest to destroy the One Ring, while Aragorn leads the forces of good against Sauron\'s evil army at the stone city of Minas Tirith.', 'https://m.media-amazon.com/images/M/MV5BMTZkMjBjNWMtZGI5OC00MGU0LTk4ZTItODg2NWM3NTVmNWQ4XkEyXkFqcGc@._V1_QL75_UX380_CR0,0,380,562_.jpg', 11, 12, '2026-06-26 13:25:58'),
(18, 'Pulp Fiction', 1994, 'Jules Winnfield (Samuel L. Jackson) and Vincent Vega (John Travolta) are two hitmen who are out to retrieve a suitcase stolen from their employer, mob boss Marsellus Wallace (Ving Rhames). Wallace has also asked Vincent to take his wife Mia (Uma Thurman) out a few days later when Wallace himself will be out of town. Butch Coolidge (Bruce Willis) is an aging boxer who is paid by Wallace to lose his fight. The lives of these seemingly unrelated people are woven together comprising of a series of funny, bizarre and uncalled-for incidents.', 'https://m.media-amazon.com/images/M/MV5BYTViYTE3ZGQtNDBlMC00ZTAyLTkyODMtZGRiZDg0MjA2YThkXkEyXkFqcGc@._V1_QL75_UY562_CR3,0,380,562_.jpg', 9, 13, '2026-06-26 13:25:58'),
(19, 'The Lord of the Rings: The Fellowship of the Ring', 2001, 'An ancient Ring thought lost for centuries has been found, and through a strange twist of fate has been given to a small Hobbit named Frodo. When Gandalf discovers the Ring is in fact the One Ring of the Dark Lord Sauron, Frodo must make an epic quest to Mount Doom in order to destroy it. However, he does not go alone. He is joined by Gandalf, Legolas the elf, Gimli the Dwarf, Aragorn, Boromir, and his three Hobbit friends Merry, Pippin, and Samwise. Through mountains, snow, darkness, forests, rivers and plains, facing evil and danger at every corner the Fellowship of the Ring must go. Their quest to destroy the One Ring is the only hope for the end of the Dark Lords reign.', 'https://m.media-amazon.com/images/M/MV5BNzIxMDQ2YTctNDY4MC00ZTRhLTk4ODQtMTVlOWY4NTdiYmMwXkEyXkFqcGc@._V1_QL75_UX380_CR0,1,380,562_.jpg', 11, 12, '2026-06-26 13:25:59'),
(20, 'The Good, the Bad and the Ugly', 1967, 'During the American Civil War, three men set off to find $200,000.00 in buried gold coins. Tuco and Blondie have known each other for some time, having used the reward on Tuco\'s head as a way of earning money. They come across a dying man, Bill Carson, who tells them of a treasure in gold coins. By chance, he reveals the name of the cemetery and the name of the grave where the gold is buried. Now rivals, the two men have good reason to keep each other alive. The third man, Angel Eyes, hears of the gold stash from someone he\'s been hired to kill. All he knows is to look for someone named Bill Carson. The three ultimately meet in a showdown that takes place amid a major battle between Confederate and Union forces.', 'https://m.media-amazon.com/images/M/MV5BMWM5ZjQxM2YtNDlmYi00ZDNhLWI4MWUtN2VkYjBlMTY1ZTkwXkEyXkFqcGc@._V1_QL75_UX380_CR0,4,380,562_.jpg', 11, 14, '2026-06-26 13:25:59'),
(21, 'Forrest Gump', 1994, 'Forrest Gump is a simple man with a low I.Q. but good intentions. He is running through childhood with his best and only friend Jenny. His \'mama\' teaches him the ways of life and leaves him to choose his destiny. Forrest joins the army for service in Vietnam, finding new friends called Dan and Bubba, he wins medals, creates a famous shrimp fishing fleet, inspires people to jog, starts a ping-pong craze, creates the smiley, writes bumper stickers and songs, donates to people and meets the president several times. However, this is all irrelevant to Forrest who can only think of his childhood sweetheart Jenny Curran, who has messed up her life. Although in the end all he wants to prove is that anyone can love anyone.', 'https://m.media-amazon.com/images/M/MV5BNDYwNzVjMTItZmU5YS00YjQ5LTljYjgtMjY2NDVmYWMyNWFmXkEyXkFqcGc@._V1_QL75_UY562_CR4,0,380,562_.jpg', 8, 15, '2026-06-26 13:25:59'),
(22, 'Fight Club', 1999, 'A nameless first-person narrator attends support groups in an attempt to subdue his emotional state and relieve his insomniac state. When he meets Marla, another fake attendee of support groups, his life seems to become a little more bearable. However, when he associates himself with Tyler he is dragged into an underground fight club and soap-making scheme. Together the two men spiral out of control and engage in competitive rivalry for love and power.', 'https://m.media-amazon.com/images/M/MV5BOTgyOGQ1NDItNGU3Ny00MjU3LTg2YWEtNmEyYjBiMjI1Y2M5XkEyXkFqcGc@._V1_QL75_UX380_CR0,4,380,562_.jpg', 9, 16, '2026-06-26 13:26:00'),
(23, 'Inception', 2010, 'Dom Cobb is a skilled thief, the absolute best in the dangerous art of extraction, stealing valuable secrets from deep within the subconscious during the dream state, when the mind is at its most vulnerable. Cobb\'s rare ability has made him a coveted player in this treacherous new world of corporate espionage, but it has also made him an international fugitive and cost him everything he has ever loved. Now Cobb is being offered a chance at redemption. One last job could give him his life back but only if he can accomplish the impossible, inception. Instead of the perfect heist, Cobb and his team of specialists have to pull off the reverse: their task is not to steal an idea, but to plant one. If they succeed, it could be the perfect crime. But no amount of careful planning or expertise can prepare the team for the dangerous enemy that seems to predict their every move. An enemy that only Cobb could have seen coming.', 'https://m.media-amazon.com/images/M/MV5BMjAxMzY3NjcxNF5BMl5BanBnXkFtZTcwNTI5OTM0Mw@@._V1_QL75_UX380_CR0,0,380,562_.jpg', 7, 9, '2026-06-26 13:26:01'),
(24, 'The Lord of the Rings: The Two Towers', 2002, 'The continuing quest of Frodo and the Fellowship to destroy the One Ring. Frodo and Sam discover they are being followed by the mysterious Gollum. Aragorn, the Elf archer Legolas, and Gimli the Dwarf encounter the besieged Rohan kingdom, whose once great King Theoden has fallen under Saruman\'s deadly spell.', 'https://m.media-amazon.com/images/M/MV5BMGQxMDdiOWUtYjc1Ni00YzM1LWE2NjMtZTg3Y2JkMjEzMTJjXkEyXkFqcGc@._V1_QL75_UX380_CR0,14,380,562_.jpg', 11, 12, '2026-06-26 13:26:01'),
(25, 'Star Wars: Episode V - The Empire Strikes Back', 1980, 'Luke Skywalker, Han Solo, Princess Leia and Chewbacca face attack by the Imperial forces and its AT-AT walkers on the ice planet Hoth. While Han and Leia escape in the Millennium Falcon, Luke travels to Dagobah in search of Yoda. Only with the Jedi Master\'s help will Luke survive when the Dark Side of the Force beckons him into the ultimate duel with Darth Vader.', 'https://m.media-amazon.com/images/M/MV5BMTkxNGFlNDktZmJkNC00MDdhLTg0MTEtZjZiYWI3MGE5NWIwXkEyXkFqcGc@._V1_SX300.jpg', 7, 17, '2026-06-26 13:26:02'),
(26, 'GoodFellas', 1990, 'Henry Hill recounts his life in the mob, from his teenage years to his eventual downfall. Immersed in organized crime, he experiences wealth, power, and violence alongside friends Jimmy Conway and Tommy DeVito. The film blends crime, drama, and dark humor, exploring loyalty, ambition, betrayal, and the consequences of criminal life. Themes of family, morality, and the fleeting nature of power underpin the story.', 'https://m.media-amazon.com/images/M/MV5BN2E5NzI2ZGMtY2VjNi00YTRjLWI1MDUtZGY5OWU1MWJjZjRjXkEyXkFqcGc@._V1_QL75_UX380_CR0,3,380,562_.jpg', 10, 18, '2026-06-26 13:26:03'),
(27, 'One Flew Over the Cuckoo\'s Nest', 1975, 'McMurphy has a criminal past and has once again gotten himself into trouble and is sentenced by the court. To escape labor duties in prison, McMurphy pleads insanity and is sent to a ward for the mentally unstable. Once here, McMurphy both endures and stands witness to the abuse and degradation of the oppressive Nurse Ratched, who gains superiority and power through the flaws of the other inmates. McMurphy and the other inmates band together to make a rebellious stance against the atrocious Nurse.', 'https://m.media-amazon.com/images/M/MV5BYjBkMjgzMzYtNzRiMS00NDc3LWE4YTUtZjYxYjZhNjNhYzhhXkEyXkFqcGc@._V1_QL75_UX380_CR0,1,380,562_.jpg', 8, 19, '2026-06-26 13:26:04'),
(28, 'Seven Samurai', 1954, 'A veteran samurai, who has fallen on hard times, answers a village\'s request for protection from bandits. He gathers 6 other samurai to help him, and they teach the townspeople how to defend themselves, and they supply the samurai with three small meals a day. The film culminates in a giant battle when 40 bandits attack the village.', 'https://m.media-amazon.com/images/M/MV5BZjliMWExOTMtZDQ3ZS00NWU3LWIyN2EtMjllNzk3ZTNlYzg4XkEyXkFqcGc@._V1_SX300.jpg', 7, 20, '2026-06-26 13:26:04'),
(29, 'Seven', 1995, 'Taking place in a nameless city, Se7en follows the story of two homicide detectives tracking down a sadistic serial killer who chooses his victims according to the seven deadly sins. Brad Pitt stars as Detective David Mills, a hopeful but naive rookie who finds himself partnered with veteran Detective William Somerset (Morgan Freeman). Together they trace the killer\'s every step, witnessing the aftermath of his horrific crimes one by one as the victims pile up in rapid succession, all the while moving closer to a gruesome fate neither of them could have predicted.', 'https://m.media-amazon.com/images/M/MV5BY2IzNzMxZjctZjUxZi00YzAxLTk3ZjMtODFjODdhMDU5NDM1XkEyXkFqcGc@._V1_QL75_UX380_CR0,16,380,562_.jpg', 9, 16, '2026-06-26 13:26:04'),
(30, 'The Silence of the Lambs', 1991, 'F.B.I. trainee Clarice Starling (Jodie Foster) works hard to advance her career, while trying to hide or put behind her West Virginia roots, of which if some knew, would automatically classify her as being backward or white trash. After graduation, she aspires to work in the agency\'s Behavioral Science Unit under the leadership of Jack Crawford (Scott Glenn). While she is still a trainee, Crawford asks her to question Dr. Hannibal Lecter (Sir Anthony Hopkins), a psychiatrist imprisoned, thus far, for eight years in maximum security isolation for being a serial killer who cannibalized his victims. Clarice is able to figure out the assignment is to pick Lecter\'s brains to help them solve another serial murder case, that of someone coined by the media as \"Buffalo Bill\" (Ted Levine), who has so far killed five victims, all located in the eastern U.S., all young women, who are slightly overweight (especially around the hips), all who were drowned in natural bodies of water, and all who were stripped of large swaths of skin. She also figures that Crawford chose her, as a woman, to be able to trigger some emotional response from Lecter. After speaking to Lecter for the first time, she realizes that everything with him will be a psychological game, with her often having to read between the very cryptic lines he provides. She has to decide how much she will play along, as his request in return for talking to him is to expose herself emotionally to him. The case takes a more dire turn when a sixth victim is discovered, this one from who they are able to retrieve a key piece of evidence, if Lecter is being forthright as to its meaning. A potential seventh victim is high profile Catherine Martin (Brooke Smith), the daughter of Senator Ruth Martin (Diane Baker), which places greater scrutiny on the case as they search for a hopefully still alive Catherine. Who may factor into what happens is Dr. Frederick Chilton (Anthony Heald), the warden at the prison, an opportunist who sees the higher profile with Catherine, meaning a higher profile for himself if he can insert himself successfully into the proceedings.', 'https://m.media-amazon.com/images/M/MV5BNDdhOGJhYzctYzYwZC00YmI2LWI0MjctYjg4ODdlMDExYjBlXkEyXkFqcGc@._V1_QL75_UY562_CR1,0,380,562_.jpg', 9, 21, '2026-06-26 13:26:05'),
(31, 'City of God', 2004, 'Brazil, 1960s, City of God. The Tender Trio robs motels and gas trucks. Younger kids watch and learn well...too well. 1970s: Li\'l Zé has prospered very well and owns the city. He causes violence and fear as he wipes out rival gangs without mercy. His best friend Bené is the only one to keep him on the good side of sanity. Rocket has watched these two gain power for years, and he wants no part of it. he keeps getting swept up in the madness. All he wants to do is take pictures. 1980s: Things are out of control between the last two remaining gangs...will it ever end? Welcome to the City of God.', 'https://m.media-amazon.com/images/M/MV5BYjY4NGI5OTUtY2ZlZS00Zjk4LTk5N2MtN2JmYWVjNGNmMGRlXkEyXkFqcGc@._V1_QL75_UY562_CR1,0,380,562_.jpg', 9, 22, '2026-06-26 13:26:05'),
(32, 'Life Is Beautiful', 1997, 'In 1930s Italy, a carefree Jewish waiter-turned-bookseller named Guido starts a fairy tale life by courting and marrying a lovely woman teacher named Dora. Guido and Dora have a son named Joshua and live happily together until the forced deportation of the town\'s Jewish population in cattle cars. Dora, while not required to be deported, volunteers to leave with her family, and they are all forced to live in a concentration camp. In an attempt to hold his family together and help his son survive the horrors of a concentration camp, Guido imagines that the Holocaust is a game and that the grand prize for winning is a tank.', 'https://m.media-amazon.com/images/M/MV5BZTBhOGYzZjQtYzE0Mi00MGIwLWE0MWYtNzMxNTM2OTFkM2NjXkEyXkFqcGc@._V1_QL75_UX380_CR0,2,380,562_.jpg', 12, 23, '2026-06-26 13:26:06'),
(33, 'Saving Private Ryan', 1998, 'Opening with the Allied invasion of Normandy on 6 June 1944, members of the 2nd Ranger Battalion under Cpt. Miller fight ashore to secure a beachhead. Amidst the fighting, two brothers are killed in action. Earlier in New Guinea, a third brother is KIA. Their mother, Mrs. Ryan, is to receive all three of the grave telegrams on the same day. The United States Army Chief of Staff, George C. Marshall, is given an opportunity to alleviate some of her grief when he learns of a fourth brother, Private James Ryan, and decides to send out 8 men (Cpt. Miller and select members from 2nd Rangers) to find him and bring him back home to his mother...', 'https://m.media-amazon.com/images/M/MV5BZGZhZGQ1ZWUtZTZjYS00MDJhLWFkYjctN2ZlYjE5NWYwZDM2XkEyXkFqcGc@._V1_QL75_UY562_CR1,0,380,562_.jpg', 8, 11, '2026-06-26 13:26:06'),
(34, 'Léon: The Professional', 1994, 'After her father, step-mother, step-sister and little brother are killed by her father\'s employers, the 12-year-old daughter of an abject drug dealer manages to take refuge in the apartment of a professional hitman who at her request teaches her the methods of his job so she can take her revenge on the corrupt DEA agent who ruined her life by killing her beloved brother.', 'https://m.media-amazon.com/images/M/MV5BNGRkYTNhOWQtYmI0Ni00MjZhLWJmMzAtMTA2Mjg4NGNiNDU0XkEyXkFqcGc@._V1_QL75_UX380_CR0,2,380,562_.jpg', 7, 24, '2026-06-26 13:26:07'),
(35, 'Spirited Away', 2003, 'The fanciful adventures of a ten-year-old girl named Chihiro, who discovers a secret world when she and her family get lost and venture through a hillside tunnel. When her parents undergo a mysterious transformation, Chihiro must fend for herself as she encounters strange spirits, assorted creatures and a grumpy sorceress who seeks to prevent her from returning to the human world.', 'https://m.media-amazon.com/images/M/MV5BNTEyNmEwOWUtYzkyOC00ZTQ4LTllZmUtMjk0Y2YwOGUzYjRiXkEyXkFqcGc@._V1_QL75_UX380_CR0,0,380,562_.jpg', 13, 25, '2026-06-26 13:26:07'),
(36, 'Interstellar', 2014, 'In the near future around the American Midwest, Cooper, an ex-science engineer and pilot, is tied to his farming land with his daughter Murph and son Tom. As devastating sandstorms ravage Earth\'s crops, the people of Earth realize their life here is coming to an end as food begins to run out. Eventually stumbling upon a N.A.S.A. base 6 hours from Cooper\'s home, he is asked to go on a daring mission with a few other scientists into a wormhole because of Cooper\'s scientific intellect and ability to pilot aircraft unlike the other crew members. In order to find a new home while Earth decays, Cooper must decide to either stay, or risk never seeing his children again in order to save the human race by finding another habitable planet.', 'https://m.media-amazon.com/images/M/MV5BYzdjMDAxZGItMjI2My00ODA1LTlkNzItOWFjMDU5ZDJlYWY3XkEyXkFqcGc@._V1_QL75_UX380_CR0,0,380,562_.jpg', 11, 9, '2026-06-26 13:26:07'),
(37, 'The Green Mile', 1999, 'Based on Stephen King\'s 1996 novel of the same name. Stars Tom Hanks as a death row corrections officer during the U.S. Great Depression who witnesses supernatural events that occur after an enigmatic inmate (Michael Clarke Duncan) is brought to his facility.', 'https://m.media-amazon.com/images/M/MV5BMTUxMzQyNjA5MF5BMl5BanBnXkFtZTYwOTU2NTY3._V1_QL75_UX380_CR0,0,380,562_.jpg', 9, 7, '2026-06-26 13:26:08'),
(38, 'Parasite', 2019, 'The Kims - mother and father Chung-sook and Ki-taek, and their young adult offspring, son Ki-woo and daughter Ki-jung - are a poor family living in a shabby and cramped half basement apartment in a busy lower working class commercial district of Seoul. Without even knowing it, they, especially Mr. and Mrs. Kim, literally smell of poverty. Often as a collective, they perpetrate minor scams to get by, and even when they have jobs, they do the minimum work required. Ki-woo is the one who has dreams of getting out of poverty by one day going to university. Despite not having that university education, Ki-woo is chosen by his university student friend Min, who is leaving to go to school, to take over his tutoring job to Park Da-hye, who Min plans to date once he returns to Seoul and she herself is in university. The Parks are a wealthy family who for four years have lived in their modernistic house designed by and the former residence of famed architect Namgoong. While Mr. and Mrs. Park are all about status, Mrs. Park has a flighty, simpleminded mentality and temperament, which Min tells Ki-woo to feel comfortable in lying to her about his education to get the job. In getting the job, Ki-woo further learns that Mrs. Park is looking for an art therapist for the Parks\' adolescent son, Da-song, Ki-woo quickly recommending his professional art therapist friend \"Jessica\", really Ki-jung who he knows can pull off the scam in being the easiest liar of the four Kims. In Ki-woo also falling for Da-hye, he begins to envision himself in that house, and thus the Kims as a collective start a plan for all the Kims, like Ki-jung using assumed names, to replace existing servants in the Parks\' employ in orchestrating reasons for them to be fired. The most difficult to get rid of may be Moon-gwang, the Parks\' housekeeper who literally came with the house - she Namgoong\'s housekeeper when he lived there - and thus knows all the little nooks and crannies of it better than the Parks themselves. The question then becomes how far the Kims can take this scam in their quest to become their version of the Parks.', 'https://m.media-amazon.com/images/M/MV5BYjk1Y2U4MjQtY2ZiNS00OWQyLWI3MmYtZWUwNmRjYWRiNWNhXkEyXkFqcGc@._V1_SX300.jpg', 8, 26, '2026-06-26 13:26:08'),
(39, 'Gladiator', 2000, 'Maximus is a powerful Roman general, loved by the people and the aging Emperor, Marcus Aurelius. Before his death, the Emperor chooses Maximus to be his heir over his own son, Commodus, and a power struggle leaves Maximus and his family condemned to death. The powerful general is captured and put into the Gladiator games until he dies. The only desire that fuels him now is the chance to rise to the top so that he will be able to look into the eyes of the man who will feel his revenge.', 'https://m.media-amazon.com/images/M/MV5BYWQ4YmNjYjEtOWE1Zi00Y2U4LWI4NTAtMTU0MjkxNWQ1ZmJiXkEyXkFqcGc@._V1_QL75_UX380_CR0,0,380,562_.jpg', 7, 27, '2026-06-26 13:26:08'),
(40, 'The Departed', 2006, 'In this crime-action tour de force, the South Boston state police force is waging war on Irish-American organized crime. Young undercover cop Billy Costigan is assigned to infiltrate the mob syndicate run by gangland chief Frank Costello. While Billy quickly gains Costello\'s confidence, Colin Sullivan, a hardened young criminal who has infiltrated the state police as an informer for the syndicate, is rising to a position of power in the Special Investigation Unit. Each man becomes deeply consumed by their double lives, gathering information about the plans and counter-plans of the operations they have penetrated. But when it becomes clear to both the mob and the police that there is a mole in their midst, Billy and Colin are suddenly in danger of being caught and exposed to the enemy - and each must race to uncover the identity of the other man in time to save themselves. But is either willing to turn on their friends and comrades they\'ve made during their long stints undercover?', 'https://m.media-amazon.com/images/M/MV5BMTI1MTY2OTIxNV5BMl5BanBnXkFtZTYwNjQ4NjY3._V1_QL75_UY562_CR0,0,380,562_.jpg', 9, 18, '2026-06-26 13:26:09'),
(41, 'The Prestige', 2006, 'Set in London in the 1800s, two rival magicians read each others diary containing the secrets of their magic tricks and personal life. As we go back in time when the diaries were written, both magicians become obsessed with their rival\'s best trick. The tricks, as shown to the audience, look the same, but neither magician can figure out how his opponent does it.', 'https://m.media-amazon.com/images/M/MV5BMTM3MzQ5MjQ5OF5BMl5BanBnXkFtZTcwMTQ3NzMzMw@@._V1_QL75_UY562_CR0,0,380,562_.jpg', 8, 9, '2026-06-26 13:26:09'),
(42, 'Back to the Future', 1985, 'Marty McFly, a typical American teenager of the Eighties, is accidentally sent back to 1955 in a plutonium-powered DeLorean \"time machine\" invented by a slightly mad scientist. During his often hysterical, always amazing trip back in time, Marty must make sure his teenage parents-to-be meet and fall in love to get back to the future.', 'https://m.media-amazon.com/images/M/MV5BZmM3ZjE0NzctNjBiOC00MDZmLTgzMTUtNGVlOWFlOTNiZDJiXkEyXkFqcGc@._V1_QL75_UX380_CR0,14,380,562_.jpg', 11, 15, '2026-06-26 13:26:09'),
(43, 'Django Unchained', 2012, 'In 1858, a bounty hunter named King Schultz seeks out a slave named Django and buys him because he needs him to find some men he is looking for. After finding them, Django wants to find his wife, Broomhilda, who, along with him, was sold separately by his former owner for trying to escape. Schultz offers to help him if he chooses to stay with him and be his partner. Eventually they learn that she was sold to a plantation in Mississippi. Knowing they can\'t just go in and say they want her, they come up with a plan so that the owner will welcome them into his home and they can find a way.', 'https://m.media-amazon.com/images/M/MV5BMjIyNTQ5NjQ1OV5BMl5BanBnXkFtZTcwODg1MDU4OA@@._V1_QL75_UX380_CR0,0,380,562_.jpg', 8, 13, '2026-06-26 13:26:10'),
(44, 'The Wolf of Wall Street', 2013, 'Jordan Belfort (DiCaprio) is Long Island penny stockbroker who serves almost two years in prison for refusing to co-operate in a huge 1990s securities fraud case that involved widespread corruption on Wall Street and in the corporate banking world, including mob infiltration.', 'https://m.media-amazon.com/images/M/MV5BMjIxMjgxNTk0MF5BMl5BanBnXkFtZTgwNjIyOTg2MDE@._V1_QL75_UX380_CR0,0,380,562_.jpg', 10, 18, '2026-06-26 13:26:11'),
(45, 'Whiplash', 2014, 'Nineteen year old Andrew Niemann wants to be the greatest jazz drummer in the world, in a league with Buddy Rich. This goal is despite not coming from a pedigree of greatest, musical or otherwise, with Jim, his high school teacher father, being a failed writer. Andrew is starting his first year at Shaffer Conservatory of Music, the best music school in the United States. At Shaffer, being the best means being accepted to study under Terence Fletcher and being asked to play in his studio band, which represents the school at jazz competitions. Based on their less than positive first meeting, Andrew is surprised that Fletcher asks him to join the band, albeit in the alternate drummer position which he is more than happy to do initially. Andrew quickly learns that Fletcher operates on fear and intimidation, never settling for what he considers less than the best each and every time. Being the best in Fletcher\'s mind does not only entail playing well, but knowing that you\'re playing well and if not what you\'re doing wrong. His modus operandi creates an atmosphere of fear and of every man or woman for him/herself within the band. Regardless, Andrew works hard to be the best. He has to figure out his life priorities and what he is willing to sacrifice to be the best. The other question becomes how much emotional abuse he will endure by Fletcher to reach that greatness, which he may believe he can only achieve with the avenues opened up by Fletcher.', 'https://m.media-amazon.com/images/M/MV5BMDFjOWFkYzktYzhhMC00NmYyLTkwY2EtYjViMDhmNzg0OGFkXkEyXkFqcGc@._V1_SX300.jpg', 8, 28, '2026-06-26 13:26:11'),
(46, 'Joker', 2019, 'A socially inept clown for hire - Arthur Fleck aspires to be a stand up comedian among his small job working dressed as a clown holding a sign for advertising. He takes care of his mother, Penny Fleck, and as he learns more about his mental illness, he learns more about his past. Dealing with all the negativity and bullying from society, he heads downwards on a spiral, in turn showing how his alter ego, \"Joker,\" came to be.', 'https://m.media-amazon.com/images/M/MV5BNzY3OWQ5NDktNWQ2OC00ZjdlLThkMmItMDhhNDk3NTFiZGU4XkEyXkFqcGc@._V1_QL75_UX380_CR0,0,380,562_.jpg', 9, 29, '2026-06-26 13:26:12'),
(47, 'Avengers: Endgame', 2019, 'After the devastating events of Avengers: Infinity War (2018), the universe is in ruins due to the efforts of the Mad Titan, Thanos. With the help of remaining allies, the Avengers must assemble once more in order to undo Thanos\'s actions and undo the chaos to the universe, no matter what consequences may be in store, and no matter who they face...', 'https://m.media-amazon.com/images/M/MV5BMTc5MDE2ODcwNV5BMl5BanBnXkFtZTgwMzI2NzQ2NzM@._V1_QL75_UX380_CR0,0,380,562_.jpg', 7, 30, '2026-06-26 13:26:12'),
(48, 'Avengers: Infinity War', 2018, 'As the Avengers and their allies have continued to protect the world from threats too large for any one hero to handle, a new danger has emerged from the cosmic shadows: Thanos. A despot of intergalactic infamy, his goal is to collect all six Infinity Stones, artifacts of unimaginable power, and use them to inflict his twisted will on all of reality. Everything the Avengers have fought for has led up to this moment, the fate of Earth and existence has never been more uncertain.', 'https://m.media-amazon.com/images/M/MV5BMjMxNjY2MDU1OV5BMl5BanBnXkFtZTgwNzY1MTUwNTM@._V1_QL75_UX380_CR0,0,380,562_.jpg', 7, 30, '2026-06-26 13:26:12'),
(49, 'Spider-Man: Into the Spider-Verse', 2018, 'Phil Lord and Christopher Miller, the creative minds behind The Lego Movie and 21 Jump Street, bring their unique talents to a fresh vision of a different Spider-Man Universe, with a groundbreaking visual style that\'s the first of its kind. \"Spider-Man(TM): Into the Spider-Verse\" introduces Brooklyn teen Miles Morales (Shameik Moore), and the limitless possibilities of the Spider-Verse, where more than one can wear the mask.', 'https://m.media-amazon.com/images/M/MV5BMjMwNDkxMTgzOF5BMl5BanBnXkFtZTgwNTkwNTQ3NjM@._V1_SX300.jpg', 13, 31, '2026-06-26 13:26:12'),
(50, 'Coco', 2017, 'Despite his family\'s baffling generations-old ban on music, Miguel dreams of becoming an accomplished musician like his idol, Ernesto de la Cruz. Desperate to prove his talent, Miguel finds himself in the stunning and colorful Land of the Dead following a mysterious chain of events. Along the way, he meets charming trickster Hector, and together, they set off on an extraordinary journey to unlock the real story behind Miguel\'s family history.', 'https://m.media-amazon.com/images/M/MV5BMDIyM2E2NTAtMzlhNy00ZGUxLWI1NjgtZDY5MzhiMDc5NGU3XkEyXkFqcGc@._V1_QL75_UY562_CR7,0,380,562_.jpg', 13, 32, '2026-06-26 13:26:14'),
(51, 'WALL·E', 2008, 'In a distant, but not so unrealistic, future where mankind has abandoned earth because it has become covered with trash from products sold by the powerful multi-national Buy N Large corporation, WALL-E, a garbage collecting robot has been left to clean up the mess. Mesmerized with trinkets of Earth\'s history and show tunes, WALL-E is alone on Earth except for a sprightly pet cockroach. One day, EVE, a sleek (and dangerous) reconnaissance robot, is sent to Earth to find proof that life is once again sustainable. WALL-E falls in love with EVE. WALL-E rescues EVE from a dust storm and shows her a living plant he found amongst the rubble. Consistent with her \"directive\", EVE takes the plant and automatically enters a deactivated state except for a blinking green beacon. WALL-E, doesn\'t understand what has happened to his new friend, but, true to his love, he protects her from wind, rain, and lightning, even as she is unresponsive. One day a massive ship comes to reclaim EVE, but WALL-E, out of love or loneliness, hitches a ride on the outside of the ship to rescue EVE. The ship arrives back at a large space cruise ship, which is carrying all of the humans who evacuated Earth 700 years earlier. The people of Earth ride around this space resort on hovering chairs which give them a constant feed of TV and video chatting. They drink all of their meals through a straw out of laziness and/or bone loss, and are all so fat that they can barely move. When the auto-pilot computer, acting on hastily-given instructions sent many centuries before, tries to prevent the people of Earth from returning by stealing the plant, WALL-E, EVE, the portly captain, and a band of broken robots stage a mutiny.', 'https://m.media-amazon.com/images/M/MV5BMjExMTg5OTU0NF5BMl5BanBnXkFtZTcwMjMxMzMzMw@@._V1_SX300.jpg', 13, 33, '2026-06-26 13:26:14'),
(52, 'Your Name.', 2016, 'Mitsuha is the daughter of the mayor of a small mountain town. She\'s a straightforward high school girl who lives with her sister and her grandmother and has no qualms about letting it be known that she\'s uninterested in Shinto rituals or helping her father\'s electoral campaign. Instead she dreams of leaving the boring town and trying her luck in Tokyo. Taki is a high school boy in Tokyo who works part-time in an Italian restaurant and aspires to become an architect or an artist. Every night he has a strange dream where he becomes...a high school girl in a small mountain town.', 'https://m.media-amazon.com/images/M/MV5BMjI1ODZkYTgtYTY3Yy00ZTJkLWFkOTgtZDUyYWM4MzQwNjk0XkEyXkFqcGc@._V1_SX300.jpg', 13, 34, '2026-06-26 13:26:14'),
(53, 'Captain Marvel', 2019, 'After crashing an experimental aircraft, Air Force pilot Carol Danvers is discovered by the Kree and trained as a member of the elite Starforce Military under the command of her mentor Yon-Rogg. Six years later, after escaping to Earth while under attack by the Skrulls, Danvers begins to discover there\'s more to her past. With help from S.H.I.E.L.D. agent Nick Fury, they set out to unravel the truth.', 'https://m.media-amazon.com/images/M/MV5BZDI1NGU2ODAtNzBiNy00MWY5LWIyMGEtZjUxZjUwZmZiNjBlXkEyXkFqcGc@._V1_QL75_UX380_CR0,0,380,562_.jpg', 7, 35, '2026-06-26 13:26:15'),
(54, 'The Avengers', 2012, 'Loki, the adopted brother of Thor, teams-up with the Chitauri Army and uses the Tesseract\'s power to travel from Asgard to Midgard to plot the invasion of Earth and become a king. The director of the agency S.H.I.E.L.D., Nick Fury, sets in motion project Avengers, joining Tony Stark a.k.a. the Iron Man; Steve Rogers, a.k.a. Captain America; Bruce Banner, a.k.a. The Hulk; Thor; Natasha Romanoff, a.k.a. Black Widow; and Clint Barton, a.k.a. Hawkeye, to save the world from the powerful Loki and the alien invasion.', 'https://m.media-amazon.com/images/M/MV5BNGE0YTVjNzUtNzJjOS00NGNlLTgxMzctZTY4YTE1Y2Y1ZTU4XkEyXkFqcGc@._V1_QL75_UX380_CR0,0,380,562_.jpg', 7, 36, '2026-06-26 13:26:15'),
(55, 'Inglourious Basterds', 2009, 'In German-occupied France, young Jewish refugee Shosanna Dreyfus witnesses the slaughter of her family by Colonel Hans Landa. Narrowly escaping with her life, she plots her revenge several years later when German war hero Fredrick Zoller takes a rapid interest in her and arranges an illustrious movie premiere at the theater she now runs. With the promise of every major Nazi officer in attendance, the event catches the attention of the \"Basterds\", a group of Jewish-American guerrilla soldiers led by the ruthless Lt. Aldo Raine. As the relentless executioners advance and the conspiring young girl\'s plans are set in motion, their paths will cross for a fateful evening that will shake the very annals of history.', 'https://m.media-amazon.com/images/M/MV5BODZhMWJlNjYtNDExNC00MTIzLTllM2ItOGQ2NGVjNDQ3MzkzXkEyXkFqcGc@._V1_QL75_UX380_CR0,0,380,562_.jpg', 11, 13, '2026-06-26 13:26:16'),
(56, 'The Lion King', 1994, 'A young lion prince is cast out of his pride by his cruel uncle, who claims he killed his father. While the uncle rules with an iron paw, the prince grows up beyond the Savannah, living by a philosophy: No worries for the rest of your days. But when his past comes to haunt him, the young prince must decide his fate: Will he remain an outcast or face his demons and become what he needs to be?', 'https://m.media-amazon.com/images/M/MV5BZGRiZDZhZjItM2M3ZC00Y2IyLTk3Y2MtMWY5YjliNDFkZTJlXkEyXkFqcGc@._V1_SX300.jpg', 13, 37, '2026-06-26 13:26:16'),
(57, 'Toy Story 3', 2010, 'Woody, Buzz and the whole gang are back. As their owner Andy prepares to depart for college, his loyal toys find themselves in daycare where untamed tots with their sticky little fingers do not play nice. So, it\'s all for one and one for all as they join Barbie\'s counterpart Ken, a thespian hedgehog named Mr. Pricklepants and a pink, strawberry-scented teddy bear called Lots-o\'-Huggin\' Bear to plan their great escape.', 'https://m.media-amazon.com/images/M/MV5BMTgxOTY4Mjc0MF5BMl5BanBnXkFtZTcwNTA4MDQyMw@@._V1_SX300.jpg', 13, 38, '2026-06-26 13:26:17'),
(58, 'Kill Bill: Vol. 1', 2003, 'Four years after taking a bullet in the head at her own wedding, The Bride emerges from a coma and decides it\'s time for payback... with a vengeance. Having been gunned down by her former boss Bill and his deadly squad of international assassins, it\'s a kill-or-be-killed fight she didn\'t start, but is determined to finish.', 'https://m.media-amazon.com/images/M/MV5BZmMyYzJlZmYtY2I3NC00NjAyLTkyZWItZjdjZDI1YTYyYTEwXkEyXkFqcGc@._V1_QL75_UX380_CR0,4,380,562_.jpg', 7, 13, '2026-06-26 13:26:17'),
(59, 'Aliens', 1986, '57 years after Ellen Ripley had a close encounter with the reptilian alien creature from the first movie, she is called back, this time, to help a group of highly trained colonial marines fight off against the sinister extraterrestrials. But this time, the aliens have taken over a space colony on the moon LV-426. When the colonial marines are called upon to search the deserted space colony, they later find out that they are up against more than what they bargained for. Using specially modified machine guns and enough firepower, it\'s either fight or die as the space marines battle against the aliens.', 'https://m.media-amazon.com/images/M/MV5BZjIyNGJhYzYtN2I1My00OTVhLWEyMzItZTVjNDMzOTVkYWViXkEyXkFqcGc@._V1_QL75_UX380_CR0,6,380,562_.jpg', 7, 39, '2026-06-26 13:26:17'),
(60, 'Home Alone', 1990, 'It is Christmas time and the McCallister family is preparing for a vacation in Paris, France. But the youngest in the family, Kevin (Macaulay Culkin), got into a scuffle with his older brother Buzz (Devin Ratray) and was sent to his room, which is on the third floor of his house. Then, the next morning, while the rest of the family was in a rush to make it to the airport on time, they completely forgot about Kevin, who now has the house all to himself. Being home alone was fun for Kevin, having a pizza all to himself, jumping on his parents\' bed, and making a mess. Then, Kevin discovers about two burglars, Harry (Joe Pesci) and Marv (Daniel Stern), about to rob his house on Christmas Eve. Kevin acts quickly by wiring his own house with makeshift booby traps to stop the burglars and to bring them to justice.', 'https://m.media-amazon.com/images/M/MV5BNzNmNmQ2ZDEtMTc1MS00NjNiLThlMGUtZmQxNTg1Nzg5NWMzXkEyXkFqcGc@._V1_SX300.jpg', 12, 40, '2026-06-27 10:53:55');

-- --------------------------------------------------------

--
-- Структура таблицы `film_actor`
--

CREATE TABLE `film_actor` (
  `film_id` int(11) NOT NULL,
  `actor_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `film_actor`
--

INSERT INTO `film_actor` (`film_id`, `actor_id`) VALUES
(1, 2),
(1, 5),
(2, 3),
(3, 1),
(4, 4),
(5, 3),
(6, 5),
(10, 45),
(10, 46),
(10, 47),
(11, 6),
(11, 7),
(11, 8),
(12, 9),
(12, 10),
(12, 11),
(13, 12),
(13, 13),
(13, 14),
(14, 10),
(14, 15),
(14, 16),
(15, 17),
(15, 18),
(15, 19),
(16, 20),
(16, 21),
(16, 22),
(17, 23),
(17, 24),
(17, 25),
(18, 26),
(18, 27),
(18, 28),
(19, 23),
(19, 25),
(19, 29),
(20, 30),
(20, 31),
(20, 32),
(21, 33),
(21, 34),
(21, 35),
(22, 36),
(22, 37),
(22, 38),
(23, 39),
(23, 40),
(23, 41),
(24, 23),
(24, 24),
(24, 25),
(25, 42),
(25, 43),
(25, 44),
(26, 15),
(26, 48),
(26, 49),
(27, 50),
(27, 51),
(27, 52),
(28, 53),
(28, 54),
(28, 55),
(29, 7),
(29, 36),
(29, 56),
(30, 57),
(30, 58),
(30, 59),
(31, 60),
(31, 61),
(31, 62),
(32, 63),
(32, 64),
(32, 65),
(33, 33),
(33, 66),
(33, 67),
(34, 68),
(34, 69),
(34, 70),
(35, 71),
(35, 72),
(35, 73),
(36, 74),
(36, 75),
(36, 76),
(37, 33),
(37, 77),
(37, 78),
(38, 79),
(38, 80),
(38, 81),
(39, 82),
(39, 83),
(39, 84),
(40, 39),
(40, 50),
(40, 66),
(41, 12),
(41, 85),
(41, 86),
(42, 87),
(42, 88),
(42, 89),
(43, 39),
(43, 90),
(43, 91),
(44, 39),
(44, 92),
(44, 93),
(45, 94),
(45, 95),
(45, 96),
(46, 15),
(46, 83),
(46, 97),
(47, 98),
(47, 99),
(47, 100),
(48, 98),
(48, 100),
(48, 101),
(49, 102),
(49, 103),
(49, 104),
(50, 105),
(50, 106),
(50, 107),
(51, 108),
(51, 109),
(51, 110),
(52, 111),
(52, 112),
(52, 113),
(53, 28),
(53, 114),
(53, 115),
(54, 86),
(54, 98),
(54, 99),
(55, 36),
(55, 116),
(55, 117),
(56, 118),
(56, 119),
(56, 120),
(57, 33),
(57, 121),
(57, 122),
(58, 27),
(58, 123),
(58, 124),
(59, 125),
(59, 126),
(59, 127);

-- --------------------------------------------------------

--
-- Структура таблицы `forum_comments`
--

CREATE TABLE `forum_comments` (
  `comment_id` int(11) NOT NULL,
  `thread_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content` longtext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `forum_comments`
--

INSERT INTO `forum_comments` (`comment_id`, `thread_id`, `user_id`, `content`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'А мне больше зашёл \"Джон Уик 4\".', '2026-06-04 13:09:11', '2026-06-04 13:09:11'),
(3, 2, 1, 'хз', '2026-06-26 10:38:16', '2026-06-26 10:38:16');

-- --------------------------------------------------------

--
-- Структура таблицы `forum_posts`
--

CREATE TABLE `forum_posts` (
  `post_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `user_id` int(11) NOT NULL,
  `topic_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `forum_posts`
--

INSERT INTO `forum_posts` (`post_id`, `content`, `user_id`, `topic_id`, `created_at`) VALUES
(1, 'В этом году мне очень понравился \"Оппенгеймер\" и \"Барби\".', 2, 1, '2026-06-04 16:09:11'),
(2, 'А мне больше зашёл \"Джон Уик 4\".', 3, 1, '2026-06-04 16:09:11'),
(3, 'Посоветуйте хорошую комедию!', 2, 2, '2026-06-04 16:09:11');

-- --------------------------------------------------------

--
-- Структура таблицы `forum_threads`
--

CREATE TABLE `forum_threads` (
  `thread_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `forum_threads`
--

INSERT INTO `forum_threads` (`thread_id`, `user_id`, `title`, `content`, `created_at`, `updated_at`) VALUES
(1, 2, 'Любимые фильмы 2024 года', 'В этом году мне очень понравился \"Оппенгеймер\" и \"Барби\".', '2026-06-04 13:08:04', '2026-06-04 13:08:04'),
(2, 3, 'Что посмотреть вечером?', 'Посоветуйте хорошую комедию!', '2026-06-04 13:08:04', '2026-06-04 13:08:04'),
(6, 1, 'ваывавыаываываыв', 'ывавыпвцупуерыурры', '2026-06-27 07:32:37', '2026-06-27 07:32:37'),
(7, 4, 'что посмотреть вхвхвхвхвхвх', 'вхвхвхвхвхвхвхвхвхвхвхвх', '2026-06-27 08:11:38', '2026-06-27 08:11:38');

-- --------------------------------------------------------

--
-- Структура таблицы `forum_topics`
--

CREATE TABLE `forum_topics` (
  `topic_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `forum_topics`
--

INSERT INTO `forum_topics` (`topic_id`, `title`, `user_id`, `created_at`) VALUES
(1, 'Любимые фильмы 2024 года', 2, '2026-06-04 16:08:04'),
(2, 'Что посмотреть вечером?', 3, '2026-06-04 16:08:04');

-- --------------------------------------------------------

--
-- Структура таблицы `genres`
--

CREATE TABLE `genres` (
  `genre_id` int(11) NOT NULL,
  `genre_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `genres`
--

INSERT INTO `genres` (`genre_id`, `genre_name`) VALUES
(7, 'Action'),
(11, 'Adventure'),
(13, 'Animation'),
(10, 'Biography'),
(12, 'Comedy'),
(9, 'Crime'),
(8, 'Drama'),
(3, 'Боевик'),
(2, 'Драма'),
(1, 'Комедия'),
(4, 'Триллер'),
(5, 'Фантастика');

-- --------------------------------------------------------

--
-- Структура таблицы `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` text NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` between 1 and 10),
  `user_id` int(11) NOT NULL,
  `film_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `reviews`
--

INSERT INTO `reviews` (`review_id`, `title`, `content`, `rating`, `user_id`, `film_id`, `created_at`) VALUES
(1, 'Шедевр Тарантино!', 'Очень крутой фильм, диалоги великолепны. Рекомендую всем!', 10, 2, 1, '2026-06-04 15:55:12'),
(2, 'Нолан гений', 'Запутанный сюжет, но очень интересно. Один из лучших фильмов.', 9, 2, 2, '2026-06-04 15:55:12'),
(3, 'Меган Фокс шикарна', 'Экшн отличный, но сюжет слабоват.', 6, 3, 3, '2026-06-04 15:55:12'),
(5, 'Крутой фильм', 'смешнятина ахаххахахаха', 10, 1, 60, '2026-06-27 10:53:55'),
(6, 'вау', 'авяавпваыуаафиаичвсвв', 10, 4, 58, '2026-06-27 11:03:14'),
(7, 'все круто', 'все понравилось оалдывоалдывоалдвыоалдывоалдвыолаовылдаовы', 7, 4, 23, '2026-06-27 11:09:59');

-- --------------------------------------------------------

--
-- Структура таблицы `roles`
--

CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`) VALUES
(3, 'admin'),
(1, 'guest'),
(2, 'user');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `login` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`user_id`, `login`, `email`, `password_hash`, `role_id`, `created_at`) VALUES
(1, 'admin', 'admin@kinogram.com', '$2y$10$P0UZJOYb6G.WZd/8hBCyGurvjbWVfRAM20F9W9G3zkWwVjnbkoJ3C', 3, '2026-06-04 15:46:55'),
(2, 'ivanov', 'ivanov@mail.ru', 'user_hash', 2, '2026-06-04 15:46:55'),
(3, 'petrov', 'petrov@mail.ru', 'user_hash', 2, '2026-06-04 15:46:55'),
(4, 'Mirlan', 'mirlan.abdumalikov.00@mail.ru', '$2y$10$5kReFNxffwcIXJkMth8A1OaBZ8DqOD6ZzTxnnAZFcj/nFbX/VrfVu', 2, '2026-06-22 16:33:01'),
(5, 'test', 'test@gmail.com', '$2y$10$A/.8NaWEOsCPUCFNi7ZbRuwYb5U6ntitcaeC6kIbWB26ic.aj6n3q', 2, '2026-06-27 11:12:29'),
(6, 'mike', 'mike@gmail.com', '$2y$10$1wYwATzWajUWpFqeCrG1FOxUKmH4rwvnlau6xFd0XFSVx6iT9euUm', 2, '2026-06-29 15:01:42');

-- --------------------------------------------------------

--
-- Структура таблицы `user_lists`
--

CREATE TABLE `user_lists` (
  `list_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `film_id` int(11) NOT NULL,
  `list_type` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `user_lists`
--

INSERT INTO `user_lists` (`list_id`, `user_id`, `film_id`, `list_type`) VALUES
(1, 2, 2, 'watchlist'),
(2, 2, 1, 'watched'),
(3, 3, 2, 'favorites'),
(4, 4, 5, 'watched'),
(5, 5, 58, 'favorites'),
(6, 5, 46, 'watchlist');

-- --------------------------------------------------------

--
-- Дублирующая структура для представления `view_comedy_films`
-- (См. Ниже фактическое представление)
--
CREATE TABLE `view_comedy_films` (
`film_id` int(11)
,`title` varchar(200)
,`release_year` int(4)
);

-- --------------------------------------------------------

--
-- Дублирующая структура для представления `view_films_2005`
-- (См. Ниже фактическое представление)
--
CREATE TABLE `view_films_2005` (
`film_id` int(11)
,`title` varchar(200)
,`release_year` int(4)
);

-- --------------------------------------------------------

--
-- Дублирующая структура для представления `view_films_megan_fox`
-- (См. Ниже фактическое представление)
--
CREATE TABLE `view_films_megan_fox` (
`film_id` int(11)
,`title` varchar(200)
,`release_year` int(4)
);

-- --------------------------------------------------------

--
-- Дублирующая структура для представления `view_films_tarantino`
-- (См. Ниже фактическое представление)
--
CREATE TABLE `view_films_tarantino` (
`film_id` int(11)
,`title` varchar(200)
,`release_year` int(4)
,`director_name` varchar(201)
);

-- --------------------------------------------------------

--
-- Дублирующая структура для представления `view_last_added_films`
-- (См. Ниже фактическое представление)
--
CREATE TABLE `view_last_added_films` (
`film_id` int(11)
,`title` varchar(200)
,`release_year` int(4)
,`description` text
,`created_at` datetime
);

-- --------------------------------------------------------

--
-- Структура для представления `view_comedy_films`
--
DROP TABLE IF EXISTS `view_comedy_films`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_comedy_films`  AS SELECT `f`.`film_id` AS `film_id`, `f`.`title` AS `title`, `f`.`release_year` AS `release_year` FROM (`films` `f` join `genres` `g` on(`f`.`genre_id` = `g`.`genre_id`)) WHERE `g`.`genre_name` = 'Комедия' ;

-- --------------------------------------------------------

--
-- Структура для представления `view_films_2005`
--
DROP TABLE IF EXISTS `view_films_2005`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_films_2005`  AS SELECT `films`.`film_id` AS `film_id`, `films`.`title` AS `title`, `films`.`release_year` AS `release_year` FROM `films` WHERE `films`.`release_year` = 2005 ;

-- --------------------------------------------------------

--
-- Структура для представления `view_films_megan_fox`
--
DROP TABLE IF EXISTS `view_films_megan_fox`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_films_megan_fox`  AS SELECT `f`.`film_id` AS `film_id`, `f`.`title` AS `title`, `f`.`release_year` AS `release_year` FROM ((`films` `f` join `film_actor` `fa` on(`f`.`film_id` = `fa`.`film_id`)) join `actors` `a` on(`fa`.`actor_id` = `a`.`actor_id`)) WHERE `a`.`first_name` = 'Меган' AND `a`.`last_name` = 'Фокс' ;

-- --------------------------------------------------------

--
-- Структура для представления `view_films_tarantino`
--
DROP TABLE IF EXISTS `view_films_tarantino`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_films_tarantino`  AS SELECT `f`.`film_id` AS `film_id`, `f`.`title` AS `title`, `f`.`release_year` AS `release_year`, concat(`d`.`first_name`,' ',`d`.`last_name`) AS `director_name` FROM (`films` `f` join `directors` `d` on(`f`.`director_id` = `d`.`director_id`)) WHERE `d`.`first_name` = 'Квентин' AND `d`.`last_name` = 'Тарантино' ;

-- --------------------------------------------------------

--
-- Структура для представления `view_last_added_films`
--
DROP TABLE IF EXISTS `view_last_added_films`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `view_last_added_films`  AS SELECT `films`.`film_id` AS `film_id`, `films`.`title` AS `title`, `films`.`release_year` AS `release_year`, `films`.`description` AS `description`, `films`.`created_at` AS `created_at` FROM `films` ORDER BY `films`.`created_at` DESC LIMIT 0, 10 ;

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `actors`
--
ALTER TABLE `actors`
  ADD PRIMARY KEY (`actor_id`);

--
-- Индексы таблицы `collections`
--
ALTER TABLE `collections`
  ADD PRIMARY KEY (`collection_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `collection_film`
--
ALTER TABLE `collection_film`
  ADD PRIMARY KEY (`collection_id`,`film_id`),
  ADD KEY `film_id` (`film_id`);

--
-- Индексы таблицы `directors`
--
ALTER TABLE `directors`
  ADD PRIMARY KEY (`director_id`);

--
-- Индексы таблицы `films`
--
ALTER TABLE `films`
  ADD PRIMARY KEY (`film_id`),
  ADD KEY `genre_id` (`genre_id`),
  ADD KEY `director_id` (`director_id`);

--
-- Индексы таблицы `film_actor`
--
ALTER TABLE `film_actor`
  ADD PRIMARY KEY (`film_id`,`actor_id`),
  ADD KEY `actor_id` (`actor_id`);

--
-- Индексы таблицы `forum_comments`
--
ALTER TABLE `forum_comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `idx_thread` (`thread_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_created` (`created_at`);

--
-- Индексы таблицы `forum_posts`
--
ALTER TABLE `forum_posts`
  ADD PRIMARY KEY (`post_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `topic_id` (`topic_id`);

--
-- Индексы таблицы `forum_threads`
--
ALTER TABLE `forum_threads`
  ADD PRIMARY KEY (`thread_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_created` (`created_at`);

--
-- Индексы таблицы `forum_topics`
--
ALTER TABLE `forum_topics`
  ADD PRIMARY KEY (`topic_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `genres`
--
ALTER TABLE `genres`
  ADD PRIMARY KEY (`genre_id`),
  ADD UNIQUE KEY `genre_name` (`genre_name`);

--
-- Индексы таблицы `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `film_id` (`film_id`);

--
-- Индексы таблицы `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`),
  ADD UNIQUE KEY `role_name` (`role_name`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `login` (`login`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- Индексы таблицы `user_lists`
--
ALTER TABLE `user_lists`
  ADD PRIMARY KEY (`list_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `film_id` (`film_id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `actors`
--
ALTER TABLE `actors`
  MODIFY `actor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=133;

--
-- AUTO_INCREMENT для таблицы `collections`
--
ALTER TABLE `collections`
  MODIFY `collection_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `directors`
--
ALTER TABLE `directors`
  MODIFY `director_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT для таблицы `films`
--
ALTER TABLE `films`
  MODIFY `film_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT для таблицы `forum_comments`
--
ALTER TABLE `forum_comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `forum_posts`
--
ALTER TABLE `forum_posts`
  MODIFY `post_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `forum_threads`
--
ALTER TABLE `forum_threads`
  MODIFY `thread_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `forum_topics`
--
ALTER TABLE `forum_topics`
  MODIFY `topic_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `genres`
--
ALTER TABLE `genres`
  MODIFY `genre_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT для таблицы `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `user_lists`
--
ALTER TABLE `user_lists`
  MODIFY `list_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `collections`
--
ALTER TABLE `collections`
  ADD CONSTRAINT `collections_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Ограничения внешнего ключа таблицы `collection_film`
--
ALTER TABLE `collection_film`
  ADD CONSTRAINT `collection_film_ibfk_1` FOREIGN KEY (`collection_id`) REFERENCES `collections` (`collection_id`),
  ADD CONSTRAINT `collection_film_ibfk_2` FOREIGN KEY (`film_id`) REFERENCES `films` (`film_id`);

--
-- Ограничения внешнего ключа таблицы `films`
--
ALTER TABLE `films`
  ADD CONSTRAINT `films_ibfk_1` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`genre_id`),
  ADD CONSTRAINT `films_ibfk_2` FOREIGN KEY (`director_id`) REFERENCES `directors` (`director_id`);

--
-- Ограничения внешнего ключа таблицы `film_actor`
--
ALTER TABLE `film_actor`
  ADD CONSTRAINT `film_actor_ibfk_1` FOREIGN KEY (`film_id`) REFERENCES `films` (`film_id`),
  ADD CONSTRAINT `film_actor_ibfk_2` FOREIGN KEY (`actor_id`) REFERENCES `actors` (`actor_id`);

--
-- Ограничения внешнего ключа таблицы `forum_posts`
--
ALTER TABLE `forum_posts`
  ADD CONSTRAINT `forum_posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `forum_posts_ibfk_2` FOREIGN KEY (`topic_id`) REFERENCES `forum_topics` (`topic_id`);

--
-- Ограничения внешнего ключа таблицы `forum_topics`
--
ALTER TABLE `forum_topics`
  ADD CONSTRAINT `forum_topics_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Ограничения внешнего ключа таблицы `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`film_id`) REFERENCES `films` (`film_id`);

--
-- Ограничения внешнего ключа таблицы `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`);

--
-- Ограничения внешнего ключа таблицы `user_lists`
--
ALTER TABLE `user_lists`
  ADD CONSTRAINT `user_lists_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `user_lists_ibfk_2` FOREIGN KEY (`film_id`) REFERENCES `films` (`film_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
