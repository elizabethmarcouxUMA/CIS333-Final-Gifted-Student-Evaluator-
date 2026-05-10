# CIS333-Final-Gifted-Student-Evaluator-
This repository is designed to take information collected on students that are referred to the gifted and talented program and help decide whether the student should or should not be in the program.

Overview:
The Gifted and Talents Student Evaluator is a simple web application that will:
    load student data
    evaluate students percentiles and teacher input to help place students
    displays placement suggestions in a color coded table
    allows user to add students to the list
    provides a filtered reports page

How to Run the Project:
    Place the project folder inside your web server directory
        Example: htdocs/ (XAMPP) or www/ (WAMP)
    Start Apache
    Visit the project in your browser:
        Code: http://localhost/YourProjectFolder/Public/index.php
        Add students using the Add Student page
    View and filter results using the Reports page

How Scoreing works:
    Cognitive test (verbal, quanitative, nonverbal)- 
        >95 +2 points
        >90 +1 Point
    Academic Scores (math, reading, creativity, class grade)-
        >90 +1 point
    Techer input-
        Reffered (yes) +1 point
        Work Ethic (yes) +1point
    total of 12 points can be granted
        if >= 9 labled gifted (coded in Green)
        if >= 6 labled needs review (Coded in pink)
        if < 6 not gifted (coded in red)
Page Descriptions
    index.php:
        Displays all students
        Calculates points and gifted status
        Uses color‑coded rows
        Acts as the home page

    add.php:
        Form to add a new student
        Includes validation (grade range, percentiles, required fields)
        Saves data to students.csv

    report.php:
        Allows filtering by:
            Name
            Grade
            Gifted status
            Uses simple GET requests
            Displays filtered results

    functions.php:
        Contains all reusable logic:
        loadStudents()
        saveStudent()
        calculatePoints()
        getStatus()
