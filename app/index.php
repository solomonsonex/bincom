<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Home - INEC 2011 Election Results</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
        }

        .card {
            border: 1px solid #ddd;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 6px;
            background: #f9f9f9;
            transition: .5s;
            min-height: 300px;



            &:hover {
                transform: scale(1.05);
            }
        }
        .card-body{
             align-items: center!important;
            justify-content: center!important;
            display: flex;
            flex-direction: column;
            text-align: center;
        }
    </style>
</head>

<body>
    <main>
        <div class="container my-4 text-center">
            <h1>INEC 2011 Election Results (Delta State)</h1>
            <p>Select an option below to view or manage polling unit election data:</p>
        </div>

        <section class='container my-5 shadow row mx-auto py-4'>
            
            <div class="col-6 col-md-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h3>Question 1: Individual Polling Unit Result</h3>
                        <a href="q1.php" class="btn btn-primary">View Polling Unit Results</a>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h3>Question 2: Summed LGA Total Results</h3>
                        <a href="q2.php" class="btn btn-primary">View LGA Totals</a>
                    </div>
                </div>
            </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card shadow">
                    <div class="card-body">

                        <h3>Question 2: Summed LGA Total Results</h3>
                        <a href="lga_results.php" class="btn btn-primary">View LGA Totals</a>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>

</html>