-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 19, 2026 at 09:31 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hotel`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', 'admin', '2026-06-17 06:59:25');

-- --------------------------------------------------------

--
-- Table structure for table `gallery_images`
--

CREATE TABLE `gallery_images` (
  `id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery_images`
--

INSERT INTO `gallery_images` (`id`, `image_path`, `uploaded_at`) VALUES
(1, 'uploads/gallery/gal_6a34e9e569e3d.webp', '2026-06-19 07:04:05'),
(2, 'uploads/gallery/gal_6a34e9e577a49.webp', '2026-06-19 07:04:05'),
(3, 'uploads/gallery/gal_6a34e9e5788b1.webp', '2026-06-19 07:04:05'),
(4, 'uploads/gallery/gal_6a34e9e57956a.webp', '2026-06-19 07:04:05'),
(5, 'uploads/gallery/gal_6a34e9e57a0eb.webp', '2026-06-19 07:04:05'),
(6, 'uploads/gallery/gal_6a34e9e57ac54.webp', '2026-06-19 07:04:05'),
(7, 'uploads/gallery/gal_6a34e9e57b8a1.jpeg', '2026-06-19 07:04:05'),
(8, 'uploads/gallery/gal_6a34e9e57c428.jpeg', '2026-06-19 07:04:05'),
(9, 'uploads/gallery/gal_6a34e9e57cff4.jpeg', '2026-06-19 07:04:05'),
(10, 'uploads/gallery/gal_6a34e9e57db6f.jpeg', '2026-06-19 07:04:05'),
(11, 'uploads/gallery/gal_6a34e9e57e612.jpeg', '2026-06-19 07:04:05');

-- --------------------------------------------------------

--
-- Table structure for table `hero_banners`
--

CREATE TABLE `hero_banners` (
  `id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `heading` varchar(255) NOT NULL,
  `sub_heading` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hero_banners`
--

INSERT INTO `hero_banners` (`id`, `image_path`, `heading`, `sub_heading`, `created_at`) VALUES
(1, 'uploads/hero-banner/1781680958_edit_Gemini_Generated_Image_62cfas62cfas62cf.png', 'The Complete Hospitality Experience', 'From restful nights to grand celebrations, experience world-class service tailored entirely to your needs.', '2026-06-17 07:05:16'),
(2, 'uploads/hero-banner/1781679978_WhatsApp_Image_2026_06_17_at_11.43.50_AM.jpeg', 'Retreat to Modern Elegance', 'Unwind in spacious, thoughtfully appointed rooms offering the perfect blend of premium amenities and timeless comfort.', '2026-06-17 07:06:18'),
(3, 'uploads/hero-banner/1781680017_WhatsApp_Image_2026_06_17_at_11.43.56_AM__2_.jpeg', 'Celebrate Your Grandest Moments', 'Transform your special occasions into unforgettable memories in our expansive and beautifully designed banquet halls.', '2026-06-17 07:06:57'),
(4, 'uploads/hero-banner/1781681425_edit_WhatsApp_Image_2026_06_17_at_11.43.55_AM__2_.jpeg', 'Elevate Your Business Gatherings', 'Host impactful meetings and corporate events in our state-of-the-art, fully equipped conference suites.', '2026-06-17 07:08:23'),
(5, 'uploads/hero-banner/1781680422_WhatsApp_Image_2026_06_17_at_11.43.56_AM__1___1_.jpeg', 'Welcome to a World of Refined Luxury', 'Step into an environment of premium hospitality where every detail is carefully crafted to exceed your highest expectations.', '2026-06-17 07:13:42');

-- --------------------------------------------------------

--
-- Table structure for table `hotel_bookings`
--

CREATE TABLE `hotel_bookings` (
  `id` int(11) NOT NULL,
  `booking_id` varchar(50) NOT NULL,
  `room_id` int(11) NOT NULL,
  `room_name` varchar(255) NOT NULL,
  `guest_name` varchar(255) NOT NULL,
  `guest_phone` varchar(50) NOT NULL,
  `guest_address` text DEFAULT NULL,
  `visit_purpose` text DEFAULT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `adults` int(11) NOT NULL,
  `children` int(11) NOT NULL,
  `total_days` int(11) NOT NULL,
  `total_price` varchar(100) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_status` varchar(50) DEFAULT 'Pending',
  `razorpay_payment_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotel_bookings`
