<?php include 'layout/header.php' ?>
<div class="productlist">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h3 class="text-center pt-3">User List</h3>
                <table class="table" border="1">
                    <thead>
                        <tr>
                            <th scope="col">Product ID</th>
                            <th scope="col">Product Name</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">TotalPrice</th>
                            <th scope="col">Customer Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Address</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">1</th>
                            <td>productname</td>
                            <td>Quantity</td>
                            <td>brandname</td>
                            <td>totalprice</td>
                            <td>Customer Name</td>
                            <td>Address</td>
                            <td><a href="#" class="mx-2"><i class="fa-solid fa-pen"></i></a><a href="#" class="mx-2"><i class="fa-regular fa-trash-can"></i></a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php include 'layout/footer.php' ?>