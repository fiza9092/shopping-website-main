# Shopping Website - TechStore

An e-commerce website with add-to-cart functionality built with PHP and MySQL.

## Features
- 🛍️ Product catalog
- 🛒 Add to cart functionality
- 👤 User registration and login
- 💳 Checkout process
- 📱 Responsive design with Bootstrap

## Technologies Used
- PHP 8.0
- MySQL
- Bootstrap 5
- HTML5/CSS3

## Installation
1. Clone the repository
2. Import database structure from `database.sql`
3. Configure database connection in `db_connect.php`
4. Run on local server (XAMPP/WAMP)

## Run with Docker
1. Build and start the app:
   ```bash
   docker compose up --build
   ```
2. Open:
   - http://localhost:8080
3. Optional: override DB connection at runtime:
   ```bash
   DB_URL="mysql://user:pass@host:3306/dbname" docker compose up --build
   ```

## Database Structure
- users - Customer information
- products - Product catalog  
- cart - Shopping cart items
- orders - Order information
- order_items - Individual order items

## Screenshots
<img width="1920" height="1020" alt="image" src="https://github.com/user-attachments/assets/3c359a84-6994-479c-92ed-6ad52a09c6a4" />

<img width="1920" height="1020" alt="image" src="https://github.com/user-attachments/assets/21845915-20a8-4552-bf08-338adbb8a021" />

<img width="1920" height="1020" alt="image" src="https://github.com/user-attachments/assets/3f975f6e-6d1c-4766-b020-db023f1ac4db" />

<img width="1920" height="1020" alt="image" src="https://github.com/user-attachments/assets/2e877070-c1bf-434c-805a-0afd38e3c777" />

<img width="1920" height="1020" alt="image" src="https://github.com/user-attachments/assets/fbf47671-1677-4812-af02-c0fd4f6703d6" />

<img width="1920" height="1020" alt="image" src="https://github.com/user-attachments/assets/2531481e-8bb6-4b38-98a1-db3ac592196c" />

<img width="1920" height="1020" alt="image" src="https://github.com/user-attachments/assets/3707fa0c-37ed-4e61-a9a6-202e8ee0df5d" />


## Author
Fiza Punjani

## License
MIT
