# Portfolio Management System

A dynamic web-based portfolio management system built with **PHP** and **MySQL**. This system allows users to manage their portfolio projects, skills, and interact with visitors through a contact form. The application features a fully functional admin panel and a public-facing portfolio view.

## Features

### Admin Panel
- **Manage Portfolio Projects**: Add, edit, and delete portfolio projects with descriptions and links
- **Manage Skills**: Create and manage professional skills with proficiency levels (Beginner, Intermediate, Advanced, Expert)
- **Contact Management**: View and manage messages received from the public contact form

### Public View
- **Portfolio Display**: Beautiful public-facing portfolio showcasing projects and skills
- **Projects Showcase**: Display portfolio projects with descriptions and links
- **Skills Section**: Display all skills with proficiency levels
- **Responsive Design**: Mobile-friendly portfolio view

### Contact Form
- **Public Contact Form**: Visitors can send messages directly
- **Email Validation**: Server-side email validation
- **Message Storage**: All messages are stored in the database for future reference

## Technical Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, Responsive Design
- **Security**: Prepared statements to prevent SQL injection

## Project Structure

```
Miniproject/
├── index.php              # Main dashboard
├── manageport.php         # Manage portfolio projects
├── manageskills.php       # Manage skills
├── publicview.php         # Public portfolio view
├── contactform.php        # Contact form page
├── db_connect.php         # Database connection and table creation
├── database.sql           # Database schema export
├── style.css              # Global stylesheet
└── README.md              # This file
```

## Database Schema

### Tables

1. **portfolio_projects**
   - `project_id` - Auto-increment primary key
   - `project_title` - Project title
   - `project_description` - Project description
   - `project_image` - Project image URL
   - `project_link` - Project link/URL
   - `created_at` - Timestamp

2. **portfolio_skills**
   - `skill_id` - Auto-increment primary key
   - `skill_name` - Name of the skill
   - `skill_level` - Proficiency level (Beginner, Intermediate, Advanced, Expert)
   - `created_at` - Timestamp

3. **contact_messages**
   - `message_id` - Auto-increment primary key
   - `sender_name` - Name of the message sender
   - `sender_email` - Email of the sender
   - `sender_phone` - Phone number (optional)
   - `message_text` - Message content
   - `created_at` - Timestamp

## Installation Instructions

### Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web Server (Apache, Nginx, etc.)
- XAMPP/WAMP/LAMP stack or similar

### Setup Steps

1. **Clone or Download the Repository**
   ```bash
   git clone https://github.com/yourusername/portfolio-management.git
   cd portfolio-management
   ```

2. **Place Files in Web Server Directory**
   - Copy all files to your web server's root directory (e.g., `htdocs` for XAMPP)

3. **Create Database**
   - Open phpMyAdmin
   - Import the `database.sql` file to create the database and tables
   - OR execute the SQL file using command line: `mysql -u root -p < database.sql`

4. **Configure Database Connection** (if needed)
   - Open `db_connect.php`
   - Update database credentials if different from defaults:
     ```php
     $servername = "localhost";
     $username   = "root";
     $password   = "";
     $dbname     = "portfolio_db";
     ```

5. **Access the Application**
   - Open your browser and navigate to:
     - Admin Panel: `http://localhost/Miniproject/index.php`
     - Public Portfolio: `http://localhost/Miniproject/publicview.php`
     - Contact Form: `http://localhost/Miniproject/contactform.php`

## Usage

### Managing Portfolio Projects
1. From the dashboard, click "📁 Manage Projects"
2. Fill in the project title, description, and optional link
3. Click "Save Project"
4. View, edit, or delete projects from the list below

### Managing Skills
1. From the dashboard, click "⚙️ Manage Skills"
2. Enter the skill name and select proficiency level
3. Click "Add Skill"
4. View, edit, or delete skills in the list

### Viewing Portfolio
1. From the dashboard, click "👁️ Public Portfolio"
2. View all projects and skills
3. Share this link with others to showcase your portfolio

### Receiving Messages
1. Share the contact form URL with visitors: `contactform.php`
2. Visitors can send messages through the contact form
3. Messages are automatically stored in the `contact_messages` table

## Security Features

- **SQL Injection Prevention**: All database queries use prepared statements
- **Email Validation**: Server-side email validation on contact form
- **Input Sanitization**: All user inputs are trimmed and validated
- **XSS Prevention**: Output is properly escaped using `htmlspecialchars()`

## Code Standards

- PSR coding standards followed where applicable
- Proper use of prepared statements for database security
- Responsive design for all screen sizes
- Clear variable naming conventions
- Comments on complex logic

## Browser Compatibility

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Future Enhancements

- User authentication and login system
- Image upload functionality for projects
- Portfolio project category sorting
- Admin messaging interface to reply to contact messages
- Portfolio themes/templates
- Social media integration
- Download CV/Resume functionality

## Troubleshooting

### Database Connection Errors
- Verify MySQL server is running
- Check credentials in `db_connect.php`
- Ensure database is created

### Page Not Found
- Verify all files are in the correct directory
- Check file permissions
- Ensure web server is running

### Form Submission Issues
- Check browser console for errors
- Verify database tables are created
- Check PHP error logs

## Author

**Course**: IT9a/L – Professional Track for IT 3
**Project**: Final Project - Web-Based Portfolio Management System
**Academic Year**: 2026

## License

This project is for educational purposes. Feel free to modify and use as needed.

## Support

For issues or questions, please refer to the project documentation or create an issue in the GitHub repository.

---

**Note**: This is a final project submission for an academic course. The code is provided as-is for educational purposes.
