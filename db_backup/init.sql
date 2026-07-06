SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- --------------------------------------------------------
-- Table: restaurants
-- --------------------------------------------------------
CREATE TABLE `restaurants` (
  `RestaurantID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `CityArea` varchar(100) NOT NULL,
  `IsActive` tinyint(1) DEFAULT 1,
  `CuisineType` varchar(50) DEFAULT 'fast food'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `restaurants` VALUES
(1, 'KFC', 'Gulberg', 1, 'fast food'),
(2, 'Hardees', 'MM Alam Road', 1, 'burger'),
(3, 'McDonalds', 'DHA Phase 6', 1, 'burger'),
(4, 'Cheezious', 'Johar Town', 1, 'fast food'),
(5, 'Salt n Pepper', 'Liberty Market', 1, 'desi'),
(6, 'Juice Junction', 'Gulberg', 1, 'drink'),
(7, 'The Sweet Spot', 'DHA Phase 5', 1, 'dessert'),
(8, 'Green Bowl', 'Model Town', 1, 'healthy'),
(9, 'Pizza Hut', 'Gulberg', 1, 'pizza');

-- --------------------------------------------------------
-- Table: menuitems
-- --------------------------------------------------------
CREATE TABLE `menuitems` (
  `ItemID` int(11) NOT NULL,
  `RestaurantID` int(11) DEFAULT NULL,
  `ItemName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `Category` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `menuitems` VALUES
(1, 1, 'Zinger Burger', 650.00, 'Fast Food'),
(2, 1, 'Fried Chicken (2 pcs)', 550.00, 'Fast Food'),
(3, 2, 'Angus Thickburger', 1200.00, 'Burgers'),
(4, 3, 'Big Mac', 850.00, 'Burgers'),
(5, 4, 'Crown Crust Pizza', 1500.00, 'Pizza'),
(6, 5, 'Chicken Handi', 2200.00, 'Desi'),
(110, 6, 'Mango Shake', 250.00, 'Shakes'),
(111, 6, 'Strawberry Smoothie', 300.00, 'Smoothies'),
(112, 6, 'Fresh Orange Juice', 200.00, 'Juices'),
(113, 7, 'Chocolate Lava Cake', 450.00, 'Cakes'),
(114, 7, 'Waffles with Nutella', 500.00, 'Waffles'),
(115, 7, 'Cheesecake Slice', 400.00, 'Cakes'),
(116, 8, 'Grilled Chicken Salad', 550.00, 'Salads'),
(117, 8, 'Quinoa Bowl', 600.00, 'Bowls'),
(118, 8, 'Detox Smoothie', 350.00, 'Drinks'),
(119, 9, 'Margherita Pizza', 850.00, 'Pizza'),
(120, 9, 'BBQ Chicken Pizza', 1100.00, 'Pizza'),
(121, 9, 'Pepperoni Pizza', 1200.00, 'Pizza');

-- --------------------------------------------------------
-- Table: users
-- --------------------------------------------------------
CREATE TABLE `users` (
  `UserID` int(11) NOT NULL,
  `FullName` varchar(100) NOT NULL,
  `PhoneNo` varchar(15) NOT NULL,
  `DeliveryAddress` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` VALUES
(1, 'Ali Khan', '03001234567', 'Johar Town, Lahore'),
(2, 'Sara Ahmed', '03119876543', 'DHA Phase 5, Lahore'),
(3, 'ibrahim', '03219999999', 'bahria town'),
(4, 'ahmad', '0300009922', 'johartown h1'),
(5, 'awemer', '03222679684', 'kasur data darbar');

-- --------------------------------------------------------
-- Table: riders
-- --------------------------------------------------------
CREATE TABLE `riders` (
  `RiderID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `PhoneNo` varchar(15) NOT NULL,
  `VehicleNumber` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `riders` VALUES
(1, 'Kamran', '03221122334', 'LEB-2023'),
(2, 'Zeeshan', '03334455667', 'LXZ-9988');

-- --------------------------------------------------------
-- Table: orders
-- --------------------------------------------------------
CREATE TABLE `orders` (
  `OrderID` int(11) NOT NULL,
  `UserID` int(11) DEFAULT NULL,
  `RestaurantID` int(11) DEFAULT NULL,
  `RiderID` int(11) DEFAULT NULL,
  `OrderDateTime` datetime DEFAULT current_timestamp(),
  `TotalBill` decimal(10,2) DEFAULT 0.00,
  `OrderStatus` varchar(30) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `orders` VALUES
(1, 1, 1, 1, '2026-05-07 19:19:07', 1200.00, 'Delivered'),
(2, 2, 2, NULL, '2026-05-07 19:19:07', 1850.00, 'Dispatched'),
(3, 3, 1, NULL, '2026-05-07 20:05:05', 2600.00, 'Pending'),
(4, 4, 3, NULL, '2026-05-09 11:38:52', 2550.00, 'Pending'),
(5, 5, 1, NULL, '2026-05-11 12:15:44', 1950.00, 'Pending');

-- --------------------------------------------------------
-- Table: orderdetails
-- --------------------------------------------------------
CREATE TABLE `orderdetails` (
  `OrderDetailID` int(11) NOT NULL,
  `OrderID` int(11) DEFAULT NULL,
  `ItemID` int(11) DEFAULT NULL,
  `Quantity` int(11) NOT NULL,
  `CalculatedPrice` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `orderdetails` VALUES
(1, 1, 1, 1, 650.00),
(2, 1, 2, 1, 550.00),
(3, 2, 3, 1, 1200.00),
(4, 2, 1, 1, 650.00),
(5, 3, 1, 4, 2600.00),
(6, 4, 4, 3, 2550.00),
(7, 5, 1, 3, 1950.00);

-- --------------------------------------------------------
-- Table: cart
-- --------------------------------------------------------
CREATE TABLE `cart` (
  `CartID` int(11) NOT NULL,
  `SessionID` varchar(128) NOT NULL,
  `ItemID` int(11) NOT NULL,
  `RestaurantID` int(11) NOT NULL,
  `Quantity` int(11) NOT NULL DEFAULT 1,
  `CreatedAt` datetime DEFAULT current_timestamp(),
  `UpdatedAt` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Trigger: auto update TotalBill (lowercase tables)
-- --------------------------------------------------------
DELIMITER $$
CREATE TRIGGER `trg_AutoUpdateBill` AFTER INSERT ON `orderdetails` FOR EACH ROW BEGIN
    UPDATE orders
    SET TotalBill = TotalBill + NEW.CalculatedPrice
    WHERE OrderID = NEW.OrderID;
END$$
DELIMITER ;

-- --------------------------------------------------------
-- Procedure
-- --------------------------------------------------------
DELIMITER $$
CREATE PROCEDURE `sp_UpdateOrderStatus` (IN `p_OrderID` INT, IN `p_NewStatus` VARCHAR(30))
BEGIN
    UPDATE orders
    SET OrderStatus = p_NewStatus
    WHERE OrderID = p_OrderID;
END$$
DELIMITER ;

-- --------------------------------------------------------
-- View
-- --------------------------------------------------------
CREATE VIEW `vw_ordersummary` AS
SELECT
    orders.OrderID,
    users.FullName AS CustomerName,
    restaurants.Name AS RestaurantName,
    riders.Name AS RiderName,
    orders.TotalBill,
    orders.OrderStatus
FROM orders
JOIN users ON orders.UserID = users.UserID
JOIN restaurants ON orders.RestaurantID = restaurants.RestaurantID
LEFT JOIN riders ON orders.RiderID = riders.RiderID;

-- --------------------------------------------------------
-- Primary Keys & Indexes
-- --------------------------------------------------------
ALTER TABLE `restaurants` ADD PRIMARY KEY (`RestaurantID`);
ALTER TABLE `menuitems` ADD PRIMARY KEY (`ItemID`), ADD KEY `RestaurantID` (`RestaurantID`);
ALTER TABLE `users` ADD PRIMARY KEY (`UserID`), ADD UNIQUE KEY `PhoneNo` (`PhoneNo`);
ALTER TABLE `riders` ADD PRIMARY KEY (`RiderID`), ADD UNIQUE KEY `PhoneNo` (`PhoneNo`), ADD UNIQUE KEY `VehicleNumber` (`VehicleNumber`);
ALTER TABLE `orders` ADD PRIMARY KEY (`OrderID`), ADD KEY `UserID` (`UserID`), ADD KEY `RestaurantID` (`RestaurantID`), ADD KEY `RiderID` (`RiderID`);
ALTER TABLE `orderdetails` ADD PRIMARY KEY (`OrderDetailID`), ADD KEY `OrderID` (`OrderID`), ADD KEY `ItemID` (`ItemID`);
ALTER TABLE `cart` ADD PRIMARY KEY (`CartID`), ADD UNIQUE KEY `uq_cart_session_item` (`SessionID`,`ItemID`), ADD KEY `idx_cart_session` (`SessionID`), ADD KEY `idx_cart_item` (`ItemID`), ADD KEY `idx_cart_restaurant` (`RestaurantID`);

-- --------------------------------------------------------
-- Foreign Keys
-- --------------------------------------------------------
ALTER TABLE `menuitems` ADD CONSTRAINT `menuitems_ibfk_1` FOREIGN KEY (`RestaurantID`) REFERENCES `restaurants` (`RestaurantID`);
ALTER TABLE `orderdetails` ADD CONSTRAINT `orderdetails_ibfk_1` FOREIGN KEY (`OrderID`) REFERENCES `orders` (`OrderID`), ADD CONSTRAINT `orderdetails_ibfk_2` FOREIGN KEY (`ItemID`) REFERENCES `menuitems` (`ItemID`);
ALTER TABLE `orders` ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `users` (`UserID`), ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`RestaurantID`) REFERENCES `restaurants` (`RestaurantID`), ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`RiderID`) REFERENCES `riders` (`RiderID`);
ALTER TABLE `cart` ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`ItemID`) REFERENCES `menuitems` (`ItemID`), ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`RestaurantID`) REFERENCES `restaurants` (`RestaurantID`);

COMMIT;
