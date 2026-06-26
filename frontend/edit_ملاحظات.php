**edit_ملاحظات.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get record ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$record = json_decode(file_get_contents('../backend/ملاحظات.php?id=' . $id), true);

// Check if record exists
if (empty($record)) {
    echo 'Record not found.';
    exit;
}

// Set page title and mod slug
$page_title = 'تعديل ملاحظات';
$mod_slug = 'ملاحظات';

// Include header and navigation
include 'header.php';
include 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-8">
    <h1 class="text-3xl font-bold text-slate-900 mb-4"><?= $page_title ?></h1>

    <form id="edit-record-form" class="bg-white rounded-lg shadow-md p-4">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label for="title" class="block text-sm font-medium text-slate-900">العنوان</label>
                <input type="text" id="title" name="title" class="block w-full p-2 mt-1 text-sm text-slate-900 bg-white rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" value="<?= $record['title'] ?>">
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-slate-900">الوصف</label>
                <textarea id="description" name="description" class="block w-full p-2 mt-1 text-sm text-slate-900 bg-white rounded-lg border border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" rows="4"><?= $record['description'] ?></textarea>
            </div>
        </div>

        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">حفظ</button>
    </form>
</div>

<script>
    // Fetch existing record details via GET
    fetch('../backend/ملاحظات.php?id=' + <?= $id ?>)
        .then(response => response.json())
        .then(data => {
            document.getElementById('title').value = data.title;
            document.getElementById('description').value = data.description;
        })
        .catch(error => console.error(error));

    // Handle form submission
    document.getElementById('edit-record-form').addEventListener('submit', event => {
        event.preventDefault();

        // Send AJAX PUT request
        fetch('../backend/ملاحظات.php', {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                id: <?= $id ?>,
                title: document.getElementById('title').value,
                description: document.getElementById('description').value
            })
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Redirect to list page
                    window.location.href = 'list_' + <?= $mod_slug ?> + '.php';
                } else {
                    console.error(data.error);
                }
            })
            .catch(error => console.error(error));
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**backend/ملاحظات.php**

<?php
// Check if record ID is set
if (!isset($_GET['id'])) {
    echo json_encode(array('error' => 'Record ID not set.'));
    exit;
}

// Get record ID
$id = $_GET['id'];

// Check if record exists
$record = get_record($id);

if (empty($record)) {
    echo json_encode(array('error' => 'Record not found.'));
    exit;
}

// Update record
update_record($id, $_POST);

// Output updated record
echo json_encode($record);

function get_record($id) {
    // Database query to get record
    // ...
}

function update_record($id, $data) {
    // Database query to update record
    // ...
}
?>