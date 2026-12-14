
<!-- =====================================
     Chef's Choice - Productkaart
     ===================================== -->

<article class="card">

    <!-- =====================================
         1. Productafbeelding
         ===================================== -->

    <a href="product.php?id=<?= (int) $product['id'] ?>">

        <img
            src="assets/images/<?= escape($product['image']) ?>"
            alt="Illustratie van <?= escape($product['name']) ?>"
        >

    </a>


    <!-- =====================================
         2. Productinformatie
         ===================================== -->

    <div class="card-body">

        <!-- Productcategorie -->
        <small>
            <?= escape($product['category']) ?>
        </small>


        <!-- Productnaam -->
        <h3>
            <?= escape($product['name']) ?>
        </h3>


        <!-- Productprijs -->
        <p>
            <?= price($product['price']) ?>
        </p>


        <!-- =====================================
             3. Link naar de productpagina
             ===================================== -->

        <a
            class="button outline"
            href="product.php?id=<?= (int) $product['id'] ?>"
        >
            Bekijk product
        </a>

    </div>

</article>
