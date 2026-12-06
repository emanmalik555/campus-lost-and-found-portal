Campus Lost & Found Portal

A web-based Lost & Found Management System developed for NFC Institute of Engineering and Technology (NFC-IET), Multan.

The portal helps students report lost and found items, search for missing belongings, submit ownership claims, and receive notifications about claim decisions and item status updates.

Features

User Module

- User registration and login
- Secure password hashing
- User profile management
- Personal dashboard
- View submitted reports and claims

Lost & Found Management

- Report lost and found items
- Upload item photographs
- Browse item listings
- Search items by name
- Filter by category, location, and report type
- View item details
- Track item status

Claim Management

- Submit ownership claims
- Prevent duplicate claims
- View claim status
- Receive claim decision notifications

Admin Module

- Admin dashboard
- Manage registered users
- Review and moderate reports
- Approve or reject ownership claims
- Update item status
- Delete reports
- View report details

Additional Features

- Automatic matching suggestions
- Notifications system
- Responsive user interface
- Image upload validation

Technologies Used

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL
- XAMPP
- Visual Studio Code

Installation and Setup

1. Install XAMPP.
2. Clone or download this repository.
3. Place the project folder inside the XAMPP "htdocs" directory.
4. Start Apache and MySQL from the XAMPP Control Panel.
5. Open phpMyAdmin.
6. Create a database named "campus_lost_found".
7. Import the provided "database.sql" file.
8. Copy "db.example.php" and rename the copy to "db.php".
9. Configure the database connection in "db.php".
10. Open the project in your browser.

Local URL

http://localhost:8080/Campus_Lost_and_Found_Portal_Starter/

Adjust the URL if your Apache port or project folder name is different.

Database Configuration

The repository includes "db.example.php" as a sample database connection file.

Create your own "db.php" using this example and update the database credentials according to your local environment.

Important: Never upload your actual database credentials or private user data.

Project Purpose

This project was developed as a Web Technology semester project to provide a digital platform for managing lost and found items within the university campus.

Future Improvements

- Advanced search and matching
- Improved user experience
- Additional security enhancements
- More detailed analytics for administrators

License

This project is available for educational and learning purposes.