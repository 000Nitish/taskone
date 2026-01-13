<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assingment task one</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; }
        .card { border: none; shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .btn-primary { background-color: #ff5722; border-color: #ff5722; } 
        .btn-primary:hover { background-color: #e64a19; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card p-4">
                <h3 class="text-center mb-4">Find Your Right Car</h3>
                
                <?php
                if (isset($_GET['status'])) {
                    if ($_GET['status'] == 'success') {
                        echo '<div class="alert alert-success">Thank you! Your inquiry has been submitted successfully.</div>';
                    } elseif ($_GET['status'] == 'error') {
                        $msg = isset($_GET['msg']) ? $_GET['msg'] : "Something went wrong.";
                        echo '<div class="alert alert-danger">Error: ' . htmlspecialchars($msg) . '</div>';
                    }
                }
                ?>

                <form action="submit.php" method="POST">
                    
                    <div class="mb-3">
                        <label class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Enter Name">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                        <input type="tel" name="phone" class="form-control" required placeholder="Enter Phone Number">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email ID <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required placeholder="name@example.com">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Enter your full address"></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label d-block">Select Car Type</label>
                        
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="options[]" value="Hatchback" id="hatchback">
                            <label class="form-check-label" for="hatchback">Hatchback</label>
                        </div>
                        
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="options[]" value="Sedan" id="sedan">
                            <label class="form-check-label" for="sedan">Sedan</label>
                        </div>
                        
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="options[]" value="SUV" id="suv">
                            <label class="form-check-label" for="suv">SUV</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Submit Inquiry</button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>