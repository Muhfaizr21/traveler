<body>
<?php
if (isset($_GET['p'])) {
    $p = $_GET['p'];
} else {
    $p = "";
}
?>
    <div class="gtco-loader"></div>

    <div id="page">
        <!-- <div class="page-inner"> -->
        <nav class="gtco-nav" role="navigation">
            <div class="gtco-container">
                <div class="row">
                    <div class="col-sm-4 col-xs-12">
                        <div id="gtco-logo"><a href="index.html">Traveler <em>.</em></a></div>
                    </div>
                    <div class="col-xs-8 text-right menu-1">
                        <ul>
                            <li class="nav-item <?php if ($p == 'home' || $p == '') echo "active" ?>"><a href="?p=home">Home</a></li>
                            <li class="nav-item <?php if ($p == 'kuliner') echo "active" ?>"><a href="?p=kuliner">Kuliner</a></li>
                            <li class="nav-item <?php if ($p == 'hotel') echo "active" ?>"><a href="?p=hotel">Hotel</a></li>
                            <li class="nav-item <?php if ($p == 'hospital') echo "active" ?>"><a href="?p=hospital">Rumah Sakit</a></li>
                            <li class="nav-item <?php if ($p == 'destination') echo "active" ?>"><a href="?p=destination">Wisata</a></li>
                            <li class="nav-item <?php if ($p == 'pricing') echo "active" ?>"><a href="?p=pricing">Pricing</a></li>
                            <li class="nav-item <?php if ($p == 'contact') echo "active" ?>"><a href="?p=contact">Contact</a></li>
                        </ul>
                    </div>
                </div>

            </div>
        </nav>