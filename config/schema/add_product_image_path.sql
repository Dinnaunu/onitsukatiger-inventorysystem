ALTER TABLE `product`
ADD COLUMN `image_path` VARCHAR(255) NULL DEFAULT NULL AFTER `stock_quantity`;
