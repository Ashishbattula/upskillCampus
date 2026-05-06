# Cloud-Based Student File Storage System

This is a simple cloud computing mini project developed for internship submission. The system allows students to upload, view, download, and delete files using a web application.

## Project Name

Cloud-Based Student File Storage System

## Features

- Upload student files
- Store file details in MySQL database
- View uploaded files
- Download files
- Delete files
- Responsive dashboard
- Cloud-ready project structure

## Technologies Used

- HTML
- CSS
- JavaScript
- PHP
- MySQL
- XAMPP / WAMP for local testing
- AWS EC2 or any cloud server for deployment

## Folder Structure

```
upskillCampus/
│
├── index.php
├── upload.php
├── download.php
├── delete.php
├── db_connect.php
├── style.css
├── script.js
├── database.sql
├── uploads/
└── README.md
```

## Database Setup

1. Open XAMPP.
2. Start Apache and MySQL.
3. Open phpMyAdmin.
4. Create a database named:

```sql
cloud_file_storage
```

5. Import the `database.sql` file.

## How to Run Locally

1. Copy the project folder to:

```text
C:/xampp/htdocs/upskillCampus
```

2. Open your browser and visit:

```text
http://localhost/upskillCampus/
```

## Cloud Computing Concept Used

This project demonstrates the concept of cloud-based storage. In real cloud deployment, the application can be hosted on AWS EC2, and uploaded files can be stored on cloud storage such as AWS S3. The project shows centralized file access, remote availability, and scalable storage management.

## Project Summary

The Cloud-Based Student File Storage System is a web application that helps students upload and manage academic files from one central platform. Users can upload documents, view file details, download files, and delete unwanted files. The system stores file metadata in a MySQL database and keeps uploaded files in a storage folder. The project is cloud-ready and can be deployed on cloud platforms such as AWS EC2.
