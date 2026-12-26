<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Our Journals</title>
<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: linear-gradient(to right, #eef2f3, #ffffff);
    }

    .title {
        text-align: center;
        padding: 20px;
        font-size: 28px;
        font-weight: bold;
        color: #333;
    }

    .gallery {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 20px;
    }

    .card {
        width: 100%;
        max-width: 500px; /* desktop size */
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }

    .card img {
        width: 100%;
        display: block;
    }

    /* 🔥 Mobile view BIG */
    @media (max-width: 600px) {
        .gallery {
            padding: 5px; /* gap thaggincham */
        }

        .card {
            max-width: 100%; /* full width */
            border-radius: 0; /* optional: full screen feel */
            margin-bottom: 10px;
        }
    }
</style>
</head>

<body>

<div class="title">Our Journals</div>

<div class="gallery">
    <div class="card">
        <img src="images/journal1.jpeg" alt="">
    </div>

    <!--<div class="card">-->
    <!--    <img src="images/journal2.jpg" alt="">-->
    <!--</div>-->

    <!--<div class="card">-->
    <!--    <img src="images/journal3.jpg" alt="">-->
    <!--</div>-->

    <!--<div class="card">-->
    <!--    <img src="images/journal4.jpg" alt="">-->
    </div>
</div>

</body>
</html>