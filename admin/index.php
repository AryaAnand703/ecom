<?php include_once("../database/db.php")?>
<?php include_once("../function/config.php")?>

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
    <div class="grid grid-cols-2 gap-10">
        <div class="bg-rose-600 text-white px-3 py-2 rounded shadow">
            <h1 class="text-5xl font-semibold"> <?php echo count_data($connect,"category")?></h1>
            <h2 class="text-3xl"> total categories</h2>
        </div>
        <div class="bg-teal-600 text-white px-3 py-2 rounded shadow">
            <h1 class="text-5xl font-semibold"> <?php echo count_data($connect,"product")?></h1>
            <h2 class="text-3xl"> total products</h2>
        </div>
    </div>
</div>
</div>




</body>
</html>