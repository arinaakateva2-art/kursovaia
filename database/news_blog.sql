-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Дек 15 2026 г., 08:06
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
-- База данных: `news_blog`
--

-- --------------------------------------------------------

--
-- Структура таблицы `applications`
--

CREATE TABLE `applications` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `admin_comment` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `applications`
--

INSERT INTO `applications` (`id`, `name`, `email`, `message`, `status`, `admin_comment`, `created_at`, `updated_at`) VALUES
(1, 'BE\'O', NULL, 'Здравствуйте, хотел бы опубликовать очень интересную новость связанную с искусством, буду рад обратной связи.', 'rejected', 'Здравствуйте, к большому сожалению не заинтересованы в новых авторах.', '2026-12-04 02:18:47', '2026-12-04 02:40:02'),
(2, 'BE\'O', 'gigo01@email.vi', 'Хочу стать менеджером.', 'rejected', 'Здравствуйте, к сожалению нет необходимости в новых менеджерах.', '2026-12-04 02:48:35', '2026-12-04 02:56:36'),
(3, 'alt-J', 'uilalala12@email.lo', 'Хочу домой', 'approved', 'Вы стали автором, поздравляю', '2026-12-07 04:57:17', '2026-12-07 04:58:29'),
(4, 'BE\'O', 'gigo01@email.vi', 'Хочу быть автором новостей)', 'pending', NULL, '2026-12-07 06:15:41', '2026-12-07 06:15:41'),
(5, 'Pop', 'yuio34@exmail.hip', 'Хочу стать менеджером, пожалуйста.', 'pending', NULL, '2026-12-07 06:17:47', '2026-12-07 06:17:47'),
(6, 'Pop', 'yuio34@exmail.hip', 'Здравствуйте! Меня зовут Андрей, я. Хочу предложить сотрудничество в качестве автора по теме Моды. Могу подготовить 2 новостных блока в срок от 2 до 5 дней. Готов обсудить условия. Связь: +7 908 288 38 17.', 'approved', 'Здравствуйте, поздравляю вам одобрили заявку.', '2026-12-08 04:12:17', '2026-12-08 04:14:41');

-- --------------------------------------------------------

--
-- Структура таблицы `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-kookli45@rip.ru|127.0.0.1', 'i:2;', 1796634958),
('laravel-cache-kookli45@rip.ru|127.0.0.1:timer', 'i:1796634958;', 1796634958),
('laravel-cache-lilo09@fin.ru|127.0.0.1', 'i:2;', 1796635064),
('laravel-cache-lilo09@fin.ru|127.0.0.1:timer', 'i:1796635064;', 1796635064);

-- --------------------------------------------------------

--
-- Структура таблицы `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_23_044037_add_role_to_users_table', 2),
(8, '2026_11_23_060913_create_posts_table', 3),
(9, '2026_11_27_042741_add_status_to_posts_table', 4),
(10, '2026_11_27_062455_add_status_to_users_table', 2),
(11, '2026_11_30_034837_create_tags_table', 5),
(12, '2026_11_30_034903_create_post_tag_table', 5),
(13, '2026_12_04_035528_create_applications_table', 6),
(14, '2026_12_04_052753_add_email_and_admin_comment_to_applications_table', 7);

-- --------------------------------------------------------

