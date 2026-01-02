<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $phone = htmlspecialchars($_POST["phone"]);
    $message = htmlspecialchars($_POST["message"]);

    $to = "your-email@example.com"; // Change this to your email
    $subject = "New Contact Form Submission";
    $body = "Name: $name\nEmail: $email\nPhone: $phone\n\nMessage:\n$message";
    $headers = "From: $email";

    if (mail($to, $subject, $body, $headers)) {
        $success = "Your message has been sent successfully!";
    } else {
        $error = "Failed to send message. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Jewelry Store</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Global Styles */
        body {
            font-family: "Poppins", sans-serif;
            margin: 0;
            padding: 0;
            background:rgb(219, 149, 239);
            color: #333;
        }

        /* Contact Section */
        .contact {
            padding: 50px 20px;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.9);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.1);
        }

        h2 {
            font-size: 28px;
            color: #d4af37; /* Gold Color */
            margin-bottom: 10px;
        }

        p {
            font-size: 16px;
            margin-bottom: 20px;
        }

        /* Contact Wrapper */
        .contact-wrapper {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        .contact-form {
            flex: 1;
            min-width: 50%;
            padding: 20px;
        }

        .contact-info {
            flex: 1;
            min-width: 40%;
            padding: 20px;
            text-align: left;
        }

        .contact-info h3 {
            font-size: 20px;
            color: #d4af37;
            margin-bottom: 10px;
        }

        /* Form Inputs */
        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 2px solid #ccc;
            border-radius: 5px;
            transition: 0.3s;
            font-size: 16px;
        }

        /* Hover Effect for Inputs */
        input:focus, textarea:focus {
            border-color: #d4af37;
            outline: none;
            box-shadow: 0px 5px 15px rgba(212, 175, 55, 0.3);
        }

        /* Submit Button */
        button {
            background: #d4af37;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
            transition: 0.3s;
        }

        /* Button Hover Effect */
        button:hover {
            background: #b39529;
            box-shadow: 0px 5px 15px rgba(212, 175, 55, 0.5);
        }

        /* Google Map */
        .map {
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
        }

        /* Success/Error Message */
        .message {
            padding: 10px;
            font-size: 16px;
            text-align: center;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .success {
            background: #d4f8d4;
            color: #2e7d32;
            border: 1px solid #2e7d32;
        }

        .error {
            background: #f8d4d4;
            color: #d32f2f;
            border: 1px solid #d32f2f;
        }

        /* Video Background */
        .video-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 70%;
            overflow: hidden;
            z-index: 1;
        }

        .video-background video {
            width: 100%;
            height: 70%;
            object-fit: cover;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .contact-wrapper {
                flex-direction: column;
                text-align: center;
            }

            .contact-info {
                text-align: center;
            }
        }
    </style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="video-background">
    <video autoplay muted loop>
        <source src="assets\images\jewelry1.jpg" type="image.jpg">
    </video>
</div>

<section class="contact">
    <div class="container">
        <h2>Contact Us</h2>
        <p>Have questions? We'd love to hear from you!</p>

        <!-- Success/Error Message -->
        <?php if (!empty($success)) echo "<p class='message success'>$success</p>"; ?>
        <?php if (!empty($error)) echo "<p class='message error'>$error</p>"; ?>

        <div class="contact-wrapper">
            <!-- Contact Form -->
            <form action="" method="POST" class="contact-form">
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>
                <input type="tel" name="phone" placeholder="Your Phone" required>
                <textarea name="message" placeholder="Your Message" required></textarea>
                <button type="submit">Send Message</button>
            </form>

            <!-- Contact Info -->
            <div class="contact-info">
                <h3>Get in Touch</h3>
                <p><strong>📍 Address:</strong> 123 Diamond Street, New York, NY</p>
                <p><strong>📞 Phone:</strong> +1 234 567 890</p>
                <p><strong>📧 Email:</strong> support@jewelrystore.com</p>

                <!-- Google Maps -->
                <div class="map">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.8354345093747!2d144.9556512153168!3d-37.8173137420145!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad642af0f11fd81%3A0xe4a4f9d1a3c49b89!2sDiamond%20Jewelry%20Store!5e0!3m2!1sen!2sus!4v1620320315467!5m2!1sen!2sus" 
                        width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
</body>
</html>