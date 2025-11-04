<?php
/**
 * Error Page
 *
 * Displays a user-friendly error message when an unexpected error occurs,
 * such as when the system is unable to determine the correct page to redirect to.
 */

// Set the HTTP status code (optional, but recommended)
http_response_code(500); // Internal Server Error
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
      body {
        background-color: #f1efec; /* Consistent with your CSS */
        font-family: 'Inter', sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
        padding: 20px; /* Add padding to body for small screens */
        box-sizing: border-box; /* Include padding in body's total width/height */
      }

      .container {
        background-color: #fff;
        padding: 2rem; /* Increased padding for better spacing */
        border-radius: 0.5rem; /* Use rem for consistent scaling */
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        text-align: center;
        max-width: 90%; /* Responsive width */
        width: 400px; /* Max width to prevent it from getting too large on big screens */
        box-sizing: border-box;
      }

      h1 {
        color: #123458; /* Primary color from your CSS */
        margin-bottom: 1rem; /* Use rem for spacing */
        font-size: 2rem; /* Larger font size for heading */
      }

      p {
        color: #4b5563; /* Text color from your CSS */
        margin-bottom: 1.5rem; /* Increased margin for paragraph */
        font-size: 1rem;
        line-height: 1.5; /* Improved line height for readability */
      }

      a {
        color: #3b82f6; /* Blue 500 from your CSS */
        text-decoration: none;
        font-weight: 600;
        transition: color 0.2s ease; /* Smooth transition */
      }

      a:hover {
        color: #2563eb; /* Blue 600 from your CSS */
      }

      .error-message {
        background-color: #fee2e2; /* Red 100 from your CSS */
        color: #991b1b; /* Red 700 from your CSS */
        padding: 1rem;
        margin-bottom: 1.5rem;
        border-radius: 0.375rem; /* Consistent border-radius */
        border: 1px solid #fecaca; /* Light red border */
        font-size: 1rem;
        line-height: 1.5;
      }

      .home-button {
        background-color: #123458; /* Primary color */
        color: #f1efec; /* Primary light */
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 0.375rem;
        cursor: pointer;
        font-size: 1rem;
        transition: background-color 0.3s ease;
        display: inline-block; /* Make it behave like a link, but style like a button */
        text-decoration: none;
        margin-top: 0.5rem;
      }

      .home-button:hover {
        background-color: #c6b6a7; /* Secondary color */
      }
    </style>
</head>
<body>
    <div class="container">
        <div class="error-message">
            <h1>Error</h1>
            <p>An unexpected error occurred.  The system was unable to determine the correct page to redirect to.</p>
        </div>
        <p>Please Contact any Administrator for Help!</p>
        <a href="login.html" class="home-button">Go Back</a>
    </div>
</body>
</html>
