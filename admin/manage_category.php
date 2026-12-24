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
    <div class="flex flex-1 gap-10">
        <div class="w-9/12">
            <div class="w-full border">
                <table class="w-full border">
                    <thead>
                        <tr>
                            <th class="border p-3">id</th>
                            <th class="border p-3">title</th>
                            <th class="border p-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $data = calling_data($connect, "category");
                        foreach($data as $key => $value){
                            echo "<tr>
                            <td class='border p-3'>".$value['id']."</td>
                            <td class='border p-3'>".$value['cat_title']."</td>
                            <td class='border p-3'></td>
                            </tr>";
                        }
                        
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="w-3/12">
            <div class="bg-sky-200 p-3 rounded shadow">
                <form action="" method="post">
                    <div class="mb-3 flex flex-col">
                        <label for=""> category title </label>
                        <input type="text" placeholder="e,g fassion" name="title" class="w-full border px-3 py-2 rounded">
                    </div>
                    <div class="mb-3">
                        <input type="submit" name="create" class="bg-black text-white px-3 py-2 w-full rounded">
                    </div>
                </form>
                <?php
                if(isset($_POST['create'])){
                    $data =[
                        'cat_title' => $_POST['title']
                    ];
                    if(insert_data($connect, "category", $data)){
                        redirect("manage_category.php");

                    }
                    else{
                        msg("creating category failed");
                    }
                }
                ?>
            </div>
        </div> 
    </div>
</div>
</div>

</body>
</html>