-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sty 11, 2026 at 02:55 PM
-- Wersja serwera: 10.4.32-MariaDB
-- Wersja PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `warhammer_game_project`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `arena_queue`
--

CREATE TABLE `arena_queue` (
  `ID_Character` int(11) NOT NULL,
  `Time` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `careers`
--

CREATE TABLE `careers` (
  `ID_Profession_Entry` int(11) NOT NULL,
  `ID_Profession_Avans` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `characters`
--

CREATE TABLE `characters` (
  `ID_Character` int(11) NOT NULL,
  `Name` text NOT NULL,
  `ID_User` int(11) NOT NULL,
  `ID_Profession` int(11) NOT NULL,
  `ID_Race` int(11) NOT NULL,
  `Exp` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

--
-- Dumping data for table `characters`
--

INSERT INTO `characters` (`ID_Character`, `Name`, `ID_User`, `ID_Profession`, `ID_Race`, `Exp`) VALUES
(4, 'Maciek', 2, 3, 3, 0),
(5, 'Tester', 2, 2, 1, 0),
(6, 'Obłęd', 2, 1, 2, 0),
(7, 'Mariusz', 2, 2, 1, 0),
(8, 'Jaś', 2, 1, 1, 0),
(9, 'Jaś', 3, 1, 1, 0),
(10, 'Krzyś', 3, 4, 4, 0),
(11, 'Maciek', 5, 1, 1, 0),
(12, 'Chłop', 5, 3, 2, 0),
(13, 'Maciek', 9, 1, 1, 0),
(14, 'Maciej', 3, 1, 1, 0);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `character_statuses`
--

CREATE TABLE `character_statuses` (
  `ID_Character` int(11) NOT NULL,
  `ID_Status` int(11) NOT NULL,
  `Date_Set` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

--
-- Dumping data for table `character_statuses`
--

INSERT INTO `character_statuses` (`ID_Character`, `ID_Status`, `Date_Set`) VALUES
(4, 1, '2025-12-06'),
(5, 1, '2025-12-06'),
(6, 1, '2026-01-10'),
(8, 1, '2026-01-06'),
(13, 1, '2025-12-07');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `character_stat_sets`
--

CREATE TABLE `character_stat_sets` (
  `ID_Character` int(11) NOT NULL,
  `ID_Stat` int(11) NOT NULL,
  `Current_Value` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `duelists`
--

CREATE TABLE `duelists` (
  `ID_Character` int(11) NOT NULL,
  `ID_Duel` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

--
-- Dumping data for table `duelists`
--

INSERT INTO `duelists` (`ID_Character`, `ID_Duel`) VALUES
(7, 10),
(10, 10);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `duels`
--

CREATE TABLE `duels` (
  `ID_Duel` int(11) NOT NULL,
  `Status` enum('in progress','end') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

--
-- Dumping data for table `duels`
--

INSERT INTO `duels` (`ID_Duel`, `Status`) VALUES
(10, 'in progress');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `duel_logs`
--

CREATE TABLE `duel_logs` (
  `ID_Duel_Log` int(11) NOT NULL,
  `ID_Duel` int(11) NOT NULL,
  `ID_Character` int(11) NOT NULL,
  `Action_Type` enum('Atack','Use_Item') NOT NULL,
  `Round_Number` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `items`
--

CREATE TABLE `items` (
  `ID_Item` int(11) NOT NULL,
  `Name` text NOT NULL,
  `ID_Item_Type` int(11) NOT NULL,
  `Description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `items_in_eq`
--

CREATE TABLE `items_in_eq` (
  `ID_Item_in_EQ` int(11) NOT NULL,
  `ID_Character` int(11) NOT NULL,
  `ID_Item` int(11) NOT NULL,
  `Amount` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `item_atributes`
--

CREATE TABLE `item_atributes` (
  `ID_Atribute` int(11) NOT NULL,
  `Name` text NOT NULL,
  `ID_Item_Type` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `item_atribute_values`
--

CREATE TABLE `item_atribute_values` (
  `ID_Item_Atribute` int(11) NOT NULL,
  `ID_Item` int(11) NOT NULL,
  `Value` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `item_types`
--

CREATE TABLE `item_types` (
  `ID_Itemp_Type` int(11) NOT NULL,
  `Name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `profesion_stat_sets`
--

CREATE TABLE `profesion_stat_sets` (
  `ID_Profession` int(11) NOT NULL,
  `ID_Stat` int(11) NOT NULL,
  `Progress_Value` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `professions`
--

CREATE TABLE `professions` (
  `ID_Profession` int(11) NOT NULL,
  `Name` text NOT NULL,
  `Description` text NOT NULL,
  `Type` enum('Base','Advanced') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

--
-- Dumping data for table `professions`
--

INSERT INTO `professions` (`ID_Profession`, `Name`, `Description`, `Type`) VALUES
(1, 'Akolita', '', 'Base'),
(2, 'Banita', '', 'Base'),
(3, 'Goniec', '', 'Base'),
(4, 'Strażnik Pól', '', 'Base');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `races`
--

CREATE TABLE `races` (
  `ID_Race` int(11) NOT NULL,
  `Name` text NOT NULL,
  `Description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

--
-- Dumping data for table `races`
--

INSERT INTO `races` (`ID_Race`, `Name`, `Description`) VALUES
(1, 'Człowiek', ''),
(2, 'Elf', ''),
(3, 'Krsanolud', ''),
(4, 'Niziołek', '');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `race_profession_sets`
--

CREATE TABLE `race_profession_sets` (
  `ID_Race` int(11) NOT NULL,
  `ID_Profession` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `race_stat_sets`
--

CREATE TABLE `race_stat_sets` (
  `ID_Race` int(11) NOT NULL,
  `ID_Stat` int(11) NOT NULL,
  `Start_Value` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `rights`
--

CREATE TABLE `rights` (
  `ID_Right` int(11) NOT NULL,
  `Name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

--
-- Dumping data for table `rights`
--

INSERT INTO `rights` (`ID_Right`, `Name`) VALUES
(1, 'Test Right');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `right_groups`
--

CREATE TABLE `right_groups` (
  `ID_Right_Group` int(11) NOT NULL,
  `Name` text NOT NULL,
  `Is_Default` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

--
-- Dumping data for table `right_groups`
--

INSERT INTO `right_groups` (`ID_Right_Group`, `Name`, `Is_Default`) VALUES
(1, 'Administrator', 0),
(2, 'Moderator', 0),
(3, 'Player', 1);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `right_group_rights`
--

CREATE TABLE `right_group_rights` (
  `ID_Right_Group` int(11) NOT NULL,
  `ID_Right` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `stats`
--

CREATE TABLE `stats` (
  `ID_Stat` int(11) NOT NULL,
  `Name` text NOT NULL,
  `Short_Name` varchar(10) NOT NULL,
  `Type` enum('Main','Secondary') NOT NULL,
  `Description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

--
-- Dumping data for table `stats`
--

INSERT INTO `stats` (`ID_Stat`, `Name`, `Short_Name`, `Type`, `Description`) VALUES
(1, 'Walka Wręcz', 'WW', 'Main', ''),
(2, 'Umiejętności Strzeleckie', 'US', 'Main', ''),
(3, 'Krzepa', 'K', 'Main', ''),
(4, 'Odporność', 'Odp', 'Main', ''),
(5, 'Zręczność', 'Zr', 'Main', ''),
(6, 'Inteligencja', 'Int', 'Main', '');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `statuses`
--

CREATE TABLE `statuses` (
  `ID_Status` int(11) NOT NULL,
  `Name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

--
-- Dumping data for table `statuses`
--

INSERT INTO `statuses` (`ID_Status`, `Name`) VALUES
(1, 'pending_delete');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `users`
--

CREATE TABLE `users` (
  `ID_User` int(11) NOT NULL,
  `Name` text NOT NULL,
  `Email` text NOT NULL,
  `Hashed_password` text NOT NULL,
  `Register_date` date NOT NULL,
  `Last_login` date NOT NULL,
  `ID_Rights_Group` int(11) NOT NULL DEFAULT 3
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`ID_User`, `Name`, `Email`, `Hashed_password`, `Register_date`, `Last_login`, `ID_Rights_Group`) VALUES
(2, 'Maciek', 'maciek@wp.pl', '$2y$10$FquVLnAuM0j/B1XgH9YvgO8j44Vf5vWCru/DpLXh5kcynTvcXAPiK', '2025-12-03', '2025-12-03', 3),
(3, 'Admin', 'admin@gamil.com', '$2y$10$FquVLnAuM0j/B1XgH9YvgO8j44Vf5vWCru/DpLXh5kcynTvcXAPiK', '2025-12-03', '2025-12-03', 1),
(4, 'Moderator', 'mod@wp.pl', '$2y$10$FquVLnAuM0j/B1XgH9YvgO8j44Vf5vWCru/DpLXh5kcynTvcXAPiK', '2025-12-03', '2025-12-03', 2),
(5, 'Robert', 'robert@wp.pl', '$2y$10$hIZi7jQQnsI9ufnMLxnCe.EHQt8PT0KDnZ0heCtN3n7m/8D1kooF2', '2025-12-06', '2025-12-06', 3),
(6, 'Lucyfer', 'lucyfer@gmail.com', '$2y$10$Y6Qf..o8tWOGq5IsJDCQcuItA93zQqLkDs7QM3DYdtm0GMKIeMG9S', '2025-12-06', '2025-12-06', 3),
(7, 'luluś', 'Lucyfer@kot.com', '$2y$10$LG21v/JUJLiHAPMyrgQS/eKydgelxxNkzWkFhIW1qzWvQDoXb.vcG', '2025-12-06', '2025-12-06', 3),
(8, 'Wiesiek', 'wieslaw@gmail.com', '$2y$10$gtGaDzd9EMzmVWVC6rki..jwPOaCHcNZnji6LeP9pvJ1k/9/qAW3i', '2025-12-07', '2025-12-07', 3),
(9, 'test', 'test@gmail.com', '$2y$10$Vp8BbqyccKhNcT5XOR6M5OejMAQUy.EaCcamYaiM1uqWkSUQHlnWC', '2025-12-07', '2025-12-07', 3),
(10, 'test1', 'test1@gmail.com', '$2y$10$CmnUxvuoU7Oj0Z5.KlH7E.T6JXg/6TpZ7Es5npdUMP1tgPLAxFdHm', '2025-12-07', '2025-12-07', 3),
(11, 'test2', 'test2@gmail.com', '$2y$10$PMQRfZY0ce69WYtbkzbaVOjEpL.4qIg05weuk3/x.UAI.GNVtDkJO', '2025-12-07', '2025-12-07', 3),
(13, 'test1', 'test3@gmai.com', '$2y$10$/q4iJF/3YjKKhVP40Drr..6mk1Dr1qSdRVduveGo2yKewZIyhtYD6', '2025-12-07', '2025-12-07', 3);

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `arena_queue`
--
ALTER TABLE `arena_queue`
  ADD PRIMARY KEY (`ID_Character`);

--
-- Indeksy dla tabeli `careers`
--
ALTER TABLE `careers`
  ADD PRIMARY KEY (`ID_Profession_Entry`,`ID_Profession_Avans`),
  ADD KEY `careers_ibfk_Avans` (`ID_Profession_Avans`);

--
-- Indeksy dla tabeli `characters`
--
ALTER TABLE `characters`
  ADD PRIMARY KEY (`ID_Character`),
  ADD KEY `ID_Profession` (`ID_Profession`),
  ADD KEY `ID_Race` (`ID_Race`),
  ADD KEY `ID_User` (`ID_User`);

--
-- Indeksy dla tabeli `character_statuses`
--
ALTER TABLE `character_statuses`
  ADD PRIMARY KEY (`ID_Character`,`ID_Status`),
  ADD KEY `ID_Status` (`ID_Status`);

--
-- Indeksy dla tabeli `character_stat_sets`
--
ALTER TABLE `character_stat_sets`
  ADD PRIMARY KEY (`ID_Character`,`ID_Stat`),
  ADD KEY `ID_Stat` (`ID_Stat`);

--
-- Indeksy dla tabeli `duelists`
--
ALTER TABLE `duelists`
  ADD PRIMARY KEY (`ID_Character`,`ID_Duel`),
  ADD KEY `ID_Duel` (`ID_Duel`);

--
-- Indeksy dla tabeli `duels`
--
ALTER TABLE `duels`
  ADD PRIMARY KEY (`ID_Duel`);

--
-- Indeksy dla tabeli `duel_logs`
--
ALTER TABLE `duel_logs`
  ADD PRIMARY KEY (`ID_Duel_Log`),
  ADD KEY `ID_Duel` (`ID_Duel`),
  ADD KEY `idx_character_duel` (`ID_Character`,`ID_Duel`);

--
-- Indeksy dla tabeli `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`ID_Item`),
  ADD KEY `ID_Item_Type` (`ID_Item_Type`);

--
-- Indeksy dla tabeli `items_in_eq`
--
ALTER TABLE `items_in_eq`
  ADD PRIMARY KEY (`ID_Item_in_EQ`),
  ADD KEY `ID_Character` (`ID_Character`),
  ADD KEY `ID_Item` (`ID_Item`);

--
-- Indeksy dla tabeli `item_atributes`
--
ALTER TABLE `item_atributes`
  ADD PRIMARY KEY (`ID_Atribute`),
  ADD KEY `ID_Item_Type` (`ID_Item_Type`);

--
-- Indeksy dla tabeli `item_atribute_values`
--
ALTER TABLE `item_atribute_values`
  ADD PRIMARY KEY (`ID_Item_Atribute`,`ID_Item`),
  ADD KEY `ID_Item` (`ID_Item`);

--
-- Indeksy dla tabeli `item_types`
--
ALTER TABLE `item_types`
  ADD PRIMARY KEY (`ID_Itemp_Type`);

--
-- Indeksy dla tabeli `profesion_stat_sets`
--
ALTER TABLE `profesion_stat_sets`
  ADD PRIMARY KEY (`ID_Profession`,`ID_Stat`),
  ADD KEY `ID_Stat` (`ID_Stat`);

--
-- Indeksy dla tabeli `professions`
--
ALTER TABLE `professions`
  ADD PRIMARY KEY (`ID_Profession`);

--
-- Indeksy dla tabeli `races`
--
ALTER TABLE `races`
  ADD PRIMARY KEY (`ID_Race`);

--
-- Indeksy dla tabeli `race_profession_sets`
--
ALTER TABLE `race_profession_sets`
  ADD PRIMARY KEY (`ID_Race`,`ID_Profession`),
  ADD KEY `ID_Profession` (`ID_Profession`);

--
-- Indeksy dla tabeli `race_stat_sets`
--
ALTER TABLE `race_stat_sets`
  ADD PRIMARY KEY (`ID_Race`,`ID_Stat`),
  ADD KEY `ID_Stat` (`ID_Stat`);

--
-- Indeksy dla tabeli `rights`
--
ALTER TABLE `rights`
  ADD PRIMARY KEY (`ID_Right`);

--
-- Indeksy dla tabeli `right_groups`
--
ALTER TABLE `right_groups`
  ADD PRIMARY KEY (`ID_Right_Group`);

--
-- Indeksy dla tabeli `right_group_rights`
--
ALTER TABLE `right_group_rights`
  ADD PRIMARY KEY (`ID_Right_Group`,`ID_Right`),
  ADD KEY `ID_Right` (`ID_Right`);

--
-- Indeksy dla tabeli `stats`
--
ALTER TABLE `stats`
  ADD PRIMARY KEY (`ID_Stat`);

--
-- Indeksy dla tabeli `statuses`
--
ALTER TABLE `statuses`
  ADD PRIMARY KEY (`ID_Status`);

--
-- Indeksy dla tabeli `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`ID_User`),
  ADD KEY `ID_Rights_Group` (`ID_Rights_Group`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `characters`
--
ALTER TABLE `characters`
  MODIFY `ID_Character` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `duels`
--
ALTER TABLE `duels`
  MODIFY `ID_Duel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `duel_logs`
--
ALTER TABLE `duel_logs`
  MODIFY `ID_Duel_Log` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `ID_Item` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `items_in_eq`
--
ALTER TABLE `items_in_eq`
  MODIFY `ID_Item_in_EQ` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `item_atributes`
--
ALTER TABLE `item_atributes`
  MODIFY `ID_Atribute` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `item_types`
--
ALTER TABLE `item_types`
  MODIFY `ID_Itemp_Type` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `professions`
--
ALTER TABLE `professions`
  MODIFY `ID_Profession` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `races`
--
ALTER TABLE `races`
  MODIFY `ID_Race` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `rights`
--
ALTER TABLE `rights`
  MODIFY `ID_Right` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `right_groups`
--
ALTER TABLE `right_groups`
  MODIFY `ID_Right_Group` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `stats`
--
ALTER TABLE `stats`
  MODIFY `ID_Stat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `statuses`
--
ALTER TABLE `statuses`
  MODIFY `ID_Status` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `ID_User` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `arena_queue`
--
ALTER TABLE `arena_queue`
  ADD CONSTRAINT `arena_queue_ibfk_1` FOREIGN KEY (`ID_Character`) REFERENCES `characters` (`ID_Character`);

--
-- Constraints for table `careers`
--
ALTER TABLE `careers`
  ADD CONSTRAINT `careers_ibfk_Avans` FOREIGN KEY (`ID_Profession_Avans`) REFERENCES `professions` (`ID_Profession`),
  ADD CONSTRAINT `careers_ibfk_Entry` FOREIGN KEY (`ID_Profession_Entry`) REFERENCES `professions` (`ID_Profession`);

--
-- Constraints for table `characters`
--
ALTER TABLE `characters`
  ADD CONSTRAINT `characters_ibfk_1` FOREIGN KEY (`ID_Profession`) REFERENCES `professions` (`ID_Profession`),
  ADD CONSTRAINT `characters_ibfk_2` FOREIGN KEY (`ID_Race`) REFERENCES `races` (`ID_Race`),
  ADD CONSTRAINT `characters_ibfk_3` FOREIGN KEY (`ID_User`) REFERENCES `users` (`ID_User`);

--
-- Constraints for table `character_statuses`
--
ALTER TABLE `character_statuses`
  ADD CONSTRAINT `character_statuses_ibfk_1` FOREIGN KEY (`ID_Character`) REFERENCES `characters` (`ID_Character`),
  ADD CONSTRAINT `character_statuses_ibfk_2` FOREIGN KEY (`ID_Status`) REFERENCES `statuses` (`ID_Status`);

--
-- Constraints for table `character_stat_sets`
--
ALTER TABLE `character_stat_sets`
  ADD CONSTRAINT `character_stat_sets_ibfk_1` FOREIGN KEY (`ID_Character`) REFERENCES `characters` (`ID_Character`),
  ADD CONSTRAINT `character_stat_sets_ibfk_2` FOREIGN KEY (`ID_Stat`) REFERENCES `stats` (`ID_Stat`);

--
-- Constraints for table `duelists`
--
ALTER TABLE `duelists`
  ADD CONSTRAINT `duelists_ibfk_1` FOREIGN KEY (`ID_Character`) REFERENCES `characters` (`ID_Character`),
  ADD CONSTRAINT `duelists_ibfk_2` FOREIGN KEY (`ID_Duel`) REFERENCES `duels` (`ID_Duel`);

--
-- Constraints for table `duel_logs`
--
ALTER TABLE `duel_logs`
  ADD CONSTRAINT `duel_logs_ibfk_1` FOREIGN KEY (`ID_Duel`) REFERENCES `duels` (`ID_Duel`),
  ADD CONSTRAINT `fk_log_duelist_instance` FOREIGN KEY (`ID_Character`,`ID_Duel`) REFERENCES `duelists` (`ID_Character`, `ID_Duel`);

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_ibfk_1` FOREIGN KEY (`ID_Item_Type`) REFERENCES `item_types` (`ID_Itemp_Type`);

--
-- Constraints for table `items_in_eq`
--
ALTER TABLE `items_in_eq`
  ADD CONSTRAINT `items_in_eq_ibfk_1` FOREIGN KEY (`ID_Character`) REFERENCES `characters` (`ID_Character`),
  ADD CONSTRAINT `items_in_eq_ibfk_2` FOREIGN KEY (`ID_Item`) REFERENCES `items` (`ID_Item`);

--
-- Constraints for table `item_atributes`
--
ALTER TABLE `item_atributes`
  ADD CONSTRAINT `item_atributes_ibfk_1` FOREIGN KEY (`ID_Item_Type`) REFERENCES `item_types` (`ID_Itemp_Type`);

--
-- Constraints for table `item_atribute_values`
--
ALTER TABLE `item_atribute_values`
  ADD CONSTRAINT `item_atribute_values_ibfk_1` FOREIGN KEY (`ID_Item`) REFERENCES `items` (`ID_Item`),
  ADD CONSTRAINT `item_atribute_values_ibfk_2` FOREIGN KEY (`ID_Item_Atribute`) REFERENCES `item_atributes` (`ID_Atribute`);

--
-- Constraints for table `profesion_stat_sets`
--
ALTER TABLE `profesion_stat_sets`
  ADD CONSTRAINT `profesion_stat_sets_ibfk_1` FOREIGN KEY (`ID_Profession`) REFERENCES `professions` (`ID_Profession`),
  ADD CONSTRAINT `profesion_stat_sets_ibfk_2` FOREIGN KEY (`ID_Stat`) REFERENCES `stats` (`ID_Stat`);

--
-- Constraints for table `race_profession_sets`
--
ALTER TABLE `race_profession_sets`
  ADD CONSTRAINT `race_profession_sets_ibfk_1` FOREIGN KEY (`ID_Profession`) REFERENCES `professions` (`ID_Profession`),
  ADD CONSTRAINT `race_profession_sets_ibfk_2` FOREIGN KEY (`ID_Race`) REFERENCES `races` (`ID_Race`);

--
-- Constraints for table `race_stat_sets`
--
ALTER TABLE `race_stat_sets`
  ADD CONSTRAINT `race_stat_sets_ibfk_1` FOREIGN KEY (`ID_Race`) REFERENCES `races` (`ID_Race`),
  ADD CONSTRAINT `race_stat_sets_ibfk_2` FOREIGN KEY (`ID_Stat`) REFERENCES `stats` (`ID_Stat`);

--
-- Constraints for table `right_group_rights`
--
ALTER TABLE `right_group_rights`
  ADD CONSTRAINT `right_group_rights_ibfk_1` FOREIGN KEY (`ID_Right`) REFERENCES `rights` (`ID_Right`),
  ADD CONSTRAINT `right_group_rights_ibfk_2` FOREIGN KEY (`ID_Right_Group`) REFERENCES `right_groups` (`ID_Right_Group`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`ID_Rights_Group`) REFERENCES `right_groups` (`ID_Right_Group`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
