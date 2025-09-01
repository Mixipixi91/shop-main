<?php

function singleProduct($product)
{ ?>

    <div class="col d-flex justify-content-center">
        <div class="card text-center mb-3" style="width: 18rem;">
            <img class="card-img-top" src="<?php echo $product->imageURL ?>" />
            <div class="card-body">
                <a href="/products?id=<?php echo $product->id ?>">
                    <h5 class="card-title"><?php echo $product->title ?></h5>
                </a>
                <p class="card-text"><?php echo $product->description ?></p>
                <p><?php echo $product->price ?> kr</p>
                <a href="javascript:addToCart(<?php echo $product->id; ?>)" class="btn btn-dark add-to-cart">Add to
                    cart</a>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener('DOMContentLoaded', function () {
            gtag("event", "view_item", {
                currency: "SEK",
                value: "<?php echo $product->price ?>",
                items: [{
                    item_name: "<?php echo $product->title ?>",
                    item_id: "<?php echo $product->id ?>",
                    price: "<?php echo $product->price ?>",
                }]
            });
        });
    </script>

<?php } ?>