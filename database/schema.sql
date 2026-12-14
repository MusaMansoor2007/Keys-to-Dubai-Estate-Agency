-- Keys to Dubai – database schema with demo data
-- Demo accounts only. No real personal data.

-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Server version: 5.7.24
-- PHP Version: 8.3.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dubai_estate_agency`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `contact_messages`
--


-- --------------------------------------------------------

--
-- Table structure for table `favourites`
--

CREATE TABLE `favourites` (
  `user_id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `favourites`
--


-- --------------------------------------------------------

--
-- Table structure for table `properties`
--

CREATE TABLE `properties` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `type` enum('sale','rent') NOT NULL,
  `location` varchar(255) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `bedrooms` int(11) DEFAULT NULL,
  `bathrooms` int(11) DEFAULT NULL,
  `area` int(11) DEFAULT NULL,
  `description` text,
  `main_image` varchar(255) DEFAULT NULL,
  `listed_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `properties`
--

INSERT INTO `properties` (`id`, `title`, `type`, `location`, `price`, `bedrooms`, `bathrooms`, `area`, `description`, `main_image`, `listed_by`, `created_at`) VALUES
(5, 'Jumeria Islands villa', 'sale', 'Jumeria Islands, Dubai', '5000000.00', 5, 3, 7000, 'Discover refined island living in this stunning 5-bedroom, 3-bathroom villa located in the prestigious Jumeirah Islands community. Designed with clean architectural lines and a modern aesthetic, this home perfectly balances luxury, space, and privacy.\r\n\r\nSet on a generous plot, the villa welcomes you with a striking façade, landscaped gardens, and a sleek private driveway. Inside, expansive open-plan living and dining areas are bathed in natural light through floor-to-ceiling windows, creating a seamless connection between indoor and outdoor living. The modern kitchen is thoughtfully designed with high-quality finishes, ample storage, and functionality ideal for both everyday living and entertaining.\r\n\r\nThe villa offers five well-proportioned bedrooms, including a spacious master suite with large windows and serene views of the surrounding greenery. Bathrooms are finished to a contemporary standard, featuring elegant fittings and a calm, minimalist design.\r\n\r\nOutdoor spaces are equally impressive, with manicured gardens perfect for relaxation or hosting guests. The property also benefits from a private garage and access to the exclusive amenities Jumeirah Islands is known for, including scenic walking trails, lakes, parks, and close proximity to top schools, dining, and major road links.\r\n\r\nThis exceptional villa is ideal for families seeking a tranquil yet connected lifestyle in one of Dubai’s most sought-after residential enclaves.', NULL, 2, '2025-12-29 12:07:59'),
(6, 'palm Jumeria Villa', 'sale', 'Palm Jumeria Dubai', '120000000.00', 5, 4, 12000, 'Experience the pinnacle of beachfront living in this exceptional 5-bedroom, 4-bathroom villa located on the world-renowned Palm Jumeirah. Set directly on the water, this contemporary residence offers uninterrupted sea views, breathtaking Dubai skyline vistas, and an unrivalled sense of privacy and exclusivity.\r\n\r\nThe villa showcases elegant modern architecture with expansive floor-to-ceiling glazing, allowing natural light to flood the interiors while framing panoramic views of the Arabian Gulf. Open-plan living and dining areas flow seamlessly onto spacious terraces, creating the perfect setting for indoor-outdoor living and entertaining.\r\n\r\nA designer kitchen with premium finishes and integrated appliances anchors the home, ideal for both intimate family living and hosting on a grand scale. The five generously sized bedrooms include a stunning master suite with tranquil water views and a spa-inspired en-suite bathroom, complete with high-end fittings and refined detailing.\r\n\r\nOutdoors, the villa features a private swimming pool, lush landscaped surroundings, and direct access to the waterfront—perfect for relaxation or entertaining against a spectacular backdrop. Whether enjoying sunset views, alfresco dining, or quiet mornings by the water, every detail is designed to elevate the lifestyle experience.\r\n\r\nResidents benefit from Palm Jumeirah’s prestigious address, offering close proximity to luxury resorts, fine dining, beach clubs, and world-class amenities, while remaining just minutes from Dubai Marina, Downtown Dubai, and major transport links.\r\n\r\nThis remarkable villa represents a rare opportunity to own a statement waterfront home in one of Dubai’s most iconic and desirable locations.', NULL, 2, '2025-12-29 12:49:15'),
(7, 'Palm Jumeria Luxury Apartment', 'rent', 'Palm Jumeria Dubai', '3000000.00', 3, 1, 6000, 'Experience elevated living in this exceptional luxury residence offering breathtaking panoramic views across Palm Jumeirah, the Arabian Gulf, and Dubai’s iconic skyline. Designed for refined comfort and sophisticated entertaining, this home combines generous proportions with five-star private amenities.\r\n\r\nThe residence opens into an expansive living and entertaining space, beautifully finished with marble flooring, bespoke lighting, and floor-to-ceiling windows that flood the interiors with natural light. The formal lounge is ideal for hosting, while multiple seating areas create a seamless flow for both relaxation and social gatherings.\r\n\r\nA standout feature of the property is its private indoor swimming pool, offering year-round leisure in complete privacy. Complementing this is a dedicated entertainment room, perfect for recreation, games, or informal gatherings, all framed by uninterrupted city and sea views.\r\n\r\nThe kitchen and dining areas are thoughtfully designed for both everyday living and hosting on a grand scale, featuring premium finishes, ample space, and elegant detailing throughout.\r\n\r\nBedrooms are generously sized and offer tranquil retreats, with large windows capturing sweeping views and creating a calm, light-filled atmosphere. The residence is finished to a high standard throughout, reflecting timeless luxury and attention to detail.\r\n\r\nResidents benefit from a prestigious address, exceptional views, and resort-style living within easy reach of Dubai’s finest beaches, dining destinations, and lifestyle amenities.\r\n\r\nThis is a rare opportunity to secure a truly unique home offering space, privacy, and iconic views in one of Dubai’s most desirable locations.', NULL, 2, '2025-12-29 12:52:09'),
(8, 'Downtown Dubai penthouse', 'sale', 'Downtown Dubai', '750000000.00', 5, 5, 15000, 'Discover a rare expression of prestige and refinement in this extraordinary signature penthouse located in the heart of Downtown Dubai, offering commanding views of the city’s most iconic landmarks, including the Burj Khalifa.\r\n\r\nThis residence is defined by architectural grandeur and meticulous craftsmanship. Expansive living and entertaining spaces feature double-height ceilings, bespoke finishes, and floor-to-ceiling glazing that frames uninterrupted skyline and sea views. Every room is designed to deliver both visual impact and absolute comfort.\r\n\r\nThe interiors showcase refined materials—rich wood paneling, marble floors, sculptural lighting, and custom-designed furnishings—creating an atmosphere of understated elegance. Formal and informal living areas provide seamless flow for hosting on a grand scale or enjoying private moments above the city.\r\n\r\nThe penthouse features hotel-inspired amenities, including a private spa and massage suite, offering a true wellness retreat within the home. Bedrooms are tranquil sanctuaries, anchored by a master suite with panoramic views, a lavish walk-in wardrobe, and a spa-style en-suite bathroom finished to the highest standards.\r\n\r\nResidents enjoy access to world-class services and amenities synonymous with Downtown Dubai living, including concierge services, valet parking, wellness facilities, and proximity to fine dining, luxury retail, and cultural attractions—all just moments from Dubai Mall and the city’s premier lifestyle destinations.\r\n\r\nThis penthouse represents a once-in-a-generation opportunity to own a statement residence that combines iconic views, architectural excellence, and five-star living in one of the world’s most prestigious urban addresses.', NULL, 2, '2025-12-29 13:05:29'),
(9, 'Arabian ranches mansion', 'rent', 'Arabian ranches Dubai', '1100000.00', 3, 3, 12000, 'Set within one of Dubai’s most prestigious villa communities, this exceptional contemporary mansion in Arabian Ranches represents the perfect fusion of architectural elegance, space, and refined living. Designed with clean lines and expansive glazing, the residence offers a seamless connection between indoor sophistication and tranquil outdoor surroundings.\r\n\r\nThe striking façade opens into grand, light-filled interiors featuring double-height living spaces, bespoke finishes, and floor-to-ceiling windows that frame lush greenery and serene water views. The main living and reception areas are thoughtfully designed for both formal entertaining and relaxed family living, with a natural flow throughout the home.\r\n\r\nAt the heart of the residence lies a stunning designer kitchen and dining area, finished with premium materials, custom cabinetry, and generous proportions—ideal for hosting private dinners or large gatherings. Multiple living lounges provide flexibility, each curated with refined textures and contemporary detailing.\r\n\r\nThe mansion’s private quarters are equally impressive, with expansive bedroom suites offering privacy, comfort, and elegant finishes. The master suite is a true sanctuary, featuring a luxurious en-suite bathroom, walk-in wardrobes, and peaceful views over the landscaped grounds and water features.\r\n\r\nOutdoors, the property is complemented by beautifully landscaped gardens, expansive terraces, and a private swimming pool overlooking the water, creating a resort-style atmosphere ideal for relaxation and entertaining. Every element has been designed to maximize privacy while embracing the natural surroundings.\r\n\r\nLocated in Arabian Ranches, residents enjoy a family-friendly yet exclusive lifestyle, with access to championship golf courses, equestrian facilities, parks, schools, and community amenities, all within easy reach of Dubai’s key destinations.\r\n\r\nThis remarkable mansion offers a rare opportunity to own a statement home that combines contemporary design, waterfront serenity, and prestigious community living in one of Dubai’s most sought-after residential enclaves.', NULL, 2, '2025-12-29 13:43:55'),
(10, 'Emirates Hill Mansion', 'rent', 'Emirates Hill, Dubai', '200000.00', 3, 3, 7000, 'Architectural Masterpiece Mansion | Emirates Hills, Dubai\r\n\r\nLocated within the exclusive gated enclave of Emirates Hills, this exceptional contemporary mansion represents the pinnacle of elite living in Dubai. Designed with striking architectural balance and surrounded by mature landscaping, the residence offers privacy, prestige, and timeless sophistication.\r\n\r\nThe exterior showcases clean modern lines, expansive glazing, and refined material finishes, creating a commanding yet elegant presence. Upon entry, the home reveals grand, light-filled interiors with double-height spaces and seamless transitions between indoor and outdoor living areas.\r\n\r\nThe main living and entertaining zones are thoughtfully curated for both formal occasions and everyday comfort, featuring floor-to-ceiling windows, bespoke detailing, and an abundance of natural light. Multiple lounges and reception areas offer versatility, while maintaining a cohesive sense of luxury throughout the home.\r\n\r\nAt the heart of the mansion is a designer kitchen and dining space, crafted with premium materials, custom cabinetry, and generous proportions—perfect for hosting private dinners or large-scale entertaining. Every space has been designed with meticulous attention to detail and functionality.\r\n\r\nThe private bedroom suites are tranquil retreats, each offering spacious layouts, elegant finishes, and serene views of the landscaped gardens. The master suite stands as a true sanctuary, complete with a luxurious en-suite bathroom, walk-in wardrobes, and refined architectural detailing.\r\n\r\nOutdoors, lush gardens surround the property, providing a resort-style atmosphere ideal for relaxation and entertaining. The grounds offer ample space for outdoor seating, leisure areas, and a private swimming pool, all framed by mature greenery that enhances privacy and exclusivity.\r\n\r\nResidents of Emirates Hills enjoy one of Dubai’s most prestigious addresses, with proximity to championship golf courses, elite schools, fine dining, and key business districts, all while enjoying the security and serenity of this world-renowned community.\r\n\r\nThis mansion is a rare opportunity to acquire a statement residence that combines contemporary design, exceptional craftsmanship, and one of Dubai’s most coveted locations.', NULL, 2, '2025-12-30 13:48:48');

-- --------------------------------------------------------

--
-- Table structure for table `property_images`
--

CREATE TABLE `property_images` (
  `id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `property_images`
