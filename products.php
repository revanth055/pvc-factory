<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - PVC Pipes Factory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">PVC Factory</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link active" href="products.php">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="franchise.php">Franchise</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin/index.php">Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="py-5">
        <div class="container">
            <h1 class="text-center mb-5">Our Products</h1>
            
            <!-- PVC Pipes -->
            <section id="order-pvc" class="mb-5">
                <h2>PVC Pipes</h2>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Size</th>
                                <th>Price (per meter)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><img src="https://via.placeholder.com/100x100/28a745/fff?text=PVC" alt="PVC" class="img-thumbnail"></td>
                                <td>1/2 inch</td>
                                <td>Rs 50</td>
                            </tr>
                            <tr>
                                <td><img src="https://via.placeholder.com/100x100/28a745/fff?text=PVC" alt="PVC" class="img-thumbnail"></td>
                                <td>1 inch</td>
                                <td>Rs 80</td>
                            </tr>
                            <tr>
                                <td><img src="https://via.placeholder.com/100x100/28a745/fff?text=PVC" alt="PVC" class="img-thumbnail"></td>
                                <td>2 inch</td>
                                <td>Rs 150</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <form method="POST" action="process_order.php" class="mt-4">
                    <input type="hidden" name="product" value="PVC Pipes">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Phone</label>
                            <input type="tel" name="phone" class="form-control" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label>Size</label>
                            <input type="text" name="size" class="form-control" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label>Qty (m)</label>
                            <input type="number" name="quantity" class="form-control" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label>Location</label>
                            <input type="text" name="location" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success btn-lg">Order PVC Pipes</button>
                </form>
            </section>

            <!-- CPVC Pipes -->
            <section id="order-cpvc" class="mb-5">
                <h2>CPVC Pipes</h2>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Size</th>
                                <th>Price (per meter)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><img src="https://via.placeholder.com/100x100/ff6b35/fff?text=CPVC" alt="CPVC" class="img-thumbnail"></td>
                                <td>1/2 inch</td>
                                <td>Rs 70</td>
                            </tr>
                            <tr>
                                <td><img src="https://via.placeholder.com/100x100/ff6b35/fff?text=CPVC" alt="CPVC" class="img-thumbnail"></td>
                                <td>1 inch</td>
                                <td>Rs 110</td>
                            </tr>
                            <tr>
                                <td><img src="https://via.placeholder.com/100x100/ff6b35/fff?text=CPVC" alt="CPVC" class="img-thumbnail"></td>
                                <td>2 inch</td>
                                <td>Rs 200</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <form method="POST" action="process_order.php" class="mt-4">
                    <input type="hidden" name="product" value="CPVC Pipes">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Phone</label>
                            <input type="tel" name="phone" class="form-control" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label>Size</label>
                            <input type="text" name="size" class="form-control" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label>Qty (m)</label>
                            <input type="number" name="quantity" class="form-control" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label>Location</label>
                            <input type="text" name="location" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success btn-lg">Order CPVC Pipes</button>
                </form>
            </section>

            <!-- Fittings -->
            <section id="order-fittings">
                <h2>Fittings</h2>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Type</th>
                                <th>Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><img src="https://via.placeholder.com/100x100/007bff/fff?text=Fitting" alt="Fitting" class="img-thumbnail"></td>
                                <td>Elbow 1 inch</td>
                                <td>Rs 20</td>
                            </tr>
                            <tr>
                                <td><img src="https://via.placeholder.com/100x100/007bff/fff?text=Fitting" alt="Fitting" class="img-thumbnail"></td>
                                <td>Tee 1 inch</td>
                                <td>Rs 25</td>
                            </tr>
                            <tr>
                                <td><img src="https://via.placeholder.com/100x100/007bff/fff?text=Fitting" alt="Fitting" class="img-thumbnail"></td>
                                <td>Coupling 1 inch</td>
                                <td>Rs 15</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <form method="POST" action="process_order.php" class="mt-4">
                    <input type="hidden" name="product" value="Fittings">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label>Phone</label>
                            <input type="tel" name="phone" class="form-control" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label>Type</label>
                            <input type="text" name="size" class="form-control" placeholder="e.g. Elbow" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label>Qty</label>
                            <input type="number" name="quantity" class="form-control" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label>Location</label>
                            <input type="text" name="location" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success btn-lg">Order Fittings</button>
                </form>
            </section>
        </div>
    </section>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p>&copy; 2024 PVC Pipes Factory, Rajahmundry. Serving Andhra Pradesh.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
