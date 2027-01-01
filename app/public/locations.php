<?php
require __DIR__ . "/../classes/Database.php";
require __DIR__ . "/../classes/Location.php";

$database = new Database();
$connection = $database->get_connection();
$locations_query = "SELECT * FROM locations";

$location_prepare = $connection->prepare($locations_query);
$location_prepare->execute();
$locations = $location_prepare->fetchAll(PDO::FETCH_ASSOC);

$location_objects = [];
foreach ($locations as $row) {
    $location = new Location(
        $row['id'],
        $row['name'],
        $row['address'],
        $row['description']
    );
    $location_objects[] = $location;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    $description = trim($_POST['description']);

    if ($name === '') {
        $errors[] = 'Location name is required.';
    }

    if ($address === '') {
        $errors[] = 'Location address is required.';
    }

    if(empty($error)) {
        $insert_query = 'INSERT INTO locations (name,address,description) VALUES (:name,:address,:description)';
        $insert_statment = $connection -> prepare($insert_query);
        $insert_statment -> execute([
            'name' => $name,
            'address' => $address,
            'description' => $description
        ]);
        header('Location : location.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Locations | IoT Monitoring</title>

        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.24/dist/full.min.css" rel="stylesheet">
    </head>

    <body class="min-h-screen bg-base-200">

        <!-- Navigation -->
        <div class="navbar bg-base-100 shadow-sm px-6">

            <div class="flex-1">
                <a href="index.php" class="text-xl font-bold">
                    IoT Monitoring
                </a>
            </div>

            <div class="flex-none">
                <ul class="menu menu-horizontal px-1">
                    <li><a href="index.php">Dashboard</a></li>
                    <li><a class="active" href="locations.php">Locations</a></li>
                    <li><a href="#">Equipment</a></li>
                    <li><a href="#">Groups</a></li>
                </ul>
            </div>

        </div>


        <!-- Main Content -->
        <main class="max-w-7xl mx-auto p-6">

            <!-- Page Heading -->
            <div class="mb-8">

                <div class="breadcrumbs text-sm mb-3">
                    <ul>
                        <li><a href="index.php">Dashboard</a></li>
                        <li>Locations</li>
                    </ul>
                </div>

                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">

                    <div>
                        <h1 class="text-3xl font-bold">Locations</h1>

                        <p class="text-base-content/60 mt-2">
                            Manage your physical locations and their equipment.
                        </p>
                    </div>

                    <div class="badge badge-primary badge-lg">
                        <?php echo count($location_objects); ?> Locations
                    </div>

                </div>

            </div>


            <!-- Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">


                <!-- Add Location Form -->
                <div class="card bg-base-100 shadow-md h-fit">

                    <div class="card-body">

                        <h2 class="card-title mb-2">
                            Add a Location
                        </h2>

                        <p class="text-sm text-base-content/60">
                            Enter the information for a new location.
                        </p>

                        <div class="divider my-1"></div>

                        <?php
                        if (!empty($errors)) {
                        ?>

                            <div class="alert alert-error mb-4">

                                <ul>
                                    <?php
                                    foreach ($errors as $error) {
                                        echo '<li>' . htmlspecialchars($error) . '</li>';
                                    }
                                    ?>
                                </ul>

                            </div>

                        <?php
                        }
                        ?>

                        <form method="POST" action="" class="space-y-4">

                            <div class="form-control">

                                <label for="name" class="label">
                                    <span class="label-text font-medium">
                                        Location Name
                                    </span>
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    class="input input-bordered w-full"
                                    placeholder="Main Lab"
                                    required>

                            </div>


                            <div class="form-control">

                                <label for="address" class="label">
                                    <span class="label-text font-medium">
                                        Address
                                    </span>
                                </label>

                                <input
                                    type="text"
                                    name="address"
                                    id="address"
                                    class="input input-bordered w-full"
                                    placeholder="Enter address"
                                    required>

                            </div>


                            <div class="form-control">

                                <label for="description" class="label">
                                    <span class="label-text font-medium">
                                        Description
                                    </span>
                                </label>

                                <textarea
                                    name="description"
                                    id="description"
                                    class="textarea textarea-bordered w-full"
                                    placeholder="Enter description"
                                    rows="3"></textarea>

                            </div>


                            <button type="submit" class="btn btn-primary w-full">
                                + Add Location
                            </button>

                        </form>

                    </div>

                </div>


                <!-- Locations Table -->
                <div class="lg:col-span-2">

                    <div class="card bg-base-100 shadow-md">

                        <div class="card-body p-0">

                            <div class="p-6 pb-3">

                                <h2 class="card-title">
                                    All Locations
                                </h2>

                                <p class="text-sm text-base-content/60">
                                    Overview of your registered locations.
                                </p>

                            </div>

                            <div class="divider my-0"></div>

                            <div class="overflow-x-auto">

                                <table class="table">

                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Location</th>
                                            <th>Address</th>
                                            <th>Description</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php
                                        foreach ($location_objects as $location) {
                                        ?>

                                            <tr>

                                                <td>
                                                    <?php echo $location->get_id(); ?>
                                                </td>

                                                <td class="font-semibold">
                                                    <?php echo htmlspecialchars($location->get_name()); ?>
                                                </td>

                                                <td>
                                                    <?php echo htmlspecialchars($location->get_address()); ?>
                                                </td>

                                                <td>
                                                    <?php echo htmlspecialchars($location->get_description() ?? ''); ?>
                                                </td>

                                            </tr>

                                        <?php
                                        }
                                        ?>

                                    </tbody>

                                </table>

                                <?php
                                if (empty($location_objects)) {
                                ?>

                                    <div class="text-center py-10 text-base-content/60">
                                        No locations found.
                                    </div>

                                <?php
                                }
                                ?>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </main>

    </body>

    </html>
</body>

</html>