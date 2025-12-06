-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 06, 2025 at 09:18 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `task`
--

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `short_description` text NOT NULL,
  `content` longtext NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('published','draft') NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `slug`, `category_id`, `short_description`, `content`, `image`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Getting Started with Laravel 11', 'getting-started-with-laravel-11', 2, 'A comprehensive guide to starting your journey with Laravel 11, the latest version of the popular PHP framework.', 'Laravel 11 brings exciting new features and improvements to the beloved PHP framework. In this guide, we\'ll walk through the basics of setting up a new Laravel project and explore its key features.\n\nLaravel has always been known for its elegant syntax and developer-friendly approach. With version 11, the team has focused on improving performance and adding new tools that make development even more enjoyable.\n\nKey topics we\'ll cover:\n- Installation and setup\n- Directory structure\n- Routing basics\n- Controllers and views\n- Database migrations\n\nWhether you\'re new to Laravel or upgrading from a previous version, this guide will help you get started quickly.', 'blogs/rvxDEV3c4dlKaAz7TiUlzOGHyciTdFK1kAfH99qj.webp', 'published', '2025-11-06 01:49:10', '2025-12-06 01:49:10', NULL),
(2, '10 Tips for Better Code Organization', '10-tips-for-better-code-organization', 8, 'Learn how to organize your code effectively for better maintainability and collaboration with your team.', 'Good code organization is essential for any successful project. Here are 10 tips to help you write cleaner, more maintainable code.\n\n1. Follow naming conventions\n2. Use meaningful variable names\n3. Keep functions small and focused\n4. Write documentation\n5. Use version control effectively\n6. Implement proper error handling\n7. Follow the DRY principle\n8. Write tests\n9. Use consistent formatting\n10. Review and refactor regularly\n\nImplementing these practices will make your codebase easier to maintain and collaborate on.', 'blogs/rvxDEV3c4dlKaAz7TiUlzOGHyciTdFK1kAfH99qj.webp', 'published', '2025-11-12 01:49:10', '2025-12-06 01:49:10', NULL),
(3, 'Understanding RESTful APIs', 'understanding-restful-apis', 3, 'A deep dive into RESTful API design principles and best practices for building scalable web services.', 'REST (Representational State Transfer) is an architectural style for designing networked applications. Understanding REST principles is crucial for modern web development.\n\nIn this article, we\'ll explore:\n- What makes an API RESTful\n- HTTP methods and their purposes\n- Resource naming conventions\n- Status codes and their meanings\n- Authentication strategies\n- Versioning your API\n\nBy the end of this guide, you\'ll have a solid understanding of how to design and implement RESTful APIs.', 'blogs/rvxDEV3c4dlKaAz7TiUlzOGHyciTdFK1kAfH99qj.webp', 'published', '2025-11-22 01:49:10', '2025-12-06 01:49:10', NULL),
(4, 'Healthy Breakfast Ideas for Busy Mornings', 'healthy-breakfast-ideas-for-busy-mornings', 2, 'Quick and nutritious breakfast recipes that you can prepare in under 15 minutes.', 'Starting your day with a healthy breakfast doesn\'t have to be time-consuming. Here are some quick recipes for busy mornings.\n\n1. Overnight Oats - Prepare the night before\n2. Smoothie Bowls - Blend and enjoy\n3. Avocado Toast - Simple and nutritious\n4. Greek Yogurt Parfait - Layer and go\n5. Egg Muffins - Batch cook on weekends\n\nEach of these recipes takes minimal preparation time and provides the energy you need to start your day right.', 'blogs/rvxDEV3c4dlKaAz7TiUlzOGHyciTdFK1kAfH99qj.webp', 'published', '2025-12-05 01:49:10', '2025-12-06 01:49:10', NULL),
(5, 'Top Travel Destinations for 2024', 'top-travel-destinations-for-2024', 7, 'Explore the most exciting travel destinations to add to your bucket list this year.', '2024 is the perfect year to explore new destinations. From hidden gems to popular hotspots, here are our top picks.\n\n1. Japan - Experience the cherry blossom season\n2. Portugal - Beautiful beaches and historic cities\n3. New Zealand - Adventure sports paradise\n4. Morocco - Rich culture and stunning architecture\n5. Iceland - Northern lights and natural wonders\n\nEach destination offers unique experiences and unforgettable memories. Start planning your next adventure today!', 'blogs/rvxDEV3c4dlKaAz7TiUlzOGHyciTdFK1kAfH99qj.webp', 'published', '2025-11-19 01:49:10', '2025-12-06 01:49:10', NULL),
(6, 'Introduction to Machine Learning', 'introduction-to-machine-learning', 3, 'A beginner-friendly introduction to machine learning concepts and applications.', 'Machine learning is transforming industries across the globe. This introduction will help you understand the basics.\n\nWhat is Machine Learning?\nMachine learning is a subset of artificial intelligence that enables systems to learn and improve from experience without being explicitly programmed.\n\nTypes of Machine Learning:\n- Supervised Learning\n- Unsupervised Learning\n- Reinforcement Learning\n\nApplications include recommendation systems, image recognition, natural language processing, and more. The possibilities are endless!', 'blogs/rvxDEV3c4dlKaAz7TiUlzOGHyciTdFK1kAfH99qj.webp', 'published', '2025-11-08 01:49:10', '2025-12-06 01:49:10', NULL),
(7, 'Home Office Setup Guide', 'home-office-setup-guide', 2, 'Create the perfect home office setup for maximum productivity and comfort.', 'Working from home has become the new normal for many. Here\'s how to set up an efficient home office.\n\nEssential Elements:\n- Ergonomic desk and chair\n- Good lighting (natural and artificial)\n- Dual monitors for productivity\n- Noise-canceling headphones\n- Plants for a calming atmosphere\n\nOrganization Tips:\n- Keep your desk clutter-free\n- Use cable management solutions\n- Have dedicated storage for supplies\n\nA well-designed home office can significantly boost your productivity and well-being.', 'blogs/rvxDEV3c4dlKaAz7TiUlzOGHyciTdFK1kAfH99qj.webp', 'published', '2025-11-18 01:49:10', '2025-12-06 01:49:10', NULL),
(8, 'Building Responsive Websites with CSS Grid', 'building-responsive-websites-with-css-grid', 8, 'Master CSS Grid to create beautiful, responsive layouts without the complexity.', 'CSS Grid has revolutionized web layout design. Learn how to create responsive layouts with ease.\n\nBasic Concepts:\n- Grid container and grid items\n- Defining rows and columns\n- Grid gaps and alignment\n- Grid areas for complex layouts\n\nResponsive Techniques:\n- Using fr units\n- minmax() function\n- auto-fit and auto-fill\n- Media queries with grid\n\nWith CSS Grid, you can create complex layouts that adapt beautifully to any screen size.', 'blogs/rvxDEV3c4dlKaAz7TiUlzOGHyciTdFK1kAfH99qj.webp', 'published', '2025-11-12 01:49:10', '2025-12-06 01:49:10', NULL),
(9, 'The Art of Effective Communication', 'the-art-of-effective-communication', 5, 'Improve your communication skills for better personal and professional relationships.', 'Effective communication is a skill that can be learned and improved. Here\'s how to become a better communicator.\n\nKey Principles:\n- Active listening\n- Clear and concise messaging\n- Non-verbal communication awareness\n- Empathy and understanding\n- Asking the right questions\n\nWhether in meetings, presentations, or casual conversations, these skills will help you connect better with others.', 'blogs/rvxDEV3c4dlKaAz7TiUlzOGHyciTdFK1kAfH99qj.webp', 'published', '2025-11-11 01:49:10', '2025-12-06 02:07:16', NULL),
(10, 'Beginner\'s Guide to Meditation', 'beginners-guide-to-meditation', 8, 'Start your meditation journey with these simple techniques for stress relief and mental clarity.', 'Meditation offers numerous benefits for mental and physical health. Here\'s how to get started.\n\nGetting Started:\n1. Find a quiet space\n2. Set a timer (start with 5 minutes)\n3. Sit comfortably\n4. Focus on your breath\n5. Let thoughts pass without judgment\n\nTypes of Meditation:\n- Mindfulness meditation\n- Guided meditation\n- Body scan meditation\n- Loving-kindness meditation\n\nConsistency is key. Even a few minutes daily can make a significant difference.', 'blogs/rvxDEV3c4dlKaAz7TiUlzOGHyciTdFK1kAfH99qj.webp', 'published', '2025-11-25 01:49:10', '2025-12-06 01:49:10', NULL),
(11, 'Database Optimization Strategies', 'database-optimization-strategies', 4, 'Learn how to optimize your database for better performance and scalability.', 'Database optimization is crucial for application performance. Here are key strategies to implement.\n\nOptimization Techniques:\n- Proper indexing\n- Query optimization\n- Connection pooling\n- Caching strategies\n- Data normalization\n\nMonitoring and Analysis:\n- Slow query logs\n- Performance metrics\n- Regular maintenance\n\nImplementing these strategies will ensure your database handles growth efficiently.', 'blogs/rvxDEV3c4dlKaAz7TiUlzOGHyciTdFK1kAfH99qj.webp', 'draft', '2025-12-02 01:49:10', '2025-12-06 01:49:10', NULL),
(12, 'Financial Planning for Beginners', 'financial-planning-for-beginners', 6, 'Essential financial planning tips for building a secure financial future.', 'Taking control of your finances starts with a solid plan. Here are the basics to get you started.\n\nFoundational Steps:\n1. Create a budget\n2. Build an emergency fund\n3. Pay off high-interest debt\n4. Start investing early\n5. Plan for retirement\n\nRemember: Financial planning is a marathon, not a sprint. Start small and stay consistent.', 'blogs/rvxDEV3c4dlKaAz7TiUlzOGHyciTdFK1kAfH99qj.webp', 'draft', '2025-11-21 01:49:10', '2025-12-06 01:49:10', NULL),
(13, 'Introduction to Docker Containers', 'introduction-to-docker-containers', 7, 'Get started with Docker and learn how containerization can simplify your development workflow.', 'Docker has become essential for modern software development. Learn the basics here.\n\nWhat is Docker?\nDocker is a platform for developing, shipping, and running applications in containers.\n\nKey Concepts:\n- Images and containers\n- Dockerfile basics\n- Docker Compose\n- Volume management\n- Networking\n\nBenefits:\n- Consistent environments\n- Easy deployment\n- Resource efficiency\n- Scalability\n\nStart containerizing your applications today!', 'blogs/rvxDEV3c4dlKaAz7TiUlzOGHyciTdFK1kAfH99qj.webp', 'published', '2025-11-17 01:49:10', '2025-12-06 01:49:10', NULL),
(14, 'Sustainable Living Tips', 'sustainable-living-tips', 6, 'Simple ways to reduce your environmental footprint and live more sustainably.', 'Making sustainable choices doesn\'t have to be difficult. Here are practical tips for everyday life.\n\nEasy Changes:\n- Reduce single-use plastics\n- Choose reusable products\n- Conserve water and energy\n- Support local businesses\n- Compost food waste\n\nBigger Steps:\n- Switch to renewable energy\n- Choose sustainable transportation\n- Buy second-hand when possible\n\nEvery small action contributes to a healthier planet.', 'blogs/rvxDEV3c4dlKaAz7TiUlzOGHyciTdFK1kAfH99qj.webp', 'published', '2025-11-23 01:49:10', '2025-12-06 01:49:10', NULL),
(15, 'The Future of Remote Work', 'the-future-of-remote-work', 2, 'Exploring trends and predictions for the future of remote and hybrid work environments.', 'Remote work is here to stay. Let\'s explore what the future holds.\n\nEmerging Trends:\n- Hybrid work models\n- Virtual reality meetings\n- Asynchronous communication\n- Digital nomad culture\n- Focus on work-life balance\n\nChallenges and Solutions:\n- Maintaining company culture\n- Collaboration tools\n- Mental health support\n- Cybersecurity considerations\n\nOrganizations that adapt to these changes will thrive in the new work landscape.', 'blogs/rvxDEV3c4dlKaAz7TiUlzOGHyciTdFK1kAfH99qj.webp', 'draft', '2025-11-12 01:49:10', '2025-12-06 01:49:10', NULL),
(16, 'Photography Tips for Beginners', 'photography-tips-for-beginners', 1, 'Essential photography techniques to take your photos from amateur to amazing.', 'Great photography is about more than expensive equipment. Here are tips for beginners.\n\nFundamentals:\n- Understanding exposure (aperture, shutter speed, ISO)\n- Composition rules (rule of thirds, leading lines)\n- Using natural light\n- Post-processing basics\n\nPractice Ideas:\n- Daily photo challenges\n- Explore different genres\n- Study the work of professionals\n- Join photography communities\n\nThe best camera is the one you have with you. Start shooting!', 'blogs/rvxDEV3c4dlKaAz7TiUlzOGHyciTdFK1kAfH99qj.webp', 'published', '2025-11-16 01:49:10', '2025-12-06 01:49:10', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `blog_tag`
--

CREATE TABLE `blog_tag` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `blog_id` bigint(20) UNSIGNED NOT NULL,
  `tag_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blog_tag`
--

INSERT INTO `blog_tag` (`id`, `blog_id`, `tag_id`, `created_at`, `updated_at`) VALUES
(1, 1, 7, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(2, 1, 10, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(3, 2, 7, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(4, 2, 14, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(5, 2, 15, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(6, 3, 2, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(7, 3, 3, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(8, 3, 15, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(9, 4, 7, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(10, 4, 9, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(11, 4, 11, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(12, 4, 15, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(13, 5, 4, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(14, 5, 5, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(15, 5, 6, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(16, 5, 12, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(17, 6, 3, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(18, 6, 5, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(19, 6, 6, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(20, 7, 6, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(21, 7, 8, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(22, 7, 12, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(23, 8, 8, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(24, 8, 10, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(25, 9, 1, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(26, 9, 2, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(27, 9, 9, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(28, 9, 13, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(29, 10, 6, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(30, 10, 7, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(31, 10, 9, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(32, 10, 14, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(33, 11, 12, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(34, 11, 13, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(35, 12, 3, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(36, 12, 7, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(37, 13, 6, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(38, 13, 10, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(39, 13, 11, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(40, 13, 14, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(41, 14, 3, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(42, 14, 9, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(43, 14, 10, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(44, 15, 1, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(45, 15, 2, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(46, 15, 6, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(47, 15, 7, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(48, 16, 6, '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(49, 16, 13, '2025-12-06 01:49:10', '2025-12-06 01:49:10');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab', 'i:1;', 1765006694),
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1765006694;', 1765006694);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Technology', 'technology', 'Latest tech news, gadgets, and software updates', '2025-12-06 01:49:10', '2025-12-06 01:49:10', NULL),
(2, 'Lifestyle', 'lifestyle', 'Tips and ideas for a better lifestyle', '2025-12-06 01:49:10', '2025-12-06 01:49:10', NULL),
(3, 'Travel', 'travel', 'Travel guides, tips, and destination reviews', '2025-12-06 01:49:10', '2025-12-06 01:49:10', NULL),
(4, 'Food & Recipes', 'food-recipes', 'Delicious recipes and food-related content', '2025-12-06 01:49:10', '2025-12-06 01:49:10', NULL),
(5, 'Health & Fitness', 'health-fitness', 'Health tips, workout routines, and wellness advice', '2025-12-06 01:49:10', '2025-12-06 01:49:10', NULL),
(6, 'Business', 'business', 'Business news, entrepreneurship, and career advice', '2025-12-06 01:49:10', '2025-12-06 01:49:10', NULL),
(7, 'Education', 'education', 'Learning resources and educational content', '2025-12-06 01:49:10', '2025-12-06 01:49:10', NULL),
(8, 'Entertainment', 'entertainment', 'Movies, music, games, and pop culture', '2025-12-06 01:49:10', '2025-12-06 01:49:10', NULL),
(9, 'Weather', 'weather', 'Weather Forecast', '2025-12-06 02:22:06', '2025-12-06 02:22:06', NULL),
(10, 'Sports', 'sports', 'Motor Sports', '2025-12-06 02:22:25', '2025-12-06 02:22:54', '2025-12-06 02:22:54'),
(11, 'Mobile Game', 'mobile-game', 'Mobile Gaming Industry', '2025-12-06 02:22:38', '2025-12-06 02:22:38', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_12_06_070126_create_categories_table', 1),
(5, '2025_12_06_070127_create_blogs_table', 1),
(6, '2025_12_06_070127_create_tags_table', 1),
(7, '2025_12_06_070128_create_blog_tag_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('LLv8m0ZxXqUrHgnqSEeVVfrP0lc7oOqB37Cf0ULJ', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiREVhWE5WUHY1RDV6eTM3ZThLWHJaNHNCbHNldkdVYkdXQjBuWHp4SiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czoxMDoiYmxvZy5pbmRleCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1765008422),
('vpojtwzbxQH2XJNinaLTs6BlK8PfKrUxGjxl8KJq', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidVpBcDljbFk3YVA2ZU5NZE42aFZoMWNuQVBES1hZcnZXMUdVekhFZSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly9sb2NhbGhvc3QvbWluaS1ibG9nL3B1YmxpYy9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1765005896),
('XjvQASVKw0Wg4mHVLqkWLmyZWjFMiri0KXVE2fHO', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMGNLNHJERU5VMkhaRXdSODh4ekFDR1AycjhmQjdMMnZSaUVaZW5sMSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1765008808);

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Laravel', 'laravel', '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(2, 'PHP', 'php', '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(3, 'JavaScript', 'javascript', '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(4, 'Tutorial', 'tutorial', '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(5, 'News', 'news', '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(6, 'Tips', 'tips', '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(7, 'Review', 'review', '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(8, 'Guide', 'guide', '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(9, 'How-To', 'how-to', '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(10, 'Beginner', 'beginner', '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(11, 'Advanced', 'advanced', '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(12, 'Web Development', 'web-development', '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(13, 'Mobile', 'mobile', '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(14, 'Design', 'design', '2025-12-06 01:49:10', '2025-12-06 01:49:10'),
(15, 'SEO', 'seo', '2025-12-06 01:49:10', '2025-12-06 01:49:10');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@example.com', '2025-12-06 01:49:10', '$2y$12$x2qRaalBCHgt2vsISQQVj.KSxksf/.NFlRtxuekc3ioOSdqIRG1DG', NULL, '2025-12-06 01:49:10', '2025-12-06 01:49:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blogs_slug_unique` (`slug`),
  ADD KEY `blogs_category_id_foreign` (`category_id`);

--
-- Indexes for table `blog_tag`
--
ALTER TABLE `blog_tag`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blog_tag_blog_id_tag_id_unique` (`blog_id`,`tag_id`),
  ADD KEY `blog_tag_tag_id_foreign` (`tag_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tags_slug_unique` (`slug`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `blog_tag`
--
ALTER TABLE `blog_tag`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blogs`
--
ALTER TABLE `blogs`
  ADD CONSTRAINT `blogs_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blog_tag`
--
ALTER TABLE `blog_tag`
  ADD CONSTRAINT `blog_tag_blog_id_foreign` FOREIGN KEY (`blog_id`) REFERENCES `blogs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `blog_tag_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
