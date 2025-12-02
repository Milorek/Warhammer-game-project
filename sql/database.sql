-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2025 at 07:12 PM
-- Wersja serwera: 10.4.32-MariaDB
-- Wersja PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Database: `warhammer_game_project`
--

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
-- Struktura tabeli dla tabeli `duealists`
--

CREATE TABLE `duealists` (
  `ID_Character` int(11) NOT NULL,
  `ID_Duel` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `duels`
--

CREATE TABLE `duels` (
  `ID_Duel` int(11) NOT NULL,
  `Status` enum('In Progres','End') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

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

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `races`
--

CREATE TABLE `races` (
  `ID_Race` int(11) NOT NULL,
  `Name` text NOT NULL,
  `Description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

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

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `right_groups`
--

CREATE TABLE `right_groups` (
  `ID_Right_Group` int(11) NOT NULL,
  `Name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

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

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `users`
--

CREATE TABLE `users` (
  `ID_User` int(11) NOT NULL,
  `Email` text NOT NULL,
  `Hashed_password` text NOT NULL,
  `Register_date` date NOT NULL,
  `Last_login` date NOT NULL,
  `ID_Rights_Group` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_polish_ci;

--
-- Indeksy dla zrzutów tabel
--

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
-- Indeksy dla tabeli `character_stat_sets`
--
ALTER TABLE `character_stat_sets`
  ADD PRIMARY KEY (`ID_Character`,`ID_Stat`),
  ADD KEY `ID_Stat` (`ID_Stat`);

--
-- Indeksy dla tabeli `duealists`
--
ALTER TABLE `duealists`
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
  MODIFY `ID_Character` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `duels`
--
ALTER TABLE `duels`
  MODIFY `ID_Duel` int(11) NOT NULL AUTO_INCREMENT;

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
  MODIFY `ID_Profession` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `races`
--
ALTER TABLE `races`
  MODIFY `ID_Race` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rights`
--
ALTER TABLE `rights`
  MODIFY `ID_Right` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `right_groups`
--
ALTER TABLE `right_groups`
  MODIFY `ID_Right_Group` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stats`
--
ALTER TABLE `stats`
  MODIFY `ID_Stat` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `ID_User` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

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
-- Constraints for table `character_stat_sets`
--
ALTER TABLE `character_stat_sets`
  ADD CONSTRAINT `character_stat_sets_ibfk_1` FOREIGN KEY (`ID_Character`) REFERENCES `characters` (`ID_Character`),
  ADD CONSTRAINT `character_stat_sets_ibfk_2` FOREIGN KEY (`ID_Stat`) REFERENCES `stats` (`ID_Stat`);

--
-- Constraints for table `duealists`
--
ALTER TABLE `duealists`
  ADD CONSTRAINT `duealists_ibfk_1` FOREIGN KEY (`ID_Character`) REFERENCES `characters` (`ID_Character`),
  ADD CONSTRAINT `duealists_ibfk_2` FOREIGN KEY (`ID_Duel`) REFERENCES `duels` (`ID_Duel`);

--
-- Constraints for table `duel_logs`
--
ALTER TABLE `duel_logs`
  ADD CONSTRAINT `duel_logs_ibfk_1` FOREIGN KEY (`ID_Duel`) REFERENCES `duels` (`ID_Duel`),
  ADD CONSTRAINT `fk_log_duelist_instance` FOREIGN KEY (`ID_Character`,`ID_Duel`) REFERENCES `duealists` (`ID_Character`, `ID_Duel`);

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
