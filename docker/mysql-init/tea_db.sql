-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: db
-- Generation Time: Jan 14, 2026 at 07:32 PM
-- Server version: 8.1.0
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tea_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` int NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `preview` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `cover_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Articles for my site';

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `title`, `preview`, `content`, `cover_image`, `created_at`) VALUES
(1, 'Tea history', 'What place tea plant originated from? What is the legend about creation of the beverage and how it spread around the world? Let\'s uncover the truth behind origin of this wonderful drink! ', 'Tea, one of the world’s oldest beverages, originates from the wild plant Camellia sinensis, native to the forests of southwestern China, northern Myanmar, and northeastern India. Historical records suggest that tea was first consumed as a medicinal drink in China around 2737 BCE, when Emperor Shen Nong reportedly discovered its stimulating effects from leaves that accidentally fell into boiling water. By the Tang dynasty (7th–10th centuries CE), tea had become a central part of Chinese culture, celebrated for both its taste and health benefits, and detailed in early texts like The Classic of Tea by Lu Yu. Tea spread to Japan in the 8th century via Buddhist monks, evolving into formalized tea ceremonies. European traders, beginning in the 16th century, introduced tea to the West, where it quickly gained popularity, especially in Britain, leading to large-scale plantations in India and Sri Lanka. Over centuries, tea has grown from a wild plant consumed for medicinal purposes to a global cultural and economic phenomenon, with diverse varieties, rituals, and traditions worldwide.', 'img/articles/article1/cover.jpg', '2025-12-26 21:40:22'),
(2, 'Tea culture in China', 'Learn more about history and form of the tea culture in a country it originated from!', 'China is the birthplace of all major tea types—green, black (known in China as red tea), oolong, white, yellow, and dark teas such as pu’er. Each variety reflects the geography and climate of its origin, from the misty mountains of Fujian to the ancient tea forests of Yunnan. Drinking tea is not merely about taste, but about appreciating aroma, color, and the quiet mood it creates.\r\n\r\nOne of the most distinctive expressions of Chinese tea culture is the gongfu tea ceremony, especially popular in southern China. “Gongfu” means skill and effort, emphasizing careful brewing with small teapots and cups. The process highlights patience, precision, and mindfulness rather than formality or spectacle.\r\n\r\nTea also plays an important social role. It is offered to guests as a sign of hospitality, used in family rituals, and presented to elders as a gesture of respect. In traditional weddings, serving tea symbolizes gratitude and the joining of families.\r\n\r\nMore than a beverage, tea in China represents balance between nature and humanity. Whether enjoyed alone in quiet reflection or shared in lively conversation, tea continues to connect people to history, philosophy, and the rhythms of daily life.', 'img/articles/article2/cover.jpg', '2026-01-14 18:19:40'),
(3, 'Tea culture in Japan', 'Learn more about connection that tea shares with land of the rising sun! Tea ceremony, types and much more...', 'Tea in Japan is more than a drink—it is a symbol of harmony, mindfulness, and tradition. Introduced from China in the 8th century, tea gradually became an integral part of Japanese culture, evolving into a uniquely Japanese practice that blends art, ritual, and daily life.\r\n\r\nThe cornerstone of Japanese tea culture is the chanoyu, or tea ceremony. Unlike casual tea drinking, chanoyu is a highly ritualized process focused on preparing and serving matcha, a powdered green tea. Every movement is deliberate, from the cleaning of utensils to the arrangement of the tea room, reflecting principles of harmony (wa), respect (kei), purity (sei), and tranquility (jaku). The ceremony is as much about cultivating inner calm as it is about enjoying tea.\r\n\r\nJapan is famous for its green teas, including sencha, gyokuro, and matcha, each valued for its subtle flavors and seasonal qualities. Tea drinking in Japan emphasizes aesthetics and attentiveness: the shape of the teacup, the color of the tea, and even the view from the tea room contribute to the experience.\r\n\r\nTea is also a social connector. It is offered to guests to express respect and hospitality and is incorporated into seasonal festivals, casual gatherings, and formal celebrations. Unlike in China, where multiple tea types are celebrated, Japanese tea culture centers on the ritual and appreciation of green tea, reflecting a philosophy of simplicity and mindfulness.\r\n\r\nIn Japan, tea is more than a beverage—it is a way of life. It embodies balance, contemplation, and the beauty of the present moment, creating a space where history, art, and nature converge in every cup. \r\n\r\nIf you want, I can also write a short comparative piece showing the main differences between Chinese and Japanese tea culture. It’s fascinating to see how the two traditions diverged!', 'img/articles/article3/cover.jpg', '2026-01-14 18:37:23');

