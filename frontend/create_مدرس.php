**create_مدرس.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/db.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    // Check for empty fields
    if (empty($name) || empty($email) || empty($phone) || empty($address)) {
        $error = 'Please fill in all fields.';
    } else {
        // Insert data into database
        $query = "INSERT INTO مدرس (name, email, phone, address) VALUES ('$name', '$email', '$phone', '$address')";
        $result = mysqli_query($conn, $query);

        if ($result) {
            // Redirect back to list_{mod_slug}.php
            header('Location: list_{mod_slug}.php');
            exit;
        } else {
            $error = 'Error inserting data.';
        }
    }
}

// Include header
require_once '../includes/header.php';

?>

<!-- Create a new مدرس record -->
<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-8">
    <div class="flex justify-center">
        <div class="w-full max-w-md p-6 m-4 bg-white rounded-lg shadow-md">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Create a new مدرس record</h2>
            <form id="create-form" method="POST" enctype="multipart/form-data">
                <div class="mb-4">
                    <label for="name" class="block text-sm font-bold text-slate-900 mb-2">Name:</label>
                    <input type="text" id="name" name="name" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-500 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter name">
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-sm font-bold text-slate-900 mb-2">Email:</label>
                    <input type="email" id="email" name="email" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-500 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter email">
                </div>
                <div class="mb-4">
                    <label for="phone" class="block text-sm font-bold text-slate-900 mb-2">Phone:</label>
                    <input type="tel" id="phone" name="phone" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-500 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter phone">
                </div>
                <div class="mb-4">
                    <label for="address" class="block text-sm font-bold text-slate-900 mb-2">Address:</label>
                    <textarea id="address" name="address" class="block w-full px-4 py-2 text-sm text-gray-700 placeholder-gray-500 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter address"></textarea>
                </div>
                <button type="submit" id="submit-btn" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Create</button>
            </form>
            <?php if (isset($error)) : ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 mt-4 rounded">
                    <?= $error ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Include footer -->
<?php require_once '../includes/footer.php'; ?>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/مدرس.php',
                data: $(this).serialize(),
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_{mod_slug}.php';
                    } else {
                        alert('Error creating record.');
                    }
                }
            });
        });
    });
</script>

Note: Replace `{mod_slug}` with the actual slug of the module. Also, make sure to update the `backend/مدرس.php` file to handle the form data and insert it into the database.