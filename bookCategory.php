<?php require('header.php');
$categoryId = '';
if (isset($_GET['id'])) {
    $categoryId = mysqli_real_escape_string($con, $_GET['id']);
}
$getProduct = getProduct($con, '', $categoryId);
$catRes = mysqli_query($con, "SELECT c.id, c.category, COUNT(b.id) as book_count FROM categories c JOIN books b ON b.category_id = c.id AND b.status=1 WHERE c.status=1 GROUP BY c.id, c.category ORDER BY c.category ASC");
$catArr = array();
while ($row = mysqli_fetch_assoc($catRes)) {
    $catArr[] = $row;
}
?>
<script>
    document.title = "Book Categories | Book Rental";
</script>
<style>
    /* Sidebar tweaks */
    #sidebar-nav .list-group-item {
        border-radius: 0.35rem;
        margin: .25rem 0;
        transition: transform .08s ease, box-shadow .08s ease;
    }

    #sidebar-nav .list-group-item:hover {
        transform: translateX(4px);
        box-shadow: 0 2px 8px rgba(0, 0, 0, .06);
    }

    #sidebar-nav .list-group-item.active {
        background: linear-gradient(90deg, #0d6efd, #6610f2);
        color: #fff;
        border: none;
    }

    #sidebar-nav .badge {
        min-width: 38px;
    }
</style>
<div class="container-fluid ">
    <div class="row py-3">
        <a href="#" data-bs-target="#sidebar" data-bs-toggle="collapse" class="fs-5 p-1 mt-2 text-decoration-none"><i
                class="fas fa-bars py-2 p-1"></i>Category Menu</a>
        <div class="col-auto px-0">
            <div id="sidebar" class=" collapse-horizontal">
                <div id="sidebar-nav" class="text-sm-start min-vh-100">
                    <h3 class="text-decoration-none text-dark px-2 fs-4  d-flex justify-content-center"
                        data-bs-parent="#sidebar"><span class="">Categories</span></h3>
                    <div class="list-group">
                        <?php foreach ($catArr as $list) {
                            $active = ($categoryId == $list['id']) ? 'active' : '';
                            ?>
                            <a href="bookCategory.php?id=<?php echo $list['id'] ?>"
                                class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?php echo $active; ?>">
                                <span><?php echo htmlspecialchars($list['category']); ?></span>
                                <span class="badge bg-primary rounded-pill"><?php echo $list['book_count']; ?></span>
                            </a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

        <main class=" ms-sm-auto col ps-md-2 pt-2 px-md-4">
            <?php
            if (count($getProduct) > 0) {
                ?>
                <div class="row gy-3 text-center d-flex justify-content-start flex-wrap ms-3">
                    <?php foreach ($getProduct as $list) { ?>
                        <div class="col-6 col-md-4 col-lg-3 ">
                            <div class="card border-dark mt-3 shadow-sm product">
                                <img id="card-img" alt="Book Image" src="<?php echo BOOK_IMAGE_SITE_PATH . $list['img'] ?>"
                                    class="card-img-top rounded" height="356rem" width="60rem" />
                                <div class="overlay">
                                    <a href="book.php?id=<?php echo $list['id'] ?>"
                                        class="btn-lg text-decoration-none rent-btn">
                                        Info</a>
                                </div>
                            </div>
                            <div id="bookCardName">
                                <a href="book.php?id=<?php echo $list['id'] ?>"
                                    class="card-text text-uppercase text-break fw-bold text-decoration-none">
                                    <?php echo $list['name'] ?>
                                </a>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } else {
                echo "No Book Found in this category";
            } ?>
        </main>
    </div>
</div>
<?php require('footer.php') ?>