--
-- Структура таблицы `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `posts`
--

CREATE TABLE `posts` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `posts`
--

INSERT INTO `posts` (`id`, `title`, `content`, `image`, `user_id`, `created_at`, `updated_at`, `status`) VALUES
(1, 'Что-то интересное ❄', 'Новогодние каникулы на рубеже 2026 и 2027 годов продлятся 11 дней — с 31 декабря 2026 года по 10 января 2027 года, при этом последний рабочий день года, 30 декабря, официально сокращённым не будет. Подробнее о праздничных событиях и календаре в России и в Тюмени можно посмотреть на афише Тюмени.\r\n\r\nКалендарь и выходные\r\n\r\n• 30 декабря 2026 года станет завершающим рабочим днём года (последняя рабочая неделя продлится три дня: 28–30 декабря).\r\n• 31 декабря 2026 года будет выходным за счёт переноса выходного дня, а к работе большинство вернётся в понедельник, 11 января 2027 года.\r\n• Праздники на днях: 26 ноября отмечаются Всемирный день информации, День устойчивого транспорта и Международный день сапожника; 27 ноября — День морской пехоты России, День самозанятых и Чёрная пятница.', '1795671314_6b07c5121a9c4.jpg', 6, '2026-11-26 02:27:53', '2026-11-27 01:48:38', 'published'),
(9, 'Как выбрать хорошую ёлку🌲', 'Чтобы выбрать хорошую ёлку на Новый год, сначала определитесь с форматом — живое дерево ради аромата и атмосферы или искусственное ради долговечности и удобства. В Тюмени ёлочные базары обычно открываются во второй половине декабря, а до этого самое время присмотреть искусственную модель или спланировать место в комнате. \r\nПроверка свежести на месте:\r\n• Постучите стволом о землю: если хвоя сыпется горстями, дерево уже пересохло.\r\n• Разотрите пару иголок: должен появиться выраженный хвойный запах, а не запах сухого сена.\r\n• Согните ветку: она должна пружинить, а не ломаться с хрустом.\r\n• Осмотрите срез: он должен быть светлым; широкая тёмная кайма говорит о том, что дерево срубили давно.', '1795761300_6b0924947e27d.jpg', 3, '2026-11-27 03:35:00', '2026-12-02 07:48:38', 'published'),
(10, 'В Дальневосточном морском заповеднике появились первые детеныши Ларги. Так называют пятнистых нерп.', 'В 2026 году в Дальневосточном морском заповеднике появились первые детёныши ларги (пятнистой нерпы). Острова архипелага Римского-Корсакова служат «родильным домом» для этих тюленей — они размножаются на берегах, а не на льдинах. Сезон рождения длится до апреля, пик — вторая половина февраля.\r\nУ ларги рождается только один детёныш: длина тела — до 90 см, вес — 7–11 кг. Новорождённые покрыты бельковым мехом, после первой линьки в 2–4 недели становятся похожи на взрослых. Молочное кормление длится 3–4 недели, за сутки детёныш прибавляет до 1,5 кг.\r\nРанее, 25 октября 2025 года, в Новосибирском зоопарке родился детёныш игрунки Жоффруа. Отец носит его на себе, матери передаёт только на время кормления; остальные члены группы также проявляют заботу, но родители пока не позволяют «нянькам» его носить. Игрунка Жоффруа (Callithrix geoffroyi) — эндемик Бразилии: длина до 20 см, вес самцов 230–250 г, самок — 190–200 г, живут 10–15 лет, всеядны (фрукты, древесные соки, насекомые, мелкие животные).', '1796011767_6b0cf6f7b03b1.webp', 7, '2026-11-30 01:09:27', '2026-12-01 06:48:12', 'published'),
(11, 'Prada представляет зимнюю кампанию, созданную вручную, вопреки моде на нейросети', 'Пока многие бренды доверяют генерацию контента нейросетям, итальянский дом пошёл обратным путём. Для сезона Holiday 2026 Prada создала проект Drawing Prada: Animated by Hand — сказочную зимнюю историю, где ключевую роль играет именно человеческое мастерство.\r\n\r\nКак это выглядит:\r\n\r\nЭто не просто серия красивых кадров, а микс фотографии и классической покадровой анимации. Реальные актёры оказываются в заснеженных, «оживших» иллюстрациях: они взаимодействуют с нарисованными персонажами и декорациями. Визуально это напоминает старые добрые мультфильмы и добрые детские книги. За фотографическую и режиссёрскую часть отвечал Глен Лачфорд — он выстраивал свет и ракурсы так, чтобы реальность и рисунок органично сливались.\r\n\r\nКто стоял за проектом:\r\n\r\nКреатив — Миучча Прада и Раф Симонс. За анимацию отвечал Джон Померой. Это легенда: он много лет работал в Disney и участвовал в создании «Покахонтас», «Атлантиды: Затерянного мира» и других картин. Его команда рисовала всё вручную.\r\n***\r\n«Я учился ремеслу с карандашом и бумагой. Мы сохранили этот подход. В ручной анимации есть особая ценность — она показывает, что человеческий труд по-прежнему имеет значение», — сказал Померой.\r\n***\r\n\r\nВ кадре:\r\n\r\nСэди Синк и Майя Хоук (те самые из «Очень странных дел»);\r\nЧэнь Хаоюй;\r\nКелвин Харрисон-младший;\r\nЛютер Форд.', '1796119323_6b0e9b1bbf17a.jpg', 2, '2026-12-01 07:01:29', '2026-12-01 07:07:41', 'published'),
(12, 'gdfhgfdh', 'fgjhfgjfg', '1796366087_6b125f074b9d1.webp', 1, '2026-12-04 03:34:47', '2026-12-04 03:34:47', 'draft'),
(13, 'Новая актриса Цири из The Witcher 4 похвалила Дуга Кокла за преданность фанатам', 'Новая актриса Цири в The Witcher 4 Сиара Беркли рассказала PC Gamer, что работала с Дагом Коклом, озвучивающим Геральта, только над сценой из трейлера. По её словам, он дал ей хорошие советы, «очень приземлённый», командный игрок и предан играм и фанатам; у него прекрасные отношения с CDPR и поклонниками, и она на него равняется.\r\n\r\nБеркли — новичок в серии и в захвате движения. Сначала всё казалось ей «чужим», а костюм для мокапа она назвала «очень смиряющим». Мешает и аппаратура на лице, записывающая мимику: нельзя, например, коснуться лица или ёрзать, потому что перед лицом стоит камера. По её словам, приходится заново учиться быть спонтанной и сохранять человеческую «изюминку» — это «совсем другое ремесло, но очень благодарное».\r\n\r\nКокл публично поддерживал её с самого начала: в ноябре прошлого года он говорил, что она «милая» и, по его мнению, «отлично справится».', '1797310755_6b20c923dcddc.jpg', 1, '2026-12-04 03:35:54', '2026-12-15 01:59:15', 'pending'),
(14, 'Бедлингтон-терьер: самая странная собака в мире, похожая на маленькую овечку.', 'В интернете нашли самую странную собаку в мире — бедлингтон-терьер, которого легко перепутать с маленькой овечкой\r\n\r\nПороду вывели в Англии в 19 веке для охоты на крыс, барсуков и другую мелкую дичь. За милой внешностью скрывается настоящий охотник с энергичным и довольно упрямым характером.', '1796615890_6b162ed25dd7a.webp', 2, '2026-12-07 00:58:10', '2026-12-07 04:59:21', 'published'),
(15, '\"Над деревней сумерки\"', 'Пейзаж Игоря Арапова «Над деревней сумерки» (1988) изображает деревенскую окраину под тяжёлым сине-фиолетовым вечерним небом с полосой светлеющего горизонта. Слева темные бревенчатые избы с одним светящимся окном, в центре - небольшая церковь с шатровым завершением, справа - высокое сухое дерево с птицами; на переднем плане извилистая тропа среди травы.', '1796636460_6b167f2c40c81.jpg', 9, '2026-12-07 06:41:00', '2026-12-07 06:41:00', 'draft'),
(16, 'Lana Del Rey поделилась новостями о новых альбомах и выразила благодарность в День благодарения.', 'Лана Дель Рей в честь Дня благодарения опубликовала в Instagram несколько постов с благодарностями. Один посвящён её совместной работе с композитором Дэвидом Арнольдом над заглавной темой для видеоигры о Джеймсе Бонде 007 First Light, которая выйдет в 2026 году: они получили награду Hollywood Music In Media Award. В другом, более личном посте она говорит о семье, традициях и истории страны.\r\n\r\n В комментариях фанаты спросили о её будущих альбомах, у которых пока нет даты выхода. Дель Рей ответила, что работа ещё идёт, но близится к завершению, и она довольна результатом. По её словам, альбомы «складываются очень хорошо», хотя за эти годы работа пошла неожиданными путями; она отметила, что физические копии получаются красивыми только на медные пластины ушло полгода.', '1796636983_6b168137648db.jpg', 9, '2026-12-07 06:49:43', '2026-12-07 06:49:43', 'pending'),
(17, 'Гендиректор Louis Vuitton Пьетро Беккари уйдет с поста до конца года.', 'Люксовый бренд Louis Vuitton 30 ноября объявил о смене генерального директора с 1 января 2027 года. Новым руководителем крупнейшего в мире люксового бренда станет нынешний заместитель главы компании Дамьен Бертран, который сменит на этом посту Пьетро Беккари.\r\n\r\n  «Группа LVMH объявляет о назначении Бертрана на должность генерального директора (Chief Executive Officer) Louis Vuitton; назначение вступает в силу 1 января 2027 года», — говорится в заявлении на сайте.\r\n\r\n  Уточняется, что с июня 2025 года Бертран занимал должность заместителя генерального директора Louis Vuitton, тесно взаимодействуя с Беккари в течение 18 месяцев. На новом этапе развития Дома Бертрану предстоит вместе с командой сосредоточиться на укреплении творческой составляющей бренда и поддержании высочайшего качества продукции.\r\n\r\n  Газета Financial Times 25 октября заявила, что крупнейшие европейские люксовые группы в 2026 году потеряли около €250 млрд рыночной стоимости. Основными причинами падения стали резкое сокращение расходов китайских потребителей и нестабильность на фондовых рынках. Отчеты LVMH, Hermès и владельца Gucci — группы Kering — за текущий месяц не оправдали ожиданий рынка, которые ранее уже были значительно снижены. Эксперты отмечают, что индустрия роскоши находится в состоянии многолетнего спада.', '1796714979_6b17b1e3eaad7.jpg', 10, '2026-12-08 04:29:39', '2026-12-08 04:30:28', 'published'),
(18, 'Как Ханна Монтана вдохновила целое поколение профессионалов индустрии моды и красоты', 'В 2026 году Fashionista пересматривает лучшие материалы года; этот текст был впервые опубликован в марте. Автор рассказывает, что пилотный эпизод «Ханны Монтаны» 2006 года с гардеробной Мили Стюарт стал для неё первым культурным потрясением и подтолкнул к карьере в моде. Костюмы Кэтрин Вагнер — от платьев Betsey Johnson до кроссовок-каблуков Jeremy Scott и заказных нарядов Disney Channel — вдохновили её на домашние переодевания.\r\n\r\nСреди профессионалов индустрии, с которыми поговорило издание, многие называют сериал отправной точкой. Автор по красоте British Vogue Раньечи Удемезуэ говорит, что её «зацепило» уже с первой серии, и вспоминает белые ковбойские сапоги и двойной деним из тура «Best of Both Worlds». Публицист по красоте Бренна Смит, выросшая в Теннесси, связывает с шоу решение строить карьеру в PR в Нью-Йорке, а медиаперсона Мэйси Элени называет Ханну «спасательным тросом в другую вселенную».\r\n\r\nРедактор Белла Джеррард сравнивает двойную жизнь героини со своей — «редактор днём, инфлюенсер ночью» — и считает, что сама фраза «лучшее из обоих миров» показала девочкам, что им доступно всё. Основательница Blue Jeans Public Relations Рэйчел Грейнджер назвала компанию в отсылку к песне «Old Blue Jeans» и лошади Мили из фильма 2009 года. Материал приурочен к спецвыпуску к 20-летию шоу на Disney+; в нём также приводятся слова ассистента байера Tom Ford Даниэлы Бельтран о том, что Ханна научила её одеваться осознанно и показала, что мода может быть путём.', '1797310298_6b20c75a7eefb.jpg', 10, '2026-12-15 01:51:38', '2026-12-15 01:51:38', 'pending');

-- --------------------------------------------------------

--
-- Структура таблицы `post_tag`
--

CREATE TABLE `post_tag` (
  `id` bigint UNSIGNED NOT NULL,
  `post_id` bigint UNSIGNED NOT NULL,
  `tag_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `post_tag`
