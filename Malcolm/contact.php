<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/jpg" href="pic/malcolm.jpg">
</head>

<body>
    <?php include 'mynavbar1.php' ?>

    <section class="container mt-5">
        <h2>Contact Information</h2>
        <p>For inquiries and bookings, please contact us using the information below:</p>
        <ul>
            <li>Email: info@malcolmlismorephotography.com</li>
            <li>Phone: +44 34567890</li>
            <li>Address: 35 Main Street, Highland, Scotland</li>
        </ul>
        <h2>Contact Form</h2>
        <form action="submit_form.php" method="post">
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="message">Message:</label>
                <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </section>
    <?php include 'footer.php' ?>

</body>

</html>