-- --------------------------------------------------------

--
-- Table structure for table `good_images`
--

CREATE TABLE `good_images` (
  `id` int NOT NULL,
  `good_id` int NOT NULL,
  `src` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `caption` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `good_images`
--

INSERT INTO `good_images` (`id`, `good_id`, `src`, `title`, `caption`) VALUES
(2, 1, 'img/shop/Sencha/Sencha.jpg', 'Sencha leaves', NULL),
(3, 1, 'img/shop/Sencha/Sencha_cup.jpg', 'Cup of Sencha Tea', NULL),
(4, 2, 'img/shop/Genmaicha/Genmaicha.jpg', 'Genmaicha ready for brewing', NULL),
(5, 2, 'img/shop/Genmaicha/Genmaicha_tea.jpg', 'Genmaicha after brewing', NULL),
(6, 3, 'img/shop/Matcha/Matcha_tea.jpg', 'Matcha tea powder', NULL),
(7, 3, 'img/shop/Matcha/Koicha.jpg', 'Koicha preparation ', NULL),
(8, 3, 'img/shop/Matcha/Usucha.jpg', 'Usucha preparation', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `id` int NOT NULL,
  `article_id` int NOT NULL,
  `src` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `caption` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Images for articles';

--
-- Dumping data for table `images`
--

INSERT INTO `images` (`id`, `article_id`, `src`, `title`, `caption`) VALUES
(1, 1, 'img/articles/article1/cover.jpg', 'Tea leaves after picking', ''),
(2, 1, 'img/articles/article1/tea_origin_map.jpg', 'Tea origin area', ''),
(3, 2, 'img/articles/article2/cover.jpg', 'Tea house', NULL),
(4, 2, 'img/articles/article2/turtleContainer.jpg', 'Turtle tea container', NULL),
(5, 2, 'img/articles/article2/Song tea preparation.jpg', 'Song dynasty tea preparation', NULL),
(6, 2, 'img/articles/article2/Gongfu tea preparation.jpg', 'Gongfu tea preparation', NULL),
(7, 2, 'img/articles/article2/Tea roasting.png', 'Tea roasting ', NULL),
(8, 2, 'img/articles/article2/Tea house interior.jpg', 'Tea house interior', NULL),
(9, 3, 'img/articles/article3/cover.jpg', 'Tea plantation', NULL),
(10, 3, 'img/articles/article3/Daily tea utensils.jpg', 'Daily tea utensils', NULL),
(11, 3, 'img/articles/article3/Tea_picking.jpg', 'Tea picking', NULL),
(12, 3, 'img/articles/article3/Ippodo tea merchant assemblers in Kyoto.jpg', 'Ippodo tea merchant assemblers in Kyoto', NULL),
(13, 3, 'img/articles/article3/Japanese tea ceremony.jpg', 'Japanese tea ceremony ', NULL),
(14, 3, 'img/articles/article3/Kanazawa rustic tea pavilion.jpg', 'Kanazawa rustic tea pavilion', NULL),
(15, 3, 'img/articles/article3/Matcha pasta.jpg', 'Matcha pasta', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `delivery_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='orders that cients make';

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_price`, `created_at`, `delivery_address`) VALUES
(41, 2, 25.00, '2026-01-14 15:10:13', 'AAAAAAAAAAAA');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `quantity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Items in the order ';

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `product_price`, `quantity`) VALUES
(13, 41, 1, 'Sencha ', 5.00, 5);

-- --------------------------------------------------------

--
-- Table structure for table `shop_goods`
--

CREATE TABLE `shop_goods` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `stock` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Goods for shop';

--
-- Dumping data for table `shop_goods`
--

INSERT INTO `shop_goods` (`id`, `name`, `description`, `image`, `stock`, `price`, `created_at`) VALUES
(1, 'Sencha ', 'Sencha (煎茶; lit. \'infused tea\') is a type of Japanese green tea (緑茶, ryokucha) which is prepared by infusing the processed whole tea leaves in hot water. This is as opposed to matcha (抹茶), powdered Japanese green tea, where the green tea powder is mixed with hot water and therefore the leaf itself is included in the beverage. Sencha is the most popular tea in Japan.\r\n\r\nThe flavour depends upon the season and place where it is produced, but shincha, or \'new tea\' from the first flush of the year, is considered the most delicious. Tea-picking in Japan begins in the south, gradually moving north with the spring warmth. During the winter, tea plants store nutrients, and the tender new leaves which sprout in the spring contain concentrated nutrients. Shincha represents these tender new leaves. The shincha season, depending upon the region of the plantation, is from early April to late May, specifically the 88th day after Setsubun which usually falls around February 4, a cross-quarter day traditionally considered the start of spring in Japan. Setsubun or Risshun is the beginning of the sexagenary cycle; therefore, by drinking sencha one can enjoy a year of good health.', 'img/shop/Sencha/Sencha.jpg', 995, 5.00, '2025-12-30 15:55:25'),
(2, 'Genmaicha', 'Genmaicha (玄米茶; \'brown rice tea\') is a Japanese green tea combined with roasted popped brown rice. It is sometimes referred to colloquially as \"popcorn tea\" because a few grains of the rice pop during the roasting process and resemble popcorn, or as \"people\'s tea\", as the rice served as a filler and reduced the price of the tea, making it historically more available for poorer Japanese. Today all segments of society drink genmaicha. It was also used by people fasting for religious purposes or who found themselves to be between meals for long periods of time.', 'img/shop/Genmaicha/Genmaicha.jpg', 255, 3.75, '2026-01-14 19:06:19'),
(3, 'Matcha', 'Matcha(Japanese: 抹茶) is a finely ground powder of green tea specially processed from shade-grown tea leaves. Shade growing gives matcha its characteristic bright green color and strong umami flavor. Matcha is typically consumed suspended in hot water.\r\n\r\nMatcha emerged from Japan, where, during the Muromachi period in the 16th century, Japanese tea farmers developed shade grown cultivation in order to produce a tea leaf called Tencha made specifically for milling into Matcha.[ This innovation constitutes the essential process that defines modern matcha from earlier forms of powdered tea. Most matcha is produced there today.[page needed] The traditional Japanese tea ceremony, typically known as chanoyu (茶の湯) or sadō/chadō (茶道), centers on the preparation, serving and drinking of matcha as hot tea, and embodies a meditative and spiritual practice.\r\n\r\nMatcha is also used to flavor and dye foods such as mochi and soba noodles, green tea ice cream, matcha lattes, and a variety of Japanese wagashi confectionery. For this purpose, matcha made green by color additives instead of expensive shade-grown matcha is often used.', 'img/shop/matcha/Matcha_tea.jpg', 30, 15.00, '2026-01-14 19:24:20');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `lastname` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `date_of_birth` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `name`, `lastname`, `date_of_birth`) VALUES
(2, 'admin', 'admin@gmail.com', '$2y$10$eWO93f/VcN9Ph/Z2A7xDveFZ0.sKLdRExkcmQ6poiLgDabz/iHayO', 'Maciej', 'Wieteska', '2004-07-07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `good_images`
--
ALTER TABLE `good_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `good_id` (`good_id`);

--
-- Indexes for table `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `article_id` (`article_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `shop_goods`
--
ALTER TABLE `shop_goods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `good_images`
--
ALTER TABLE `good_images`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `shop_goods`
--
ALTER TABLE `shop_goods`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `good_images`
--
ALTER TABLE `good_images`
  ADD CONSTRAINT `good_images_ibfk_1` FOREIGN KEY (`good_id`) REFERENCES `shop_goods` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `images`
--
ALTER TABLE `images`
  ADD CONSTRAINT `images_ibfk_1` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
