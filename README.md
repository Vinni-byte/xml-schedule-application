# XML Schedule Application

A PHP web application that retrieves and displays university schedule information from external XML endpoints.

The project was originally developed as part of a university assignment focused on working with XML, APIs and server-side web development.

The application allows users to search for:

- Courses
- Rooms
- Staff members

The retrieved XML data is parsed using PHP's `DOMDocument` and displayed through a simple web interface.

---

## Features

### Course Search

Users can enter the name of a course using the search field.

The application queries the course endpoint and displays information such as:

- Course name
- Course ID
- Higher education credits (HP)
- Study periods
- Student count

### Room Search

Users can select a room from a dynamically generated dropdown list.

The application then displays scheduled activities for that room, including:

- Start and end time
- Course name
- Room
- Course ID
- Staff signature
- Comment
- Group
- Activity type

### Staff Search

The staff dropdown is dynamically generated from XML data.

Selecting a staff member displays information such as:

- Name
- Staff ID
- Title
- Department
- Birth year
- Telephone number

---

## Technologies

The project uses:

- PHP
- HTML
- CSS
- JavaScript
- XML
- DOMDocument
- Apache
- XAMPP

No local database is required because the schedule information is retrieved from external XML services.

---

## XML Data Sources

The application consumes three XML endpoints:

### Staff

```text
https://wwwlab.webug.se/examples/XML/scheduleservice/staff/
```

Used to retrieve staff information and dynamically populate the staff menu.

### Rooms

```text
https://wwwlab.webug.se/examples/XML/scheduleservice/rooms/
```

Used to retrieve available rooms and their scheduled activities.

### Courses

```text
https://wwwlab.webug.se/examples/XML/scheduleservice/courses/
```

Course searches are performed using the `namesearch` query parameter.

Example:

```text
https://wwwlab.webug.se/examples/XML/scheduleservice/courses/?namesearch=example
```

The application does not store copies of the complete XML datasets. The data is retrieved from the external endpoints when needed.

---

## Project Structure

```text
xml-schedule-app/
│
├── selfresponse.php
├── room.php
├── staff.php
│
├── img/
│
├── screenshots/
│   ├── home.png
│   ├── room-search.png
│   └── staff-dropdown.png
│
└── README.md
```

`selfresponse.php` acts as the main page and handles course searching.

`room.php` handles room selection and schedule presentation.

`staff.php` handles staff searches and staff information.

---

## Screenshots

### Home Page

![Home page](screenshots/home.png)

The main interface provides access to course, staff and room searches.

### Room Schedule

![Room search](screenshots/room-search.png)

The room search displays schedule information retrieved from the XML service in a table.

### Staff Dropdown

![Staff dropdown](screenshots/staff-dropdown.png)

The staff menu is dynamically generated using staff data retrieved from the XML endpoint.

---

## Running the Project Locally

The project requires a PHP-capable web server.

I used XAMPP with Apache.

### 1. Install XAMPP

Install XAMPP and make sure Apache is running.

### 2. Copy the Project

Place the project folder inside:

```text
C:\xampp\htdocs\
```

For example:

```text
C:\xampp\htdocs\xml-schedule-app\
```

### 3. Start Apache

Open the XAMPP Control Panel and start:

```text
Apache
```

### 4. Open the Application

Open a browser and navigate to:

```text
http://localhost/xml-schedule-app/selfresponse.php
```

The application requires Internet access because the XML data is retrieved from external endpoints.

---

## What I Learned

This project gave me practical experience working with external structured data rather than hardcoded application content.

One of the main challenges was understanding the structure of the XML responses and identifying which elements and attributes were required for each search feature.

The project helped me practice:

- Parsing XML using PHP
- Navigating XML data with DOMDocument
- Reading element attributes
- Dynamically generating HTML from external data
- Working with GET parameters
- Building search and filtering functionality
- Creating dynamic dropdown menus
- Presenting API data in tables
- Running PHP applications locally using Apache and XAMPP

It also helped me understand the relationship between an external data source and the application responsible for transforming that data into something useful for the user.

---

## Possible Improvements

If I continued developing the project, I would improve:

- Separation of PHP, HTML, CSS and JavaScript into dedicated files
- Reusable components to reduce duplicated code
- Error handling if an XML endpoint is unavailable
- Input validation
- Responsive design
- Search feedback when no results are found
- General code structure and maintainability

The current repository preserves the original implementation while documenting how the application works and what I learned while building it.
