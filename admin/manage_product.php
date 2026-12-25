<?php include_once("../database/db.php") ?>
<?php include_once("../function/config.php") ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>
    <?php include_once("common/adminhadder.php") ?>
    <!-- sidebar -->
    <div class="flex px-[10%] mt-5 gap-10">
        <div class="w-3/12"><?php include_once("common/sidebar.php") ?></div>
        <div class="w-9/12">
            <div class="flex flex-1 gap-10">
                <div class="w-full">
                    <div class="w-full border">
                        <table class="w-full border">
                            <thead>
                                <tr>
                                    <th class="border p-3">id</th>
                                    <th class="border p-3">title</th>
                                    <th class="border p-3">Category </th>
                                    <th class="border p-3">Price</th>
                                    <th class="border p-3">Image</th>
                                    <th class="border p-3">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $data = calling_data($connect, "category JOIN product ON category.id = product.category_id");
                                foreach ($data as $d) {
                                    ?>
                                    <tr>
                                        <td class="border p-3"><?php echo $d['id']; ?></td>
                                        <td class="border p-3"><?php echo $d['title']; ?></td>
                                        <td class="border p-3"><?php echo $d['cat_title']; ?></td>
                                        <td class="border p-3">
                                            ₹<?php echo $d['discount_price']; ?>
                                            <del>₹<?php echo $d['price']; ?></del>
                                        </td>
                                        <td class="border p-3">
                                            <img src='../resorce/product_image/<?php echo $d['image']; ?>' width="100px" />
                                        </td>
                                        <td class="border p-3">
                                            <a href="" class="bg-red-500 text-white px-3 py-2 text-xs ">delete</a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>