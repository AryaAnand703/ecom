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
    <div class="flex flex-1 gap-10 ">
        <div class="bg-sky 200 p-3 rounded shadow w-full">
            <form action="post" enctype="multipart/form-data">
                <div class="mb-3 flex flex-col">
                    <label for="">Title</label>
                    <input type="text" placeholder="e.g product title" name="title" class="w-full border px-3 py-2 rounded">
                </div>
                <div class="mb-3 flex flex-col">
                    <label for="">Brand</label>
                    <input type="text" placeholder="e.g tata" name="title" class="w-full border px-3 py-2 rounded">
                </div>
                <div class="mb-3 flex flex-col">
                    <label for="">Category</label>
                    <input type="text" placeholder="e.g product title" name="title" class="w-full border px-3 py-2 rounded">
                </div>
            </form>
        </div>
    </div>
</div>
    
</body>
</html>