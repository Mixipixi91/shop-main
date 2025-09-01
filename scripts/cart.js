function addToCart(productId){

    gtag("event", "add_to_cart", {
        "currency": "SEK",
        "value": "<?php echo $product->price ?>",
        "items": [{
            "item_id": productId,
            "item_name": "<?php echo $product->title ?>",
        }]
    });


fetch(`/api/addToCart?productId=${productId}`, {
    method: 'GET',
    headers: {
        'Content-Type': 'application.json'
    }
}).then(response => {
    if(response.ok){
        return response.json();
    } else {
        throw new Error('Network response was not ok');
    }
}).then(data => {
    console.log('Product added to cart:', data);
    document.getElementById('cartCount').innerText = data.cartCount
}).catch(error => {
    console.error('There was a problem with the fetch operator:', error);
})

}