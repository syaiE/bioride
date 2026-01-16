Welcome to the BioRide website - *Your Ride, Your Privacy*


## Table of Contents
- [Project Overview](#project-overview)
- [About The Project](#about-the-project)
- [Technologies Used](#technologies-used)
- [Configuration](#configuration)
- [Usage](#usage)
- [Acknowledgments](#acknowledgments)


## Project Overview
A comprehensive web-based ride-sharing platform developed as a Final Year Project. BioRide connects passengers with drivers through a secure, intuitive, and privacy-focused interface. The system features distinct user roles, a dynamic booking process with fare estimation, and essential account management functionalities.

## About The Project
BioRide is a full-stack web application designed to simulate a modern ride-hailing service. The project addresses the core functionalities of such a service, including user registration with email verification, role-based access control (Passenger, Driver, Admin), a map-based ride booking system, and profile management. The primary goal was to develop a secure, reliable, and user-friendly platform from the ground up, demonstrating proficiency in both front-end and back-end web development.

## Technologies Used
- **Frontend**: HTML, CSS, JavaScript
- **Backend**: PHP
- **Database**: MySQL
- **Server**: XAMPP (Apache server)

## Configuration

You must configure the database connection and email credentials for the application to work.

1.  **Database Connection:**
    - Open the file `conn.php` in the root directory.
    - Update the database credentials to match your local setup.
      ```php
      $hostname = "localhost";
      $username = "root";
      $password = ""; // Your MySQL password, usually empty on default XAMPP
      $database = "userdata"; // The name of the database you created
      ```

2.  **Email Credentials (for PHPMailer):**
    - Create a new file named `config.php` in the root directory.
    - **Important:** This file stores sensitive information and should not be committed to version control.
    - Add the following content to `config.php`, replacing the placeholders with your own Gmail account and a generated **App Password**.
      ```php
      <?php
      // config.php - Secure Credentials
      define('SMTP_USER', 'your-email@gmail.com');
      define('SMTP_PASS', 'your-gmail-app-password'); // Do NOT use your regular password
      ```
      *(To generate an App Password, you need to have 2-Factor Authentication enabled on your Google account. [Google Help Page](https://support.google.com/accounts/answer/185833))*

## Usage
- **Book a ride** by entering a pickup and drop-off location.
- **Get ride verification code** through email
- **Access ride history** to view past trips and download receipts.
-**Change profile setting** with user friendly interface
  
## Acknowledgments

I would like to express my sincere gratitude to:
- My project supervisor, Prof. Madya Ts. Dr. Isredza Rahmi Binti A Hamid, for their invaluable guidance.
- My family and friend who gave endless support troughout the journey. 
- The open-source community for creating essential tools like PHPMailer and Google Maps Platform.
- Online resources like Stack Overflow and W3Schools.


