Donation Management System

A modern, responsive, and elegant Donation Management System built with PHP, MySQL, Tailwind CSS, Bootstrap, JavaScript, and HTML.
This system allows admins to manage campaigns and donors, while the public can view campaigns and make donations that update in real-time.

Features
Admin Panel

Secure login and registration for admins

Create, edit, delete, and view donation campaigns

Dashboard with:

Total campaigns, donors, and donations

Recent donors table

Analytics chart (donations per campaign)

Fully responsive and gradient-themed interface

Elegant hover effects and cards for a futuristic 2026 look

Public Page

Hero section with call-to-action

Active campaigns displayed in cards with images

Color-coded progress bars for donation goals

Donation modal with:

Name, Email, Phone, Amount

Anonymous donation toggle

Donations update the campaign’s collected amount live

Animated counters for campaigns, donors, and donations

Fully responsive, mobile-friendly, and visually appealing

Technologies Used

Backend: PHP, MySQL

Frontend: HTML, CSS, Tailwind CSS, Bootstrap, JavaScript

Charts & Animations: Chart.js, CountUp.js

Fully responsive design with modern gradients and hover effects

Database Structure
Tables
admins
Column	Type	Description
id	INT	Primary key
username	VARCHAR(255)	Admin username
password	VARCHAR(255)	Hashed password
created_at	TIMESTAMP	Account creation timestamp
campaigns
Column	Type	Description
id	INT	Primary key
title	VARCHAR(255)	Campaign title
description	TEXT	Campaign description
goal_amount	DECIMAL(12,2)	Donation goal
collected_amount	DECIMAL(12,2)	Total donations collected
status	ENUM	active/completed
created_at	TIMESTAMP	Timestamp
donors
Column	Type	Description
id	INT	Primary key
name	VARCHAR(255)	Donor name
email	VARCHAR(255)	Donor email
phone	VARCHAR(50)	Donor phone number
amount	DECIMAL(12,2)	Donation amount
campaign_id	INT	Linked campaign
anonymous	TINYINT(1)	1 = Anonymous, 0 = Public
donated_at	TIMESTAMP	Donation timestamp
Installation / Setup

Clone the repository

git clone https://github.com/YOUR_USERNAME/donation-system.git


Create Database

CREATE DATABASE donation_system;


Import Tables

Import donors, campaigns, admins using the provided SQL structure.

Update DB Connection

Edit config/db.php with your MySQL credentials:

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "donation_system";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>


Run the Project

Place the folder in your local server (e.g., XAMPP, Laragon, WAMP)

Navigate to http://localhost/donation-system/

Admin Panel

Login at http://localhost/donation-system/admin/login.php

Use register.php to create new admin accounts

Screenshots
Admin Dashboard

Public Page

Donation Modal

Future Enhancements

AJAX-based donations with real-time progress bar updates

Campaign categories and filters

Testimonials carousel on public page

PDF/Excel reports for admin

Multi-language support

Credits

PHP & MySQL for backend

Tailwind CSS & Bootstrap for modern responsive design

Chart.js for analytics

CountUp.js for animated counters

License

MIT License — free to use, modify, and distribute