<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Franchise - PVC Pipes Factory</title>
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
                    <li class="nav-item"><a class="nav-link" href="products.php">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link active" href="franchise.php">Franchise</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin/index.php">Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="py-5 bg-light">
        <div class="container">
            <h1 class="text-center mb-5">Become a Distributor/Dealer</h1>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow">
                        <div class="card-body">
                            <?php if (isset($_GET['success'])): ?>
                                <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
                            <?php endif; ?>
                            <form method="POST" action="process_franchise.php">
                                <div class="mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Business Experience</label>
                                    <textarea name="experience" class="form-control" rows="4" placeholder="Describe your experience..." required></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Investment Capacity</label>
                                    <input type="text" name="investment" class="form-control" placeholder="e.g. 5-10 Lakhs" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Location (AP District)</label>
                                    <input type="text" name="location" class="form-control" required>
                                </div>
                                <button type="submit" class="btn btn-primary btn-lg w-100">Apply for Franchise</button>
                            </form>
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        <h5>Benefits:</h5>
                        <ul class="list-unstyled">
                            <li>✓ Exclusive dealership</li>
                            <li>✓ Direct factory supply</li>
                            <li>✓ Low investment</li>
                            <li>✓ Marketing support</li>
                        </ul>
                    </div>
                </div>
            </div>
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
