# Campus Lost & Found System

A web-based Campus Lost & Found system that allows students and administrators to report, track, and manage lost and found items efficiently.

## Features

### Student Features
- Report lost items
- Report found items
- Browse lost and found items
- Submit claims for found items
- View personal claims and their status (pending, approved, rejected)
- Profile management

### Admin Features
- Admin dashboard with system overview
- Manage users
- Manage lost items
- Manage found items
- Approve or reject claims
- Delete lost/found item records
- Real-time claim notification updates

## Tech Stack

- Frontend: HTML, CSS (custom modern UI with variables), JavaScript
- Backend: PHP (Procedural + MySQLi)
- Database: MySQL
- AJAX: Used for live updates (e.g., claim notifications)
- UI Features: Sidebar navigation, modal image viewer, responsive grid layout

## Project Structure
Folders as per indentation:

campus-lost-found
    admin
        dashboard.php
        delete-item.php
        manage-claims.php
        manage-found-items.php
        manage-lost-items.php
        users.php
    assets
        css
            style.css
        images
        js
            script.js
    config
        db.php
    database
        campus_lost_found.sql
    includes
        admin-auth.php
        auth.php
        footer.php
        header.php
    uploads
    xml
        categories.xmp.php
    browse-found-items.php
    browse-lost-items.php
    claims.php
    dashboard.php
    found-items.php
    get-claim-count.php
    index.php
    login.php
    logout.php
    lost-items.php
    my-claims.php
    profile.php
    README.md
    register.php

## Setup Instructions

Clone the repository:
    run bash:
        git clone https://github.com/HenryHub-CS-ICT/campus-lost-found.git

Import database:
    Open phpMyAdmin
    Create database campus_lost_found
    Import provided .sql file; path: database/campus_lost_found.sql
    Configure database connection:
        Edit config/db.php
        Set your local credentials

Run project:
    Start Apache & MySQL (XAMPP/WAMP)
    Visit: http://localhost/campus-lost-found/

Authentication
    Session-based login system
    Role-based access control. Best you 1st log in as Super Admin (username) with email superadmin@gmail.com & password superadmin (Use the DB for the Super Admin & all other users' credentials):
        Student
        Admin
        Super Admin

Key Functionalities
    Real-time claim count updates using AJAX
    Image modal preview for items
    Sidebar navigation with active link highlighting
    Responsive item grid layout 
    Status badges for claims (pending/approved/rejected)

## Author 
    Collaborators.