--

INSERT INTO `post_tag` (`id`, `post_id`, `tag_id`, `created_at`, `updated_at`) VALUES
(1, 10, 1, NULL, NULL),
(2, 10, 2, NULL, NULL),
(3, 11, 3, NULL, NULL),
(4, 9, 4, NULL, NULL),
(5, 9, 5, NULL, NULL),
(6, 9, 6, NULL, NULL),
(7, 12, 7, NULL, NULL),
(9, 14, 1, NULL, NULL),
(10, 14, 9, NULL, NULL),
(11, 15, 10, NULL, NULL),
(12, 15, 11, NULL, NULL),
(13, 15, 12, NULL, NULL),
(14, 15, 13, NULL, NULL),
(15, 16, 14, NULL, NULL),
(16, 16, 15, NULL, NULL),
(17, 16, 16, NULL, NULL),
(18, 16, 17, NULL, NULL),
(19, 17, 3, NULL, NULL),
(20, 17, 18, NULL, NULL),
(21, 17, 19, NULL, NULL),
(22, 18, 3, NULL, NULL),
(23, 18, 20, NULL, NULL),
(24, 13, 21, NULL, NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('izZoz8q6rslGlA5SIyWPmooJcSDsLJ84tp98VYki', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTHNad2N3SWRDYlNOYjhYUTdNcndtUkFWTXpPVk1jR0F3Sm0wM3NNYiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czoxMToicG9zdHMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1796793348),
('k7RJZqngnXdK8AQtMt1Goz8wdlHIccN5ehS6t8s4', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSDMzTFpvdEUzUHFSZTV5emJPNTYwTkRBckMzd1p2NjczeFlaVkpnMiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czoxMToicG9zdHMuaW5kZXgiO319', 1797310807),
('mNtASR55xtVNdp5sEcW0CHSZQ8kHHjkgXJh53x4R', 9, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 14; Pixel 9 Pro Fold) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiTFVqZVFUYlNWQUV2c2l2ODFCbERpOFJQZHE3aUR4blVldWxoaVdKOSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czoxMToicG9zdHMuaW5kZXgiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo5O3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiJlMThlYTRkMTRiZTk3MjU3NGY2YmI2MmFjMzFlYzNhYjFmMDI2ZTA4OTNjMjlhODJiZGJlNTFlMmQ2ZDgyYTU5Ijt9', 1796637019),
('NyvyM03CJYHlsj6u1yM7IBJQtgxKD3OOfSqEOV2Z', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiTTkyR2phbURiVUtWNTVKVnFVMGpxUGpyUWplM3VGM3dTbENBTlN5SyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czoxMToicG9zdHMuaW5kZXgiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO3M6MTc6InBhc3N3b3JkX2hhc2hfd2ViIjtzOjY0OiI2YmMxMTQ1ZDFhN2JlZDMzYTZiZWI1ZTU4MjZmY2JkY2FjZjRmZDNlMmMwY2E1YTllZWNkMTEwZTI3OWIwZDczIjt9', 1796715054);

-- --------------------------------------------------------

--
-- Структура таблицы `tags`
--

CREATE TABLE `tags` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `tags`
--

INSERT INTO `tags` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'животные', '2026-11-30 01:22:39', '2026-11-30 01:22:39'),
(2, 'экология', '2026-11-30 01:22:39', '2026-11-30 01:22:39'),
(3, 'мода', '2026-12-01 07:01:29', '2026-12-01 07:01:29'),
(4, 'зима', '2026-12-02 07:49:12', '2026-12-02 07:49:12'),
(5, 'новый год', '2026-12-02 07:49:12', '2026-12-02 07:49:12'),
(6, 'ёлка', '2026-12-02 07:49:12', '2026-12-02 07:49:12'),
(7, 'hjjgjjghj', '2026-12-04 03:34:47', '2026-12-04 03:34:47'),
(8, 'fdgjgf', '2026-12-04 03:35:54', '2026-12-04 03:35:54'),
(9, 'собаки', '2026-12-07 00:58:10', '2026-12-07 00:58:10'),
(10, 'искусство', '2026-12-07 06:41:00', '2026-12-07 06:41:00'),
(11, 'живопись', '2026-12-07 06:41:00', '2026-12-07 06:41:00'),
(12, 'природа', '2026-12-07 06:41:00', '2026-12-07 06:41:00'),
(13, 'деревня', '2026-12-07 06:41:00', '2026-12-07 06:41:00'),
(14, 'музыка', '2026-12-07 06:49:43', '2026-12-07 06:49:43'),
(15, 'исполнители', '2026-12-07 06:49:43', '2026-12-07 06:49:43'),
(16, 'певица', '2026-12-07 06:49:43', '2026-12-07 06:49:43'),
(17, 'селебрити', '2026-12-07 06:49:43', '2026-12-07 06:49:43'),
(18, 'известные люди', '2026-12-08 04:29:40', '2026-12-08 04:29:40'),
(19, 'бренды', '2026-12-08 04:29:40', '2026-12-08 04:29:40'),
(20, 'кино', '2026-12-15 01:51:38', '2026-12-15 01:51:38'),
(21, 'игры', '2026-12-15 01:59:15', '2026-12-15 01:59:15');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `status`) VALUES
(1, 'Admin', 'admin@example.com', NULL, '$2y$12$8zSmXuz2zYPX3lQR/nEA9uJGynqdmYeWECAAsw2qskVhTHMYGlZRi', 'gE8Fu9F0G7AGmciPXJXhXG7aPqAuRoGeEPemy3VlcU00cR8aD9yWC909eM0h', '2026-11-23 01:46:40', '2026-11-23 01:46:40', 'admin', 'active'),
(2, 'Manager', 'manager@example.com', NULL, '$2y$12$xt1sxxhO6nIx5RL1eaMd4.1kZ9/pHX7i50hOE/vy4W4VONx0T/ypi', NULL, '2026-11-23 01:46:40', '2026-11-23 01:46:40', 'manager', 'active'),
(3, 'Author', 'author@example.com', NULL, '$2y$12$RKeZKDCZZGA.Zn5Wc2Dchusv/kHhrmD.u3eFnaMKVv8CShJRTLtiC', NULL, '2026-11-23 01:46:40', '2026-11-23 01:46:40', 'author', 'active'),
(4, 'Smurf', 'sipli@opi.ru', NULL, '$2y$12$el6X1IlAbj2AkEiuylsSJ.E31DYs7Y6wCYNCf7eyBOAZT6sjsF7i2', NULL, '2026-11-23 02:29:17', '2026-11-27 03:29:49', 'user', 'active'),
(5, 'Pilka', 'jip23@fip.oi', NULL, '$2y$12$XPAILyxVZ5FoHMI6GHE0X.C2ufH/a1XDm74xRD60roNn5xEoIV44W', NULL, '2026-11-23 02:53:04', '2026-11-27 03:26:17', 'user', 'active'),
(6, 'Hippi', 'kookli45@rip.ru', NULL, '$2y$12$CksfLz4WCKmQH3JKiN.F/up8M9oUX70chChgjGltcelxLwLlCnE5a', NULL, '2026-11-23 03:05:40', '2026-12-02 10:43:26', 'author', 'active'),
(7, 'Pix', 'lilo09@fin.ru', NULL, '$2y$12$znM1s61IR01WIry2NCGEBufjTPsDdm7WO1Iv7NuAWH7JftM6GB9TK', NULL, '2026-11-27 02:55:01', '2026-11-27 02:55:01', 'author', 'active'),
(8, 'BE\'O', 'gigo01@email.vi', NULL, '$2y$12$Im8r0CcZ4T57BBsdw7JmBeDxLmgnw4hkzI.5Xwz15ELtiQHVrd0m2', NULL, '2026-12-04 02:17:39', '2026-12-04 02:17:39', 'user', 'active'),
(9, 'alt-J', 'uilalala12@email.lo', NULL, '$2y$12$A5ZqHH42O4Bcr1hnLkmhHe0o2AEvM4LhryaLv79e6LXtQRTY7UDyu', NULL, '2026-12-04 02:36:01', '2026-12-07 04:58:39', 'author', 'active'),
(10, 'Pop', 'yuio34@exmail.hip', NULL, '$2y$12$dfc5inR8sG9aBJJNs/dMuOCsHZl4b.ivlx3CZ5bZpkSowzFBFiQDy', NULL, '2026-12-07 06:17:22', '2026-12-08 04:19:27', 'author', 'active');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Индексы таблицы `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Индексы таблицы `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Индексы таблицы `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Индексы таблицы `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Индексы таблицы `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `posts_user_id_foreign` (`user_id`);

--
-- Индексы таблицы `post_tag`
--
ALTER TABLE `post_tag`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_tag_post_id_foreign` (`post_id`),
  ADD KEY `post_tag_tag_id_foreign` (`tag_id`);

--
-- Индексы таблицы `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Индексы таблицы `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tags_name_unique` (`name`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `applications`
--
ALTER TABLE `applications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT для таблицы `posts`
--
ALTER TABLE `posts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT для таблицы `post_tag`
--
ALTER TABLE `post_tag`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT для таблицы `tags`
--
ALTER TABLE `tags`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `post_tag`
--
ALTER TABLE `post_tag`
  ADD CONSTRAINT `post_tag_post_id_foreign` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `post_tag_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
