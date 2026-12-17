<style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        #sidebar {
            width: 250px;
            height: 100%;
            background-color: #333;
            position: fixed;
            overflow: auto;
        }

        #main-content {
            margin-left: 250px;
            padding: 20px;
        }

        #sidebar a {
            padding: 15px;
            text-decoration: none;
            font-size: 18px;
            color: #818181;
            display: block;
        }

        #sidebar a:hover {
            background-color: #555;
            color: #fff;
        }

        #header {
            background-color: #0ff;
            padding: 20px;
            color: #fff;
        }

        h2 {
            color: #333;
        }
    </style>
<div id="sidebar">
        <div id="header">
            <h2>Admin Panel</h2>
        </div>
        <a href="dashboard.php">Dashboard</a>
        <a href="product.php">Product</a>
        <a href="order.php">Orders</a>
        <a href="userlist.php">User</a>
        <a href="category.php">Category</a>
        <a href="brand.php">Brand</a>
        <a href="slider.php">Slider</a>
        <a href="contact.php">Contact</a>
        <!-- Add more menu items as needed -->
</div>