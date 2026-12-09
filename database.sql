CREATE DATABASE IF NOT EXISTS diamond_cloths_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE diamond_cloths_shop;

CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(180) NOT NULL,
  category ENUM('Men','Women','Kids','Accessories') NOT NULL DEFAULT 'Women',
  subcategory VARCHAR(100) DEFAULT NULL,
  description TEXT,
  price DECIMAL(10,2) DEFAULT 0,
  image_url VARCHAR(600) NOT NULL,
  badge VARCHAR(40) DEFAULT NULL,
  stock INT UNSIGNED DEFAULT 0,
  is_featured TINYINT(1) DEFAULT 0,
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_category(category), INDEX idx_active(is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS enquiries (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(40) DEFAULT NULL,
  product VARCHAR(180) DEFAULT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO products (name,category,subcategory,description,price,image_url,is_featured) VALUES
('Modern Essentials','Women','Everyday','Versatile silhouettes and considered details for effortless everyday dressing.',0,'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=900&q=85',1),
('Everyday Refinement','Men','Casual','Clean, confident styles designed to move comfortably through your day.',0,'https://images.unsplash.com/photo-1516257984-b1b4d707412e?auto=format&fit=crop&w=900&q=85',1),
('Occasion Edit','Women','Occasion','Distinctive looks for celebrations, gatherings and memorable moments.',0,'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=900&q=85',1),
('Casual Comfort','Men','Casual','Relaxed wardrobe favourites with a polished, easy-going feel.',0,'https://images.unsplash.com/photo-1523398002811-999ca8dec234?auto=format&fit=crop&w=900&q=85',0),
('Little Moments','Kids','Everyday','Comfort-first styles for busy days, play and family occasions.',0,'https://images.unsplash.com/photo-1519238263530-99d7c2f7b4f0?auto=format&fit=crop&w=900&q=85',0),
('Finishing Touches','Accessories','Accessories','Thoughtful finishing touches to bring your look together.',0,'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=900&q=85',0);