--


-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `role` enum('customer','agent','admin') NOT NULL DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `password_hash`, `phone`, `role`, `created_at`) VALUES
(1, 'Demo', 'Admin', 'admin@demo.test', '$2y$10$lLz56o96VIeH73YHdDVbKutrH4/IViV4HE4zj9q0jCwYnWQS9BlIq', NULL, 'admin', '2026-01-06 22:03:42'),
(2, 'Demo', 'Agent', 'agent@demo.test', '$2y$10$eC4sz8ztJp0.Z4PmXahcU.6TmMzSl7ZwfH3seRwV7vcNcaFpwiRI2', NULL, 'agent', '2025-12-29 12:04:23'),
(3, 'Demo', 'Customer', 'customer@demo.test', '$2y$10$f22VhIfT6yKCp..HJ6Yg0uHz3pSVuF24zD7uiUpDfNw4cP5qS5pGS', NULL, 'customer', '2026-01-06 22:04:12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `favourites`
--
ALTER TABLE `favourites`
  ADD PRIMARY KEY (`user_id`,`property_id`),
  ADD KEY `fk_favourites_property` (`property_id`);

--
-- Indexes for table `properties`
--
ALTER TABLE `properties`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_properties_users` (`listed_by`);

--
-- Indexes for table `property_images`
--
ALTER TABLE `property_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_property_images_property` (`property_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT for table `properties`
--
ALTER TABLE `properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `property_images`
--
ALTER TABLE `property_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `favourites`
--
ALTER TABLE `favourites`
  ADD CONSTRAINT `fk_favourites_property` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_favourites_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `properties`
--
ALTER TABLE `properties`
  ADD CONSTRAINT `fk_properties_users` FOREIGN KEY (`listed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `property_images`
--
ALTER TABLE `property_images`
  ADD CONSTRAINT `fk_property_images_property` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
