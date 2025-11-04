<?php
    require_once './php/session.php';
    // Check if the user is logged in
    if (!isLoggedIn()) {
        header('Location: login.html');
        exit;
    }

    $user_role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
    $allowed_roles_for_page = ['admin', 'cashier', 'owner'];
    if (!in_array($user_role, $allowed_roles_for_page)) {
        header('HTTP/1.1 403 Forbidden');
        echo "Unauthorized access to this page.";
        exit;
    }
    $current_user_id = null;
    if (isLoggedIn() && isset($_SESSION['user_id'])) {
        $current_user_id = $_SESSION['user_id'];
    }
    $firstName = null;
    $lastName = null;
    if (isLoggedIn() && isset($_SESSION['first_name']) && isset($_SESSION['last_name'])) {
        $firstName = $_SESSION['first_name'];
        $lastName = $_SESSION['last_name'];
    }

    date_default_timezone_set('Asia/Manila');
    // Get the current time and format it
    $currentTime = date('h:i:s A'); // e.g., 06:52:30 PM
    // Get today's date and format it
    $currentDate = date('Y-m-d');   // e.g., 2025-04-30
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order List</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="orders.css">
</head>
    <body class="bg-light" data-user-role="<?php echo htmlspecialchars($user_role); ?>">
    <div class="flex h-screen">
        <div class="w-64 bg-gray-800 text-white p-4">
            <div class="mt-4">
                <h1 class="text-2xl font-semibold mb-6 text-white">T-Tap System</h1>
                <?php if ($firstName && $lastName): ?>
                    <p class="text-sm text-gray-300 mb-4">Welcome, <?php echo htmlspecialchars($firstName) . ' ' . htmlspecialchars($lastName); ?></p>
                <?php else: ?>
                    <p class="text-sm text-gray-300 mb-4">Not logged in</p>
                <?php endif; ?>
                <p class="text-sm text-gray-300 mb-2">Time: <span id="current-time"></span></p>
                <p class="text-sm text-gray-300 mb-4">Date Today: <?php echo $currentDate; ?></p>
                <ul class="space-y-2">
                    <li>
                        <a href="login.html" class="block px-4 py-2 hover:bg-gray-700 rounded-md transition duration-300">
                            Sign Out
                        </a>
                    </li>
                    <li>
                        <a href="ordering_menu.php" class="block px-4 py-2 hover:bg-gray-700 rounded-md transition duration-300">
                            Create an Order
                        </a>
                    </li>
                    </ul>
            </div>
        </div>

        <main class="flex-1 p-6">
            <h2 class="text-2xl font-semibold mb-4">Order List</h2>
            <div class="bg-white rounded-lg shadow-md p-6 mb-4">
                <div class="flex flex-wrap gap-4 items-end">
                    <div class="flex items-center gap-2">
                        <label for="status-filter" class="text-sm font-medium text-gray-700">Filter by Status:</label>
                        <select id="status-filter" class="border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:border-blue-500 sm:text-sm">
                            <option value="">All Statuses</option>
                            <option value="preparing">Preparing</option>
                            <option value="ready">Ready</option>
                            <option value="complete">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <label for="start-date" class="text-sm font-medium text-gray-700">Date Range:</label>
                        <input type="date" id="start-date" class="border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:border-blue-500 sm:text-sm">
                        <span class="text-gray-500">to</span>
                        <input type="date" id="end-date" class="border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:border-blue-500 sm:text-sm">
                    </div>

                    <div class="flex items-center gap-2">
                        <label for="search-bar" class="text-sm font-medium text-gray-700">Search:</label>
                        <input type="text" id="search-bar" placeholder="Search orders..." class="border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:border-blue-500 sm:text-sm">
                    </div>
                    <button id="apply-filter-button" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md shadow-md focus:outline-none focus:shadow-outline sm:text-sm">
                        Apply Filters
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md overflow-x-auto">
                <table class="min-w-full leading-normal">
                    <thead>
                        <tr>
                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Order ID
                            </th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Date
                            </th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Items
                            </th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Total Items
                            </th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Total Amount
                            </th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody id="order-table-body">
                        </tbody>
                </table>
            </div>
        </main>
    </div>

    <div id="changeStatusModal" class="fixed z-10 inset-0 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                        Change Order Status
                    </h3>
                    <div class="mt-2">
                        <p>Order ID: <strong id="modalOrderId"></strong></p>
                        <label for="modalNewStatus" class="block text-sm font-medium text-gray-700">
                            New Status:
                        </label>
                        <select id="modalNewStatus" class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            </select>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button id="updateOrderStatus" type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Update
                    </button>
                    <button id="cancelOrderStatus" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateTime() {
            const now = new Date();
            const hours = now.getHours();
            const minutes = now.getMinutes();
            const seconds = now.getSeconds();
            const ampm = hours >= 12 ? 'PM' : 'AM';
            const formattedHours = hours % 12 === 0 ? 12 : hours % 12; // Handle 12 AM/PM

            const timeString = `${formattedHours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')} ${ampm}`;
            document.getElementById('current-time').textContent = timeString;
        }
        // Update the time every second and updates the panel
        setInterval(updateTime, 1000);
        updateTime();
    </script>
    <script>
        window.currentUserId = <?php echo json_encode($current_user_id); ?>;
        window.userRole = <?php echo json_encode($user_role); ?>; // Pass user role to JavaScript
        console.log("Current User ID in JavaScript:", window.currentUserId);
        console.log("Current User Role in JavaScript:", window.userRole);
    </script>
    <script src="./js/orders.js"></script>
</body>
</html>