--

INSERT INTO `hotel_bookings` (`id`, `booking_id`, `room_id`, `room_name`, `guest_name`, `guest_phone`, `guest_address`, `visit_purpose`, `check_in`, `check_out`, `adults`, `children`, `total_days`, `total_price`, `payment_method`, `payment_status`, `razorpay_payment_id`, `created_at`) VALUES
(1, 'HM-100880E3', 2, 'Deluxe AC Room', 'Dipanshu Singh', '9876543210', '', '', '2026-06-19', '2026-06-23', 2, 0, 4, '5996', 'Online', 'Success', 'pay_T30trgSLhdq8Jq', '2026-06-18 07:35:16');

-- --------------------------------------------------------

--
-- Table structure for table `hotel_contacts`
--

CREATE TABLE `hotel_contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('Unread','Read','Resolved') DEFAULT 'Unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotel_contacts`
--

INSERT INTO `hotel_contacts` (`id`, `name`, `phone`, `email`, `subject`, `message`, `status`, `created_at`) VALUES
(1, 'Dipanshu ', '9876543210', 'rathoredipanshu21@gmail.com', 'Room Booking', 'test', 'Unread', '2026-06-18 10:20:40'),
(2, 'Dipanshu', '9876543210', '', 'Room Booking', 'Preferred Booking Date: 10 October 2026\n\nAdditional Message: ', '', '2026-06-19 07:15:48');

-- --------------------------------------------------------

--
-- Table structure for table `hotel_rooms`
--

