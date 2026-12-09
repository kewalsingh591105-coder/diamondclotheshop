DIAMOND CLOTHS SHOP — PHP WEBSITE
=================================

REQUIREMENTS
- XAMPP (Apache + MySQL)
- PHP 8+ recommended
- MySQL / phpMyAdmin

INSTALLATION
1. Extract this folder into: C:\xampp\htdocs\
2. Start Apache and MySQL from XAMPP Control Panel.
3. Open http://localhost/phpmyadmin
4. Choose Import and import database.sql.
   This creates the database diamond_cloths_shop, products table and enquiries table.
5. Open config.php. The default XAMPP settings are:
   database: diamond_cloths_shop
   username: root
   password: (blank)
   Change these if your MySQL settings are different.
6. Open http://localhost/Diamond_Cloths_Shop/

PAGES
- index.php      Home
- about.php      About, mission, vision and values
- products.php   Product catalogue with category filters
- gallery.php    Responsive visual gallery
- enquiry.php    Customer enquiry form (saves to MySQL)

ADDING PRODUCTS
Use phpMyAdmin > diamond_cloths_shop > products > Insert.
Required fields: name, category, image_url.
Category must be Men, Women, Kids or Accessories.
Set is_active=1 to show the item. Set is_featured=1 to prioritize it.
Use a full image URL in image_url. You can also upload your own photos
to assets/images and use a relative path such as assets/images/shirt.jpg.

CUSTOMIZATION
- Edit colours, typography and layout in assets/css/style.css.
- Edit business email and footer details in includes/footer.php.
- Update database credentials in config.php.

IMPORTANT
- This is a business enquiry/catalogue website, not an online payment or checkout system.
- Product photos currently use remote Unsplash image URLs and need an internet connection.
- Replace demo contact details and product descriptions with your actual business information before publishing.
- For a live domain, use your hosting provider's database credentials and enable HTTPS.
