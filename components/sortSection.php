<?php
function sortSection()
{
    ?>
    <div class="col d-flex justify-content-center my-1">
        <div class="btn-group" role="group" aria-label="Basic example">
            <a href="?sortCol=title&sortOrder=asc"><button type="button" class="btn btn-secondary">Title
                    asc</button></a>
            <a href="?sortCol=title&sortOrder=desc"><button type="button" class="btn btn-secondary">Title
                    desc</button></a>
            <a href="?sortCol=price&sortOrder=asc"><button type="button" class="btn btn-secondary">Price
                    asc</button></a>
            <a href="?sortCol=price&sortOrder=desc"><button type="button" class="btn btn-secondary">Price
                    desc</button></a>
        </div>
    </div>

<?php } ?>