CREATE TABLE `hotel_rooms` (
  `id` int(11) NOT NULL,
  `room_name` varchar(255) NOT NULL,
  `short_desc` text NOT NULL,
  `long_desc` text NOT NULL,
  `details` text NOT NULL,
  `amenities` text NOT NULL,
  `check_in_time` varchar(50) NOT NULL,
  `check_out_time` varchar(50) NOT NULL,
  `price_per_day` varchar(100) NOT NULL,
  `status` enum('Free','Booked') DEFAULT 'Free',
  `images` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotel_rooms`
--

INSERT INTO `hotel_rooms` (`id`, `room_name`, `short_desc`, `long_desc`, `details`, `amenities`, `check_in_time`, `check_out_time`, `price_per_day`, `status`, `images`, `created_at`) VALUES
(1, 'Deluxe Non-AC Room', 'A beautifully clean, budget-friendly room offering natural ventilation and essential comforts.', 'Our Deluxe Non-AC Room is the ideal choice for smart travelers who seek the high hospitality standards of a 3-star hotel while traveling on a budget. This room is thoughtfully designed to remain cool and comfortable through excellent natural ventilation, large windows, and high-speed ceiling fans. Despite being a highly economical option, we have not compromised on quality, cleanliness, or style. The room features a comfortable double bed dressed in fresh, hygienic linens to ensure a restful night\'s sleep after a busy day of exploring or business meetings. The interiors are simple, clean, and highly functional, providing a peaceful environment free of unnecessary distractions. Guests have access to a pristine attached bathroom with a continuous water supply and basic toiletries. You still get to enjoy our excellent 24/7 room service, complimentary standard Wi-Fi, and the secure, welcoming environment of Hotel Madhuvan. It is the perfect choice for solo travelers, backpackers, or anyone looking for a reliable yet affordable stay.', '250 sq.ft | 1 Double Bed | High-Speed Ceiling Fan | Natural Ventilation\r\n', 'Free Wi-Fi, Non-AC, Ceiling Fan, Attached Bathroom, Intercom, Room Service, Wardrobe', '', '', '999', 'Free', '[\"uploads/rooms/room_6a338f409d1f7.avif\",\"uploads/rooms/room_6a338f409d794.avif\"]', '2026-06-18 06:25:04'),
(2, 'Deluxe AC Room', 'Elegant air-conditioned comfort offering an ideal balance of modern amenities and affordability.', 'Step into a perfectly chilled sanctuary with our Deluxe AC Room. This category is highly popular among both corporate travelers and tourists looking for comfortable, modern accommodations at a sensible price point. Featuring powerful and quiet air conditioning, this room allows you to completely shut out the heat and humidity of the outside world. The room is beautifully furnished with a cozy queen-size bed, crisp linens, and modern, minimalist decor that creates a bright and welcoming atmosphere. Relax after a long day by watching your favorite channels on the flat-screen smart TV, or catch up on work at the convenient desk setup. The attached contemporary bathroom is impeccably clean and features high-pressure hot and cold water options alongside fresh towels. With prompt room service just a call away, the Deluxe AC Room ensures your stay is completely effortless, deeply relaxing, and up to true 3-star standards.', '280 sq.ft | 1 Queen Bed | Modern Minimalist Decor | Work Desk\r\n', 'Free High-Speed Wi-Fi, Air Conditioning, Smart TV, Tea/Coffee Maker, 24/7 Hot Water, Daily Housekeeping', '', '', '1499', 'Free', '[\"uploads/rooms/room_6a338fca237b3.avif\",\"uploads/rooms/room_6a338fca23b72.avif\",\"uploads/rooms/room_6a338fca23fba.avif\"]', '2026-06-18 06:27:22'),
(3, 'Executive Twin Non-AC Room', 'Ideal for friends or colleagues sharing a room on a budget, featuring two single beds and ceiling fans.', 'Perfect for friends, colleagues, or tour groups traveling together on a budget, the Executive Twin Non-AC Room offers the ideal solution for shared accommodation without sacrificing personal space or quality. This thoughtfully designed room features two separate, highly comfortable single twin beds, each fitted with premium mattresses and soft pillows to ensure both guests get a fantastic night\'s sleep. The layout is optimized to provide ample space for moving around and safely storing your luggage, and it is kept breezy and well-ventilated by powerful, high-speed ceiling fans. It includes a shared seating area and a well-lit work desk for your convenience. Guests also enjoy complimentary Wi-Fi to stay connected with family or complete corporate tasks. The modern en-suite bathroom is spacious and pristine, equipped with reliable shower facilities and clean towels. Enjoy the convenience of shared hotel comfort at an excellent value, backed by our friendly staff who are always ready to assist you.', '320 sq.ft | 2 Single Twin Beds | Luggage Space | Well-Ventilated Layout', 'Free Wi-Fi, Non-AC, Twin Beds, Ceiling Fan, Work Desk, Attached Bathroom, Intercom, Room Service', '', '', '1200', 'Free', '[\"uploads/rooms/room_6a339075053a6.png\"]', '2026-06-18 06:30:13'),
(4, 'Executive Twin AC Room', 'Premium shared accommodation featuring full air conditioning and dual single beds for professionals.', 'Designed specifically for corporate colleagues, business partners, or companions who prefer separate beds, our Executive Twin AC Room provides premium comfort and top-tier functionality. The room is fully air-conditioned, allowing both occupants to rest in a perfectly controlled climate. It features two plush single beds with independent linen setups and premium orthopedic support to ensure absolute relaxation. The contemporary design offers a sleek, professional aesthetic, completed with a dedicated workspace, multi-device charging docks, and a modern wardrobe. Entertainment is seamlessly covered by a crisp, wall-mounted flat-screen smart TV. The pristine en-suite bathroom is highly modern, featuring luxury rain showers and complimentary premium toiletries. Combined with our signature hospitality, express laundry services, and high-speed Wi-Fi network, this room offers a highly efficient, comfortable, and prestigious shared accommodation option for any business trip or casual visit.', '340 sq.ft | 2 Premium Single Beds | Corporate Setup | City View', 'Free Corporate Wi-Fi, Air Conditioning, Twin Beds, Smart TV, Tea/Coffee Maker, Rain Shower, Electronic Safe', '', '', '1799', 'Free', '[\"uploads/rooms/room_6a3390dea6c44.jpeg\",\"uploads/rooms/room_6a3390dea6e58.jpeg\"]', '2026-06-18 06:31:58'),
(5, 'Premium King Suite', 'A luxurious suite featuring an integrated lounge area, king bed, and superior amenities.', 'Indulge in the luxury of space and style with the Premium King Suite at Hotel Madhuvan. This masterfully designed room serves as an elegant retreat, offering an integrated lounge area complete with a sophisticated sofa setup where you can relax, stream your favorite movies, or host short business discussions in style. The centerpiece of the bedroom area is a majestic king-size bed fitted with a premium mattress and high-thread-count linens that guarantee an exceptional night of sleep. Fully air-conditioned with modern, user-friendly controls, the suite creates a soothing and premium atmosphere. The luxury extends to the en-suite bathroom, which features a spacious layout, top-tier sanitary fixtures, a powerful hot water rain shower, and complimentary plush towels and premium toiletries. With 24/7 personalized room service, an in-room minibar, and complimentary high-speed internet, the Premium King Suite delivers a highly sophisticated and deeply satisfying stay.', '420 sq.ft | 1 Luxury King Bed | Integrated Lounge Area | Elegant Decor', 'Free High-Speed Wi-Fi, Air Conditioning, 43-inch Smart TV, Mini Fridge, Sofa Set, Tea/Coffee Maker, Premium Bath Amenities', '', '', '2499', 'Free', '[\"uploads/rooms/room_6a33919eaf3dc.jpeg\"]', '2026-06-18 06:35:10'),
(6, 'Honeymoon Deluxe Room', 'Romantic romantic suite with beautiful premium lighting, custom floral setup options, and a bathtub.', 'Celebrate love and new beginnings in our enchanting Honeymoon Deluxe Room. Specifically curated to offer a deeply romantic and intimate atmosphere, this room features a gorgeous interior theme with soft, customizable ambient lighting and elegant drapery. The center of attention is a stunning, beautifully dressed king-size bed that can be decorated with custom floral arrangements upon request. A cozy couple\'s seating area is situated perfectly to enjoy private, in-room dining experiences from our multi-cuisine restaurant. The large, luxurious bathroom is a standout highlight, featuring a deep-soaking premium bathtub where you can completely unwind and relax. Fully air-conditioned and private, the room offers total peace and quiet, allowing couples to create unforgettable memories. Backed by our highly professional staff providing priority room service, complimentary welcome drinks, and total privacy, the Honeymoon Deluxe Room is the ultimate romantic escape.', '400 sq.ft | 1 Romantic King Bed | Deep-Soaking Bathtub | Couples Dining Area', 'Free High-Speed Wi-Fi, Air Conditioning, Smart TV, Bathtub, Mini Fridge, Priority Room Service, Welcome Amenities', '', '', '2999', 'Free', '[\"uploads/rooms/room_6a33944694418.png\",\"uploads/rooms/room_6a339446945c7.png\",\"uploads/rooms/room_6a33944694797.png\"]', '2026-06-18 06:46:30');

-- --------------------------------------------------------

--
-- Table structure for table `hotel_services`
--

CREATE TABLE `hotel_services` (
  `id` int(11) NOT NULL,
  `service_name` varchar(255) NOT NULL,
  `short_desc` text NOT NULL,
  `details` text NOT NULL,
  `key_specialities` text NOT NULL,
  `price_start` varchar(100) NOT NULL,
  `images` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotel_services`
--

INSERT INTO `hotel_services` (`id`, `service_name`, `short_desc`, `details`, `key_specialities`, `price_start`, `images`, `created_at`) VALUES
(1, 'Premium Rooms', 'Luxurious and cozy spaces designed for your utmost comfort and relaxation during your stay.', 'Welcome to your personal sanctuary at Hotel Madhuvan. Our Premium Rooms are meticulously designed to offer an unparalleled blend of modern elegance and supreme comfort, ensuring a restful retreat whether you are visiting Dhanbad for crucial business meetings or a relaxing getaway. Every room features a spacious layout, highlighted by plush, king-sized bedding with high-thread-count linens that guarantee a perfect night of sleep.\r\n\r\nThe contemporary decor creates a calming atmosphere, complemented by large windows that allow natural light to fill the space. Guests will enjoy top-tier amenities, including a flat-screen smart television for entertainment, a well-lit ergonomic workspace for business travelers, and seamless high-speed internet to stay connected. The en-suite bathrooms are equally luxurious, equipped with modern fixtures, consistent hot water access, and complimentary high-quality toiletries.\r\n\r\nFurthermore, our dedicated housekeeping and 24/7 room service teams are always on standby to cater to your every need, from late-night dining to extra fresh towels. We prioritize your peace of mind and absolute comfort, making our accommodations the finest choice in the region. Experience true hospitality from the moment you check in until your departure.', 'King-Sized Bed, Free High-Speed Wi-Fi, 24/7 Room Service, Smart TV, Ergonomic Workspace, Premium Toiletries, Air Conditioning, Daily Housekeeping , Parking ', '799', '[\"uploads/services/srv_6a32789485f65.jpeg\",\"uploads/services/srv_6a327894861bc.jpeg\",\"uploads/services/srv_6a32789486418.jpeg\",\"uploads/services/srv_6a32789486709.jpeg\",\"uploads/services/srv_6a3278948691a.jpeg\",\"uploads/services/srv_6a32789486b1c.jpeg\"]', '2026-06-17 10:36:04'),
(2, 'Fine Dining Restaurant', 'Savor exquisite multi-cuisine delights crafted by our expert chefs in a luxurious and welcoming setting.', 'Embark on a culinary journey like no other at Hotel Madhuvan’s signature Fine Dining Restaurant. Designed to offer a sophisticated and warm ambiance, our restaurant is the perfect destination for family dinners, romantic dates, or professional business lunches. Our menu features an extensive array of mouth-watering multi-cuisine delicacies, ranging from authentic North Indian and regional specialties to exquisite Continental and Chinese dishes.\r\n\r\nEvery meal is a masterpiece, meticulously prepared by our seasoned executive chefs using only the freshest, highest-quality ingredients. We uphold the strictest standards of hygiene and food safety in our state-of-the-art kitchens, ensuring that every bite is as safe as it is delicious. The elegant interior decor, soft background music, and comfortable seating create a truly immersive dining atmosphere.\r\n\r\nPaired with our highly attentive and courteous waitstaff, we guarantee an exceptional table service experience that anticipates your every need. Whether you are craving a hearty morning breakfast, a quick mid-day business lunch, or a lavish multi-course dinner, our restaurant promises a gastronomic experience that will delight your palate and leave you coming back for more.', 'Multi-Cuisine Menu, Authentic Indian Dishes, State-of-the-Art Hygiene, Ambient Dining Atmosphere, Attentive Table Service, Buffet Options, Family Friendly, Expert Executive Chefs', '149', '[\"uploads/services/srv_6a3279c1db6ad.jpeg\",\"uploads/services/srv_6a3279c1db988.jpeg\",\"uploads/services/srv_6a3279c1dbc1e.jpeg\",\"uploads/services/srv_6a3279c1dbe69.jpeg\",\"uploads/services/srv_6a3279c1dc180.jpeg\"]', '2026-06-17 10:41:05'),
(3, 'Grand Banquet Halls', 'Elegant and spacious venues perfect for hosting unforgettable weddings, corporate galas, and grand celebrations.', 'Make your monumental life events truly spectacular at Hotel Madhuvan\'s Grand Banquet Halls. Designed to exude luxury and grandeur, our expansive, pillar-less banquet spaces are the premier choice in Dhanbad for hosting unforgettable weddings, lavish receptions, corporate galas, and large-scale social gatherings. The sophisticated interiors serve as a versatile canvas, featuring high ceilings, gorgeous chandeliers, and customizable ambient lighting to match the exact mood and theme of your special day.\r\n\r\nWe understand that organizing a grand event can be stressful, which is why we provide a dedicated, professional event management team to handle every single detail. From arranging breathtaking floral decorations and elegant seating layouts to coordinating seamless audio-visual setups for presentations or DJ nights, we have it completely covered.\r\n\r\nFurthermore, our expert culinary team works closely with you to design a customized, multi-course catering menu that will leave your guests amazed. With ample parking space, top-tier security, and impeccable hospitality, our Grand Banquet Halls ensure that your celebration is executed flawlessly, leaving you free to enjoy the moment and create beautiful memories with your loved ones.', 'Spacious Pillar-less Hall, Customizable Decor, Dedicated Event Manager, Premium In-house Catering, Advanced Audio-Visual Setup, Ambient Lighting, Valet Parking, DJ & Entertainment Ready', '9999', '[\"uploads/services/srv_6a327a9fdb8dd.jpeg\",\"uploads/services/srv_6a327a9fdbcf3.jpeg\",\"uploads/services/srv_6a327a9fdbf55.jpeg\",\"uploads/services/srv_6a327c1b56d59.webp\",\"uploads/services/srv_6a327c1b5714b.webp\",\"uploads/services/srv_6a327c28c9974.avif\"]', '2026-06-17 10:44:47'),
(4, 'Modern Conference Halls', 'Fully equipped, high-tech modern spaces designed for professional corporate meetings, seminars, and training sessions.', 'Host your next corporate event with absolute confidence at Hotel Madhuvan’s Modern Conference Halls. Situated in a prime, accessible location in Dhanbad, our tech-enabled meeting spaces are engineered to provide a seamless professional environment for businesses of all sizes. Whether you are conducting a high-stakes board meeting, an extensive corporate training seminar, or a collaborative team-building workshop, our halls offer the ideal setting to foster productivity and focus.\r\n\r\nEach conference hall features ergonomic corporate seating, reliable high-speed Wi-Fi, and top-of-the-line audio-visual equipment, including crisp HD projectors and crystal-clear sound systems. We offer highly flexible seating arrangements—from classic boardroom setups to spacious theater-style rows—to perfectly accommodate your specific itinerary and guest count.\r\n\r\nBeyond the technology, our dedicated corporate event staff is always on hand to provide prompt technical support and seamless hospitality. To keep your team energized, we offer customizable corporate catering packages, ranging from premium coffee breaks with light refreshments to full-course executive buffet lunches. Experience a hassle-free, highly professional venue where your business objectives take center stage.', 'HD Projectors & Screens, High-Speed Corporate Wi-Fi, Ergonomic Seating, Flexible Layouts, Dedicated Technical Support, Executive Catering, Whiteboards & Stationery, Soundproof Environment', '3999', '[\"uploads/services/srv_6a327d3d7b5ce.avif\",\"uploads/services/srv_6a327d53d74b7.jpeg\"]', '2026-06-17 10:55:08'),
(5, 'Swimming Pool', 'A crystal-clear, luxurious oasis designed for ultimate relaxation, refreshing morning dips, and leisurely afternoons.', 'Dive into pure tranquility at Hotel Madhuvan’s pristine swimming pool. Designed as a luxurious oasis for our guests, the pool area offers the perfect escape from the bustling city. Whether you prefer an invigorating morning swim to kickstart your day or a relaxing evening dip to unwind, our crystal-clear waters are maintained to the highest standards of hygiene and safety.\r\n\r\nThe spacious pool deck is beautifully landscaped and lined with comfortable, premium sun loungers, making it an ideal spot to soak up the sun, read a book, or simply relax with a refreshing beverage from our attentive poolside service. We also feature a safely designated shallow section, ensuring a fun and secure environment for families traveling with younger children.\r\n\r\nWith soft ambient lighting transforming the space into a magical retreat at night, the pool area serves as the ultimate relaxation hub. Fresh complimentary towels, proper safety equipment, and our courteous staff are always on hand to provide a seamless, resort-like leisure experience throughout your entire stay with us.', 'Crystal-Clear Water, Premium Sun Loungers, Poolside Beverage Service, Dedicated Kids Section, Fresh Towels Provided, High Hygiene Standards, Evening Ambient Lighting, Relaxing Atmosphere', 'Complimentary for Guests', '[\"uploads/services/srv_6a327f4021a49.webp\",\"uploads/services/srv_6a327f74e24f9.avif\"]', '2026-06-17 11:04:01'),
(6, 'Rooftop Terrace', 'Stunning open-air venues perfect for evening parties, casual get-togethers, and vibrant celebrations under the stars.', 'Elevate your celebrations to new heights at Hotel Madhuvan’s breathtaking open-air Rooftop Terrace. Designed to provide a vibrant and unforgettable atmosphere, this stunning outdoor venue is the ultimate setting for evening parties, cocktail receptions, birthday bashes, and intimate social gatherings under the night sky. The terrace boasts a beautifully arranged layout featuring plush lounge seating, premium artificial turf, and a dedicated stage area that can be completely customized to suit your specific event theme.\r\n\r\nAs the sun sets, the space truly comes alive with mesmerizing ambient string lighting and a refreshing evening breeze, creating a magical and highly photogenic environment for you and your guests. Whether you are hosting a lively DJ night, a serene family dinner, or a corporate networking event, our Rooftop Terrace offers unmatched versatility and charm.\r\n\r\nTo ensure a flawless experience, our dedicated event staff and in-house catering team are fully equipped to provide delicious multi-cuisine food stations, live counters, and exceptional hospitality. Enjoy the perfect blend of scenic outdoor ambiance and premium hotel service, making your special occasion a memorable highlight for everyone in attendance.', 'Open-Air Venue, Ambient String Lighting, Plush Lounge Seating, Customizable Stage, Premium Artificial Turf, Live Food Counters, Dedicated Event Staff, Panoramic Views', 'Custom rate', '[\"uploads/services/srv_6a32854ae47f5.jpeg\",\"uploads/services/srv_6a32854ae4c51.jpeg\",\"uploads/services/srv_6a32854ae4f79.jpeg\",\"uploads/services/srv_6a32854ae52d4.jpeg\",\"uploads/services/srv_6a32854ae55fc.jpeg\",\"uploads/services/srv_6a32854ae58a0.jpeg\",\"uploads/services/srv_6a32854ae5b95.jpeg\"]', '2026-06-17 11:30:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `gallery_images`
--
ALTER TABLE `gallery_images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hero_banners`
--
ALTER TABLE `hero_banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hotel_bookings`
--
ALTER TABLE `hotel_bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hotel_contacts`
--
ALTER TABLE `hotel_contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hotel_rooms`
--
ALTER TABLE `hotel_rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hotel_services`
--
ALTER TABLE `hotel_services`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `gallery_images`
--
ALTER TABLE `gallery_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `hero_banners`
--
ALTER TABLE `hero_banners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `hotel_bookings`
--
ALTER TABLE `hotel_bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hotel_contacts`
--
ALTER TABLE `hotel_contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `hotel_rooms`
--
ALTER TABLE `hotel_rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `hotel_services`
--
ALTER TABLE `hotel_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
