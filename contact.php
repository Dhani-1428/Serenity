<?php
// contact.php - Handle contact form submissions

// Set content type
header('Content-Type: text/html; charset=UTF-8');

// Enable error reporting for development (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Sanitize and validate input
    $name = isset($_POST['name']) ? trim(htmlspecialchars($_POST['name'])) : '';
    $email = isset($_POST['email']) ? trim(htmlspecialchars($_POST['email'])) : '';
    $message = isset($_POST['message']) ? trim(htmlspecialchars($_POST['message'])) : '';
    
    // Validation
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Name is required.';
    }
    
    if (empty($email)) {
        $errors[] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    
    if (empty($message)) {
        $errors[] = 'Message is required.';
    }
    
    // If no errors, process the form
    if (empty($errors)) {
        
        // Email configuration
        $to = 'hello@serenity.com'; // Change this to your email
        $subject = 'New Contact Form Submission from ' . $name;
        
        // Email body
        $email_body = "
        New contact form submission from your website:
        
        Name: {$name}
        Email: {$email}
        
        Message:
        {$message}
        
        ---
        This email was sent from the contact form on your website.
        ";
        
        // Email headers
        $headers = [
            'From: ' . $email,
            'Reply-To: ' . $email,
            'X-Mailer: PHP/' . phpversion(),
            'Content-Type: text/plain; charset=UTF-8'
        ];
        
        // Send email
        if (mail($to, $subject, $email_body, implode("\r\n", $headers))) {
            $success_message = 'Thank you for your message! We\'ll get back to you soon.';
            
            // Optional: Save to database
            // saveToDatabase($name, $email, $message);
            
            // Optional: Send auto-reply to user
            sendAutoReply($email, $name);
            
        } else {
            $error_message = 'Sorry, there was an error sending your message. Please try again.';
        }
        
    } else {
        $error_message = implode('<br>', $errors);
    }
}

// Function to send auto-reply (optional)
function sendAutoReply($user_email, $user_name) {
    $subject = 'Thank you for contacting Serenity';
    $message = "
    Dear {$user_name},
    
    Thank you for reaching out to us! We have received your message and will get back to you within 24 hours.
    
    Best regards,
    The Serenity Team
    ";
    
    $headers = [
        'From: hello@serenity.com',
        'Reply-To: hello@serenity.com',
        'Content-Type: text/plain; charset=UTF-8'
    ];
    
    mail($user_email, $subject, $message, implode("\r\n", $headers));
}

// Function to save to database (optional)
function saveToDatabase($name, $email, $message) {
    try {
        // Database configuration
        $host = 'localhost';
        $dbname = 'your_database';
        $username = 'your_username';
        $password = 'your_password';
        
        $pdo = new PDO("mysql:host={$host};dbname={$dbname}", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Insert query
        $stmt = $pdo->prepare("INSERT INTO contact_submissions (name, email, message, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$name, $email, $message]);
        
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
    }
}

// If accessed directly, redirect to home page
if (!isset($_POST['name'])) {
    header('Location: index.html');
    exit;
}

// Return JSON response for AJAX requests
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    header('Content-Type: application/json');
    
    if (isset($success_message)) {
        echo json_encode(['success' => true, 'message' => $success_message]);
    } else {
        echo json_encode(['success' => false, 'message' => $error_message]);
    }
    exit;
}

// For regular form submissions, redirect back with message
if (isset($success_message)) {
    header('Location: index.html?message=success');
} else {
    header('Location: index.html?message=error');
}
exit;
?>