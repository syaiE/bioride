-- Add rating columns to drivers table
ALTER TABLE `drivers`
ADD COLUMN IF NOT EXISTS `rating` decimal(3,2) DEFAULT 5.00,
ADD COLUMN IF NOT EXISTS `total_ratings` int(11) DEFAULT 0;

-- Add rating columns to ride_requests table
ALTER TABLE `ride_requests`
ADD COLUMN IF NOT EXISTS `rating` decimal(3,2) DEFAULT NULL,
ADD COLUMN IF NOT EXISTS `rating_comment` text DEFAULT NULL; 