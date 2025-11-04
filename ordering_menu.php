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
    $currentTime = date('h:i:s A');
    // Get today's date and format it
    $currentDate = date('Y-m-d'); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ordering Menu - T-Tap System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="main.css">
</head>
<body class="bg-light">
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
                        <a href="order_list.php" class="block px-4 py-2 hover:bg-gray-700 rounded-md transition duration-300">
                            View Orders
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <main class="flex-1 p-6">
            <h2 class="text-2xl font-semibold mb-4">Ordering Menu</h2>

            <div class="bg-white rounded-lg shadow-md p-4 mb-6">
                <ul class="flex space-x-4" id="category-list">
                    <li><a href="#" data-category="recommendations" class="category-link flex items-center">Recommendations <i class="fas fa-chevron-right ml-1"></i></a></li>
                    <li><a href="#" data-category="all" class="category-link flex items-center">All <i class="fas fa-chevron-right ml-1"></i></a></li>
                    <li><a href="#" data-category="category1" class="category-link flex items-center">Category 1 <i class="fas fa-chevron-right ml-1"></i></a></li>
                    <li><a href="#" data-category="category2" class="category-link flex items-center">Category 2 <i class="fas fa-chevron-right ml-1"></i></a></li>
                    <li><a href="#" data-category="category3" class="category-link flex items-center">Category 3 <i class="fas fa-chevron-right ml-1"></i></a></li>
                </ul>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6" id="product-list">
            </div>
            <div class="flex justify-center mt-6" id="pagination-container">
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 mt-8">
                <h3 class="text-xl font-semibold mb-4">Order Summary</h3>
                <table class="w-full">
                    <thead>
                        <tr>
                            <th class="text-left font-semibold">Item Name</th>
                            <th class="text-center font-semibold">Quantity</th>
                            <th class="text-right font-semibold">Price</th>
                            <th class="text-right font-semibold">Total</th>
                        </tr>
                    </thead>
                    <tbody id="order-summary-body">
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-right font-semibold py-2">Net Total:</td>
                            <td id="net-total" class="text-right font-semibold py-2">$0.00</td>
                        </tr>
                    </tfoot>
                </table>
                <div class="mt-6 flex justify-end">
                    <button id="cancel-order-button" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded mr-2">Cancel Order</button>
                    <button id="pay-button" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-6 rounded">Pay</button>
                </div>
            </div>

        </main>
    </div>

    <div id="add-ons-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Add Ons / Upgrades</h2>
                <span class="close-button">&times;</span>
            </div>
            <div class="modal-body">
                <ul>
                    <li>
                        <label for="size-select">Size:</label>
                        <select id="size-select">
                            <option value="regular">Regular</option>
                            <option value="medium">Medium (+ $1.00)</option>
                            <option value="large">Large (+ $2.00)</option>
                        </select>
                    </li>
                    <li>
                        <label for="extra-cheese">Extra Cheese:</label>
                        <input type="checkbox" id="extra-cheese">
                    </li>
                    <li>
                        <label for="extra-bacon">Extra Bacon:</label>
                        <input type="checkbox" id="extra-bacon">
                    </li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="cancel-button">Cancel</button>
                <button type="button" class="add-button">Add to Order</button>
            </div>
        </div>
    </div>

    <div id="payment-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Payment</h2>
                <span id="payment-close-button" class="close-button">&times;</span>
            </div>
            <div class="modal-body">
                <p>Total Amount: <span id="payment-total-amount"></span></p>
                <label for="payment-amount">Payment Amount:</label>
                <input type="number" id="payment-amount" min="0" step="0.01">
                <p id="change-amount" class="mt-2"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="cancel-button" id="payment-cancel-button">Cancel</button>
                <button type="button" class="add-button" id="confirm-payment-button">Confirm Payment</button>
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
        window.userRole = <?php echo json_encode($user_role); ?>;
        console.log("Current User ID in JavaScript:", window.currentUserId);
        console.log("Current User Role in JavaScript:", window.userRole);
    </script>
    <script src="./js/ordering_menu.js"></script>
</body>
</html>