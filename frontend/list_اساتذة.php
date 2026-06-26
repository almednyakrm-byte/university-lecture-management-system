**list_اساتذة.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اساتذة</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .header {
            background-color: #1f2937;
            color: #ffffff;
            padding: 1rem;
            text-align: center;
        }
        .header a {
            color: #ffffff;
            text-decoration: none;
        }
        .header a:hover {
            color: #ffffff;
            text-decoration: underline;
        }
        .table {
            border-collapse: collapse;
            width: 100%;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 1rem;
            text-align: left;
        }
        .table th {
            background-color: #1f2937;
            color: #ffffff;
        }
        .search-bar {
            padding: 1rem;
            background-color: #f7f7f7;
            border: 1px solid #ddd;
            border-radius: 0.5rem;
        }
        .search-bar input[type="search"] {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
            font-size: 1rem;
        }
        .search-bar input[type="search"]:focus {
            outline: none;
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="index.php">Back to Index</a>
        <span class="text-indigo-500">Welcome, <?php echo $_SESSION['username']; ?></span>
        <a href="logout.php" class="text-indigo-500">Logout</a>
    </div>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl text-slate-900 mb-4">اساتذة</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_اساتذة.php'">Add New Item</button>
        <div class="search-bar">
            <input type="search" id="search-input" placeholder="Search...">
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">Search</button>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>اسم</th>
                    <th>عنوان</th>
                    <th>تليفون</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody id="records-table">
                <?php
                // Fetch records from backend
                $records = fetchRecords();
                foreach ($records as $record) {
                    ?>
                    <tr>
                        <td><?php echo $record['اسم']; ?></td>
                        <td><?php echo $record['عنوان']; ?></td>
                        <td><?php echo $record['تليفون']; ?></td>
                        <td>
                            <a href="edit_اساتذة.php?id=<?php echo $record['id']; ?>" class="text-indigo-500">Edit</a>
                            <button class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(<?php echo $record['id']; ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        function searchRecords() {
            const searchInput = document.getElementById('search-input').value;
            fetchRecords(searchInput);
        }

        function fetchRecords(searchQuery = '') {
            const url = '../backend/اساتذة.php';
            const params = new URLSearchParams({
                search: searchQuery,
            });
            const response = fetch(`${url}?${params.toString()}`);
            return response.json();
        }

        function deleteRecord(id) {
            if (confirm('Are you sure you want to delete this record?')) {
                fetch(`../backend/اساتذة.php?delete&id=${id}`, {
                    method: 'DELETE',
                })
                .then(() => {
                    fetchRecords();
                })
                .catch((error) => {
                    console.error(error);
                });
            }
        }
    </script>
</body>
</html>

<?php
function fetchRecords() {
    $url = '../backend/اساتذة.php';
    $response = file_get_contents($url);
    return json_decode($response, true);
}
?>


**backend/اساتذة.php**

<?php
// Fetch records from database
$records = array(
    array(
        'id' => 1,
        'اسم' => 'اسم 1',
        'عنوان' => 'عنوان 1',
        'تليفون' => 'تليفون 1',
    ),
    array(
        'id' => 2,
        'اسم' => 'اسم 2',
        'عنوان' => 'عنوان 2',
        'تليفون' => 'تليفون 2',
    ),
    // Add more records here...
);

// Search query
$searchQuery = $_GET['search'] ?? '';

// Filter records based on search query
$filteredRecords = array_filter($records, function ($record) use ($searchQuery) {
    return strpos($record['اسم'], $searchQuery) !== false || strpos($record['عنوان'], $searchQuery) !== false || strpos($record['تليفون'], $searchQuery) !== false;
});

// Output records in JSON format
header('Content-Type: application/json');
echo json_encode($filteredRecords);

// Delete record
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    // Delete record from database
    // ...
    echo 'Record deleted successfully!';
}
?>