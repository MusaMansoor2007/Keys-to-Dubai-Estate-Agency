# Keys to Dubai – Estate Agency Web Platform

**Musa Mansoor** | A-level Computer Science project (2025–2026)

Keys to Dubai is a full-stack estate agency website for properties in Dubai. Customers can browse and filter homes for sale or to rent, save favourites and contact the agency. Agents and private owners can publish listings with photos, and agents can read customer enquiries. The site shows different pages and options depending on whether you are a customer, an agent or an admin.

<!-- Add screenshots here, e.g. ![Home page](screenshots/home.png) -->

## Features

- **Accounts:** sign up and log in, with passwords hashed using bcrypt (`password_hash`)
- **Three roles:** customer, agent and admin, checked against the database before restricted pages load
- **Listings:** separate For Sale and To Rent pages, built dynamically from the database
- **Filters:** keyword, location, minimum and maximum price, and minimum bedrooms
- **Property pages:** full details and a photo gallery for each listing
- **Favourites:** logged-in users can save and remove properties, with duplicates prevented
- **Publish a listing:** logged-in users can upload a property with multiple images
- **Enquiries:** a contact form saves messages to the database, and only agents and admins can read them

## Built with

| Part | Technology |
|---|---|
| Front end | HTML, CSS, JavaScript, jQuery, Bootstrap 5 |
| Back end | PHP 8 (PDO) |
| Database | MySQL, managed with phpMyAdmin |
| Local server | MAMP |

## Database

Five linked tables: `users`, `properties`, `property_images`, `favourites` and `contact_messages`. Foreign keys link listings to the agent who published them, images to their property, and favourites to both a user and a property.

The full structure and demo data are in [`database/schema.sql`](database/schema.sql).

## Running it locally

1. Install MAMP (or XAMPP) and start Apache and MySQL.
2. Put the project in the web root (`htdocs`) in a folder called **`DubaiEstateAgency`**. Some links use that folder name.
3. In phpMyAdmin, create a database called `dubai_estate_agency` and import `database/schema.sql`.
4. Check the database login in `PHP/connect/connectUserEstateAgency.php` matches your MySQL setup.
5. Open `http://localhost/DubaiEstateAgency/html/index.html`.

**Demo accounts** (local testing only):

| Role | Email | Password |
|---|---|---|
| Admin | admin@demo.test | DemoAdmin#2026 |
| Agent | agent@demo.test | DemoAgent#2026 |
| Customer | customer@demo.test | DemoCustomer#2026 |

The demo listings have no photos. Log in as the agent and publish a listing to test image uploads.

## Security

**Built in from the start:**

- **SQL injection:** every database query uses PDO prepared statements, including the filter search
- **Passwords:** stored as bcrypt hashes and checked with `password_verify`, never in plain text
- **XSS:** user-supplied data is escaped with `htmlspecialchars` before it is shown on a page
- **Validation:** inputs are checked on the client (JavaScript and regex) and again on the server (PHP)
- **Access control:** restricted pages check the session and the user's role in the database

**Security review (in progress):** I'm reviewing my own code and fixing the weaknesses I find. The write-up will go in this repository.

## What I learned

<!-- Add one or two specific things here, e.g. a bug you fixed and how you found it. -->
