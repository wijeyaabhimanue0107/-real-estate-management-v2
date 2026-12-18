-- Database: `ee13347_mp_real_estate`

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- INSERT query for table `migrations`

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_06_103624_create_properties_table', 1);

-- Table structure for table `properties`

CREATE TABLE `properties` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `property_image` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `location` varchar(255) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `contact_number` varchar(30) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- INSERT query for table `properties`

INSERT INTO `properties` (`id`, `user_id`, `title`, `property_image`, `description`, `location`, `price`, `contact_number`, `created_at`, `updated_at`) VALUES
(1, 1, '3BHK House', 'properties/DKh5BguxNR3lvkHXs9HsXYr5wUS0JfIrJ92Tlte5.png', 'Semi Luxuary', 'Kandy', 340000000.00, '0771234567', '2026-12-06 05:14:47', '2026-12-06 05:14:47');

-- Table structure for table `sessions`

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- INSERT query for table `sessions`

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('MFN9rsR5gl0MfHShtCi77B5sAReX3WUSlg7SQx6M', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJiMmlCM21tYks3R3JuMnYwa2NYa3JabDRlc3ZBeGxBdTJsS0pGWjFFIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL215LWxpc3RpbmdzIiwicm91dGUiOiJwcm9wZXJ0aWVzLm1pbmUifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiOTkzYmJiODUzOGRjZmE1YTkyZjllMGNlZGRjN2Y1MmQ3MzhjZDEzMmUxNmJiYTliY2MwYjJkM2I3YTkyMTk5ZiJ9', 1796557461);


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

-- INSERT query for table `users`

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Wijeyamohan Wijeyaabhimanue', 'Wijeyaabhimanue@gmail.com', NULL, '$2y$12$JJqhfWPjW/EQ9tg1.YDKcuu5Ak2cdPfGQwtHf7l5TT/YKIqTJ2oE2', NULL, '2026-12-06 05:10:11', '2026-12-06 05:10:11');


