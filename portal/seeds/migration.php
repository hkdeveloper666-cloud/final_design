<?php
$conn = mysqli_connect("localhost", "root", "");

$check_dbs = mysqli_query($conn, "SHOW DATABASES LIKE 'vaxora_db'");
$count_dbs = mysqli_num_rows($check_dbs);

if ($count_dbs > 0) {
    echo "Database Already Exist";
} else {
    $sql = <<<SQL
CREATE DATABASE IF NOT EXISTS `vaxora_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `vaxora_db`;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(150) NOT NULL,
  `role` enum('parent','hospital','admin') NOT NULL DEFAULT 'parent',
  `status` varchar(50) NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `vaccines` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vaccine_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `recommended_age` varchar(50) DEFAULT NULL,
  `doses_required` int(10) UNSIGNED NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `hospitals` (
  `hospital_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `contact_name` varchar(100) NOT NULL,
  `contact_person_phone` varchar(20) NOT NULL,
  `city` varchar(100) NOT NULL,
  `adress` varchar(255) NOT NULL,
  `hospital_type` varchar(100) NOT NULL,
  `registration_number` varchar(100) NOT NULL,
  `approval_status` enum('approved','pending','reject') NOT NULL DEFAULT 'pending',
  PRIMARY KEY (`hospital_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `hospitals_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `parents` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `relationship` varchar(50) NOT NULL,
  `city` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `adress` varchar(255) NOT NULL,
  `cnic` varchar(15) NOT NULL,
  `e_contact` varchar(20) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `phone` (`phone`),
  UNIQUE KEY `adress` (`adress`),
  UNIQUE KEY `cnic` (`cnic`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `parents_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `children` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `parent_id` int(11) NOT NULL,
  `child_name` varchar(100) NOT NULL,
  `date_of_birth` date NOT NULL,
  `gender` enum('male','female','other') NOT NULL,
  `blood_group` varchar(5) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `parent_id` (`parent_id`),
  CONSTRAINT `children_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `hospital_vaccines` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `hospital_id` int(11) NOT NULL,
  `vaccine_id` int(11) NOT NULL,
  `available_quantity` int(11) NOT NULL DEFAULT 0,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `hospital_id` (`hospital_id`,`vaccine_id`),
  KEY `vaccine_id` (`vaccine_id`),
  CONSTRAINT `hospital_vaccines_ibfk_1` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`hospital_id`),
  CONSTRAINT `hospital_vaccines_ibfk_2` FOREIGN KEY (`vaccine_id`) REFERENCES `vaccines` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `child_id` int(11) NOT NULL,
  `hospital_id` int(11) NOT NULL,
  `vaccine_id` int(11) NOT NULL,
  `appointment_date` datetime NOT NULL,
  `dose_number` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `status` enum('pending','approved','rejected','completed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `child_id` (`child_id`),
  KEY `hospital_id` (`hospital_id`),
  KEY `vaccine_id` (`vaccine_id`),
  CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`child_id`) REFERENCES `children` (`id`),
  CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`hospital_id`) REFERENCES `hospitals` (`hospital_id`),
  CONSTRAINT `bookings_ibfk_3` FOREIGN KEY (`vaccine_id`) REFERENCES `vaccines` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `vaccination_records` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `administered_date` datetime NOT NULL,
  `batch_number` varchar(50) DEFAULT NULL,
  `next_due_date` date DEFAULT NULL,
  `administered_by` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `booking_id` (`booking_id`),
  KEY `administered_by` (`administered_by`),
  CONSTRAINT `vaccination_records_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`),
  CONSTRAINT `vaccination_records_ibfk_2` FOREIGN KEY (`administered_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Seed Data (Ordered to satisfy Foreign Key constraints)

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `role`, `status`, `created_at`) VALUES
(1, 'city hospital', 'hkk51305@gmail.com', '736513d20f212c7d654d7bbf21adeff77aefbece', 'admin', 'inactive', '2026-12-02 18:25:04'),
(2, 'h.k khan', 'hkk2251305@gmail.com', '65c130624e8c64161674a339787b189e5051c243', 'parent', 'active', '2026-12-05 18:07:49'),
(3, 'hassan khan ', 'hkk51444305@gmail.com', '7c222fb2927d828af22f592134e8932480637c0d', 'parent', 'active', '2026-12-08 03:06:28'),
(4, 'hassan khan ', 'hkk51444356705@gmail.com', '0241231c41aeb62be854102d4c93472976fdfc4d', 'parent', 'active', '2026-12-08 03:08:30'),
(5, 'hassan khan ', 'hkk5661444356705@gmail.com', '0241231c41aeb62be854102d4c93472976fdfc4d', 'parent', 'active', '2026-12-08 03:10:28'),
(6, 'shakeel', 'hkdev000@gmail.com', '1bc382b58fb3c5a52336d79c66e5e9159cc5653b', 'parent', 'active', '2026-12-08 03:12:43'),
(7, 'Hassan Khan', 'admin@gmail.com', '7c4a8d09ca3762af61e59520943dc26494f8941b', 'admin', 'active', '2026-12-08 03:22:49'),
(8, 'khalid', 'khalid55@gmail.com', '736513d20f212c7d654d7bbf21adeff77aefbece', 'parent', 'active', '2026-12-09 09:24:13'),
(9, 'khalid', 'khalid5577@gmail.com', '736513d20f212c7d654d7bbf21adeff77aefbece', 'parent', 'active', '2026-12-09 09:25:54'),
(10, 'hashim khan', 'hashimkhan45@gmail.com', '736513d20f212c7d654d7bbf21adeff77aefbece', 'parent', 'active', '2026-12-09 09:28:55'),
(11, 'humaid khan', 'humaid55@gmail.com', '736513d20f212c7d654d7bbf21adeff77aefbece', 'admin', 'active', '2026-12-09 10:00:26'),
(12, 'shifa', 'hkk513405@gmail.com', '65c130624e8c64161674a339787b189e5051c243', 'hospital', 'active', '2026-12-11 01:54:42');

INSERT INTO `vaccines` (`id`, `vaccine_name`, `description`, `recommended_age`, `doses_required`, `created_at`, `status`) VALUES
(1, 'Polio Vaccine', 'for child in english', 'Birth to 14 Weeks', 7, '2026-12-09 01:10:21', 'active'),
(2, 'Polio Vaccinet', 'for child in english hjhj ', 'Birth to 14 Weeks', 5, '2026-12-09 01:11:17', 'inactive'),
(3, 'Polio Vaccine', 'for child in english', 'Birth to 14 Weeks', 2, '2026-12-09 01:14:02', 'active'),
(4, 'Polio Vaccine', 'for child in english', 'Birth to 14 Weeks', 6, '2026-12-09 01:14:51', 'active'),
(5, 'Polio Vaccinet', 'xdffvvfv bff bffx', 'Birth to 14 Weeks', 34, '2026-12-09 01:45:18', 'inactive');

INSERT INTO `hospitals` (`hospital_id`, `user_id`, `contact_name`, `contact_person_phone`, `city`, `adress`, `hospital_type`, `registration_number`, `approval_status`) VALUES
(1, 1, 'h.k khan', '03032019298', 'Karachi', 'ghdu ushu us du ahd uyhui dbnh', 'Private', 'hsc123', 'approved'),
(2, 12, 'h.k khan', '03032019298', 'Karachi', 'jhhu ushfs hifvfd viofuv g i;df vdfuiovafv f8b 8 ', 'Private', '0009', 'approved');

INSERT INTO `parents` (`id`, `user_id`, `relationship`, `city`, `phone`, `adress`, `cnic`, `e_contact`) VALUES
(1, 2, 'Father', 'Karachi', '03032019298', 'ghdu ushu us du ahd uyhui dbnh', '4220107068609', '03032019298'),
(5, 6, 'Father', 'Karachi', '03213083136', 'ha sas dsdhish si n io svijhis ujhid sdjjhijkhfjks uio sdjiuj  ', '4220117068609', '03451223456'),
(8, 10, 'Father', 'karachi', '0303456789', 'jkeye aduifuk io edu uieuidyhqwkb uieyhd qwgqweud ', '4220167888867', '0303678934'),
(9, 11, 'Father', 'Karachi', '0333310204', 'cgh uis duicwvbncv hcuio cjkdhc jk', '422547675444444', '0233536456');

INSERT INTO `children` (`id`, `parent_id`, `child_name`, `date_of_birth`, `gender`, `blood_group`, `created_at`) VALUES
(1, 1, 'liyaqat', '2020-12-11', 'male', 'B-', '2026-12-08 02:57:03'),
(2, 1, 'liyaqat', '2020-12-11', 'male', 'B-', '2026-12-08 02:57:53'),
(3, 1, 'liyaqat', '2020-12-11', 'male', 'B-', '2026-12-08 03:02:09'),
(4, 1, 'liyaqat', '2020-12-11', 'male', 'B-', '2026-12-08 03:03:01'),
(5, 1, 'liyaqat', '2020-12-11', 'male', 'B-', '2026-12-08 03:03:36'),
(7, 5, 'minhas', '2027-01-01', 'female', 'B+', '2026-12-08 14:21:59'),
(9, 9, 'liyaqat', '2026-12-25', 'female', 'A+', '2026-12-09 10:01:00'),
(10, 8, 'hassan khan', '2026-12-14', 'male', 'A+', '2026-12-11 10:26:02');

INSERT INTO `hospital_vaccines` (`id`, `hospital_id`, `vaccine_id`, `available_quantity`, `updated_at`) VALUES
(4, 2, 1, 17, '2026-12-11 02:10:38'),
(5, 2, 4, 8, '2026-12-11 02:11:21');

INSERT INTO `bookings` (`id`, `child_id`, `hospital_id`, `vaccine_id`, `appointment_date`, `dose_number`, `status`, `created_at`) VALUES
(1, 7, 2, 1, '2026-12-24 03:30:00', 1, 'completed', '2026-12-11 02:30:37');

INSERT INTO `vaccination_records` (`id`, `booking_id`, `administered_date`, `batch_number`, `next_due_date`, `administered_by`, `notes`) VALUES
(1, 1, '2026-12-07 00:00:00', '2', '2026-12-15', 12, 'hello ');
SQL;

    if (mysqli_multi_query($conn, $sql)) {
        do {
            if ($result = mysqli_store_result($conn)) {
                mysqli_free_result($result);
            }
        } while (mysqli_more_results($conn) && mysqli_next_result($conn));

        if (mysqli_errno($conn)) {
            echo "Error seeding database: " . mysqli_error($conn);
        } else {
            echo "Database and tables created and seeded successfully.";
        }
    } else {
        echo "Error creating database: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>