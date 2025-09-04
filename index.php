<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Online Book Search System</title>
    <!-- links css bootstrap fonts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="fonts/all.css">
</head>

<body>
    <!-- start navbar -->
    <div class="container-background">
        <nav class="navbar">
            <a class="navbar-brand" href="index.html">DevBook Finder</a>
        </nav>
       
    </div>
    <!-- End navbar -->

    <!-- Star devbook intro -->
    <div class="container devbook">
        <div class="row">
            <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12"></div>
            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
                <div class="intro-devbook">
                    <h1> 🔹 Welcome to DevBook Finder</h1>
                    <p>your one-stop platform to explore and read books from any subject. Just search for a book, view details like title, author, and cover, and click “Read Book” to access the complete book (PDF/preview). Our system ensures a smooth and responsive experience across all devices.</p>
                </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 col-12"></div>
        </div>
    </div>

    <!-- End devbook intro -->


    <!-- Start search form -->
    <div class="container-fluid search">
        <h3>Find Your Favorite Development Books</h3>
        <div class="search-box text-center">
            <form method="post" action="">
                <div class="form-group mb-3">
                    <input type="search" class="form-control" name="query" placeholder="Search books on any language"
                        required autocomplete="off">
                </div>
                <button type="submit" class="btn ">Submit</button>
            </form>
        </div>
    </div>
    <!-- End search form -->


    <!--Start fetching data with api -->
<?php
include './connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['query'])) {
    $search = urlencode($_POST['query']);
    $apiURL = "https://www.googleapis.com/books/v1/volumes?q=$search";

    $response = file_get_contents($apiURL);
    $data = json_decode($response, true);

    if (isset($data['items'])) {
        echo "<h3 class='mt-4 mb-3 fetchapi-heading'>Search Results for '<span>" . htmlspecialchars($_POST['query']) . "</span>'</h3>";

        echo "<div class='container'><div class='row justify-content-center'>";
        foreach ($data['items'] as $book) {
            $title = $book['volumeInfo']['title'] ?? 'No Title';
            $author = $book['volumeInfo']['authors'][0] ?? 'Unknown';
            $thumbnail = $book['volumeInfo']['imageLinks']['thumbnail'] ?? '';
            $readLink = $book['volumeInfo']['previewLink'] ?? '#';

            // Show card with form instead of direct link
            echo "
            <div class='col-md-4 col-sm-6 col-12 mb-4 d-flex justify-content-center'>
                <div class='card book-card'>
                    <img src='$thumbnail' class='card-img-top' alt='Thumbnail'>
                    <div class='card-body'>
                        <h5 class='card-title'>" . htmlspecialchars($title) . "</h5>
                        <p class='card-text'>Author: " . htmlspecialchars($author) . "</p>

                        <form method='post' action='save_book.php' target='_blank'>
                            <input type='hidden' name='title' value='" . htmlspecialchars($title, ENT_QUOTES) . "'>
                            <input type='hidden' name='author' value='" . htmlspecialchars($author, ENT_QUOTES) . "'>
                            <input type='hidden' name='thumbnail' value='" . htmlspecialchars($thumbnail, ENT_QUOTES) . "'>
                            <input type='hidden' name='link' value='" . htmlspecialchars($readLink, ENT_QUOTES) . "'>
                            <button type='submit' class='btn btn-primary'>Read Book</button>
                        </form>
                    </div>
                </div>
            </div>";
        }
        echo "</div></div>";
    } else {
        echo "<p>No books found for '$search'.</p>";
    }
}
?>

    <!-- End fetching data with api -->


    <!-- Footer Start -->
    <div class="container-background mt-5">
        <footer class="bg-body-tertiary text-center text-lg-start">
            <!-- Copyright -->
            <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
                © 2025 Copyright:
                <a class="text-body text-dark" href="">DevBook Finder</a>
            </div>
            <!-- Copyright -->
        </footer>
    </div>
    <!-- Footer End -->



    <!-- js link -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
        integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
        integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
        integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl"
        crossorigin="anonymous"></script>

</body>

</html>