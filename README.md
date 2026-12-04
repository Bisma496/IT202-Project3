# Assignment 5 - Simple Chat Application

## Setup
1. Run database.sql in your assigned MySQL database (phpMyAdmin SQL tab or MySQL command line).
2. Edit config.php on the server with your actual database host, database name, username and password. The host shown is a placeholder to verify against NJIT instructions.
3. Upload index.php, chat.php, db.php, config.php, script.js and style.css to public_html/assignment5 using Cyberduck. Do not upload actual database credentials to GitHub or Canvas. Keep the placeholder version of config.php in the submitted source.
4. Open https://web.njit.edu/~bt336/assignment5/ (verify this URL after uploading).

## Testing
Open the page in two browser windows. Use joe / joe123 in one and moe / moe123 in the other. In each window enter the other user's name and click Listen. Type a message; it should appear in the other window automatically. Try an incorrect password and an unknown listener name. The table stores the latest message per user, not message history. Demo messages are visible to anyone who can access the application; do not use personal information.

## Submission
Upload the source files (including database.sql and placeholder config.php) and verified live URL to Canvas and GitHub. Add the verified live URL to this README before submitting.
