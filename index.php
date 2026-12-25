<?php include_once("function/config.php");
include_once("database/db.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>home</title>

</head>

<body>
    <?php include_once("function/hadder.php") ?>

    <div class="flex  w_full px-[10%] py-5 ">
        <div class="w-3/12">
            <div class="flex flex-col">
                <h2 class="bg-red-100 px-3 py-2 rounded  w-full text-center">All Category</h2>
                <?php
                $category = calling_data($connect, "category");
                foreach ($category as $cat) {
                    ?>
                    <a href="?category=<?php echo $cat['id']; ?>"
                        class="bg-slate-100 px-3 py-2 rounded hover:bg-sky-100 w-full"> <?php echo $cat['cat_title']; ?></a>
                    <?php
                }
                ?>
            </div>
        </div>
        <div class="w-9/12">
            <div class="grid grid-cols-4 gap-10 px-10">
                <?php
                $data = calling_data($connect, "category JOIN product ON category.id = product.category_id");
                foreach ($data as $d) {
                    ?>
                    <div class="bg-slate-100 border border-slate-300 rounded-lg relative">
                        <span
                            class='absolute text-xs right-2 top-2 px-2 py-1 text-white rounded-full bg-sky-400/100'><?php echo $d['cat_title']; ?></span>
                        <img src='resorce/product_image/<?php echo $d['image']; ?>' class="w-[300px] h-[200px]" alt="">
                        <div class="p-3">
                            <h2 class="text-lg font-semibold"><?php echo $d['title']; ?></h2>
                            <h3>₹<?php echo $d['discount_price']; ?><del
                                    class='text-slate-400'>₹<?php echo $d['price']; ?></del></h3>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</body>

</html>